<?php
require_once __DIR__ . '/../config/db.php';

$username = 'admin';
$password = 'admin1234';
$fullName = 'System Admin';
$roleName = 'admin';

// เช็กว่ามี admin แล้วหรือยัง
$stmt = $pdo->prepare("SELECT id FROM users WHERE username=?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
  exit("Admin already exists");
}

// สร้าง user
$hash = password_hash($password, PASSWORD_BCRYPT);

$stmt = $pdo->prepare("
  INSERT INTO users(username,password_hash,full_name,is_active)
  VALUES(?,?,?,1)
");
$stmt->execute([$username,$hash,$fullName]);
$userId = $pdo->lastInsertId();

// ผูก role
$stmt = $pdo->prepare("
  INSERT INTO user_roles(user_id, role_id)
  SELECT ?, id FROM roles WHERE name=?
");
$stmt->execute([$userId,$roleName]);

echo "Admin created successfully";
