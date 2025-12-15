<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) session_start();

function require_login(): void {
  if (empty($_SESSION['user'])) {
    header("Location: /clinic_queue/login/index.php");
    exit;
  }
}

function allow(array $roles): void {
  require_login();
  $userRoles = $_SESSION['user']['roles'] ?? [];
  foreach ($roles as $r) {
    if (in_array($r, $userRoles, true)) return;
  }
  http_response_code(403);
  exit("Forbidden");
}
