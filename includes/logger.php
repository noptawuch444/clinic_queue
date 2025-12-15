<?php
// includes/logger.php
function write_audit(PDO $pdo, ?int $user_id, string $action, ?string $entity_type=null, ?int $entity_id=null, $detail=null): void {
  $ip = $_SERVER['REMOTE_ADDR'] ?? null;
  $ua = $_SERVER['HTTP_USER_AGENT'] ?? null;

  $detailStr = null;
  if ($detail !== null) {
    $detailStr = json_encode($detail, JSON_UNESCAPED_UNICODE);
  }

  $stmt = $pdo->prepare("INSERT INTO audit_logs(user_id,action,entity_type,entity_id,ip,user_agent,detail)
                         VALUES(?,?,?,?,?,?,?)");
  $stmt->execute([$user_id, $action, $entity_type, $entity_id, $ip, $ua, $detailStr]);
}
