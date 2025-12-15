<?php
require_once __DIR__ . '/includes/auth.php';

if (empty($_SESSION['user'])) {
  header("Location: /clinic_queue/login/index.php");
  exit;
}

$roles = $_SESSION['user']['roles'] ?? [];
if (in_array('admin',$roles,true)) header("Location: /clinic_queue/admin/dashboard.php");
else if (in_array('staff',$roles,true)) header("Location: /clinic_queue/staff/register_patient.php");
else if (in_array('doctor',$roles,true)) header("Location: /clinic_queue/doctor/call_queue.php");
else header("Location: /clinic_queue/login/logout.php");
exit;
