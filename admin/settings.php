<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin']);

if($_SERVER['REQUEST_METHOD']==='POST'){
  set_setting($pdo,'clinic_name', trim($_POST['clinic_name'] ?? 'Clinic'));
  set_setting($pdo,'sms_sender', trim($_POST['sms_sender'] ?? 'CLINIC'));
  set_setting($pdo,'sms_enabled', (string)(int)!empty($_POST['sms_enabled']));
  set_setting($pdo,'sms_on_queue_created', (string)(int)!empty($_POST['sms_on_queue_created']));
  set_setting($pdo,'sms_on_calling', (string)(int)!empty($_POST['sms_on_calling']));
  set_setting($pdo,'thaibulks_api_url', trim($_POST['thaibulks_api_url'] ?? ''));
  set_setting($pdo,'thaibulks_api_key', trim($_POST['thaibulks_api_key'] ?? ''));
  set_setting($pdo,'thaibulks_api_secret', trim($_POST['thaibulks_api_secret'] ?? ''));
}

$clinic = get_setting($pdo,'clinic_name','Clinic');
$sender = get_setting($pdo,'sms_sender','CLINIC');
$sms_enabled = (int)get_setting($pdo,'sms_enabled','0');
$sms_created = (int)get_setting($pdo,'sms_on_queue_created','1');
$sms_calling = (int)get_setting($pdo,'sms_on_calling','1');
$api_url = get_setting($pdo,'thaibulks_api_url','');
$api_key = get_setting($pdo,'thaibulks_api_key','');
$api_secret = get_setting($pdo,'thaibulks_api_secret','');

layout_start("Settings","settings");
?>
<form method="post" class="bg-white rounded-xl shadow p-4 space-y-4">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
    <div>
      <label class="text-sm">Clinic Name</label>
      <input name="clinic_name" class="w-full border rounded-lg px-3 py-2" value="<?=h($clinic)?>">
    </div>
    <div>
      <label class="text-sm">SMS Sender</label>
      <input name="sms_sender" class="w-full border rounded-lg px-3 py-2" value="<?=h($sender)?>">
    </div>
  </div>

  <div class="space-y-2 text-sm">
    <label class="flex items-center gap-2">
      <input type="checkbox" name="sms_enabled" <?= $sms_enabled? 'checked':'' ?>> เปิดใช้งาน SMS
    </label>
    <label class="flex items-center gap-2">
      <input type="checkbox" name="sms_on_queue_created" <?= $sms_created? 'checked':'' ?>> ส่ง SMS ตอนออกบัตรคิว
    </label>
    <label class="flex items-center gap-2">
      <input type="checkbox" name="sms_on_calling" <?= $sms_calling? 'checked':'' ?>> ส่ง SMS ตอนเรียกคิว
    </label>
  </div>

  <div class="grid grid-cols-1 gap-3">
    <div>
      <label class="text-sm">Thaibulks API URL</label>
      <input name="thaibulks_api_url" class="w-full border rounded-lg px-3 py-2" value="<?=h($api_url)?>">
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
      <div>
        <label class="text-sm">API Key</label>
        <input name="thaibulks_api_key" class="w-full border rounded-lg px-3 py-2" value="<?=h($api_key)?>">
      </div>
      <div>
        <label class="text-sm">API Secret</label>
        <input name="thaibulks_api_secret" class="w-full border rounded-lg px-3 py-2" value="<?=h($api_secret)?>">
      </div>
    </div>
  </div>

  <button class="bg-slate-900 text-white px-4 py-2 rounded-lg">Save</button>
</form>
<?php layout_end(); ?>
