<?php
// login/login_check.php

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/logger.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* -----------------------------
   รับค่าจากฟอร์ม
----------------------------- */
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header("Location: index.php?err=1");
    exit;
}

/* -----------------------------
   ค้นหา user ที่ active
----------------------------- */
$stmt = $pdo->prepare("
    SELECT id, username, password_hash, full_name, is_active
    FROM users
    WHERE username = ?
    LIMIT 1
");
$stmt->execute([$username]);
$user = $stmt->fetch();

/* -----------------------------
   ตรวจสอบ user
----------------------------- */
if (!$user || (int)$user['is_active'] !== 1) {
    write_audit($pdo, null, 'login_failed', 'users', null, [
        'username' => $username,
        'reason'   => 'user_not_found_or_inactive'
    ]);
    header("Location: index.php?err=1");
    exit;
}

/* -----------------------------
   ตรวจสอบรหัสผ่าน (bcrypt)
----------------------------- */
if (!password_verify($password, $user['password_hash'])) {
    write_audit($pdo, (int)$user['id'], 'login_failed', 'users', (int)$user['id'], [
        'reason' => 'wrong_password'
    ]);
    header("Location: index.php?err=1");
    exit;
}

/* -----------------------------
   ดึง roles ของ user
----------------------------- */
$stmt = $pdo->prepare("
    SELECT r.name
    FROM user_roles ur
    JOIN roles r ON r.id = ur.role_id
    WHERE ur.user_id = ?
");
$stmt->execute([$user['id']]);
$roles = array_column($stmt->fetchAll(), 'name');

/* -----------------------------
   สร้าง session
----------------------------- */
$_SESSION['user'] = [
    'id'        => (int)$user['id'],
    'username'  => $user['username'],
    'full_name' => $user['full_name'],
    'roles'     => $roles
];

/* -----------------------------
   บันทึก log
----------------------------- */
write_audit($pdo, (int)$user['id'], 'login_success', 'users', (int)$user['id']);

/* -----------------------------
   redirect ตาม role
----------------------------- */
if (in_array('admin', $roles, true)) {
    header("Location: /clinic_queue/admin/dashboard.php");
} elseif (in_array('staff', $roles, true)) {
    header("Location: /clinic_queue/staff/register_patient.php");
} elseif (in_array('doctor', $roles, true)) {
    header("Location: /clinic_queue/doctor/call_queue.php");
} else {
    // ไม่มี role (ผิดปกติ)
    session_destroy();
    header("Location: index.php?err=1");
}
exit;
