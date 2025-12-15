<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/thaibulks_client.php';

function render_template(string $tpl, array $vars): string {
  foreach ($vars as $k=>$v) $tpl = str_replace('{'.$k.'}', (string)$v, $tpl);
  return $tpl;
}

function get_template(PDO $pdo, string $code): string {
  $stmt=$pdo->prepare("SELECT content FROM sms_templates WHERE code=? AND is_active=1");
  $stmt->execute([$code]);
  $row=$stmt->fetch();
  return $row ? $row['content'] : '';
}

function send_and_log(PDO $pdo, ?int $patient_id, ?int $queue_id, string $phone, string $template_code, string $message): void {
  $apiUrl    = get_setting($pdo,'thaibulks_api_url','');
  $apiKey    = get_setting($pdo,'thaibulks_api_key','');
  $apiSecret = get_setting($pdo,'thaibulks_api_secret','');
  $sender    = get_setting($pdo,'sms_sender','CLINIC');

  $stmt = $pdo->prepare("INSERT INTO sms_logs(patient_id,queue_id,phone,template_code,message,status)
                         VALUES(?,?,?,?,?,'pending')");
  $stmt->execute([$patient_id, $queue_id, $phone, $template_code, $message]);
  $sms_id = (int)$pdo->lastInsertId();

  $res = thaibulks_send($apiUrl, $apiKey, $apiSecret, $sender, $phone, $message);

  $status = $res['ok'] ? 'success' : 'failed';
  $pdo->prepare("UPDATE sms_logs SET status=?, provider_response=? WHERE id=?")
      ->execute([$status, $res['raw'] ?? ($res['error'] ?? ''), $sms_id]);
}

function send_sms_queue_created(PDO $pdo, array $info): void {
  $tpl = get_template($pdo, 'QUEUE_CREATED');
  if(!$tpl) return;

  $clinic = get_setting($pdo,'clinic_name','Clinic');
  $msg = render_template($tpl, [
    'clinic'=>$clinic,
    'fullname'=>$info['first_name'].' '.$info['last_name'],
    'qno'=>$info['queue_number'],
    'room'=>$info['room_name'],
    'date'=>$info['queue_date'],
  ]);

  send_and_log($pdo, (int)$info['patient_id'], (int)$info['id'], $info['phone'], 'QUEUE_CREATED', $msg);
}

function send_sms_queue_calling(PDO $pdo, array $info): void {
  $tpl = get_template($pdo, 'QUEUE_CALLING');
  if(!$tpl) return;

  $clinic = get_setting($pdo,'clinic_name','Clinic');
  $msg = render_template($tpl, [
    'clinic'=>$clinic,
    'qno'=>$info['queue_number'],
    'room'=>$info['room_name'],
  ]);

  send_and_log($pdo, (int)$info['patient_id'], (int)$info['id'], $info['phone'], 'QUEUE_CALLING', $msg);
}
