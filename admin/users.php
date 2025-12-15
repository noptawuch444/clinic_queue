<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

allow(['admin']);

$roles = $pdo->query("SELECT id,name FROM roles ORDER BY id")->fetchAll();

if(isset($_POST['create'])){
  $username=trim($_POST['username']??'');
  $full=trim($_POST['full_name']??'');
  $pass=$_POST['password']??'';
  $role_id=(int)($_POST['role_id']??0);

  $hash=password_hash($pass, PASSWORD_BCRYPT);
  $pdo->prepare("INSERT INTO users(username,password_hash,full_name,is_active) VALUES(?,?,?,1)")
      ->execute([$username,$hash,$full]);
  $uid=(int)$pdo->lastInsertId();
  $pdo->prepare("INSERT INTO user_roles(user_id,role_id) VALUES(?,?)")->execute([$uid,$role_id]);
}

if(isset($_POST['toggle'])){
  $uid=(int)$_POST['toggle'];
  $pdo->prepare("UPDATE users SET is_active=IF(is_active=1,0,1) WHERE id=?")->execute([$uid]);
}

$users = $pdo->query("
  SELECT u.*, GROUP_CONCAT(r.name) roles
  FROM users u
  LEFT JOIN user_roles ur ON ur.user_id=u.id
  LEFT JOIN roles r ON r.id=ur.role_id
  GROUP BY u.id
  ORDER BY u.id DESC
")->fetchAll();

layout_start("Users","users");
?>
<div class="bg-white rounded-xl shadow p-4 mb-4">
  <div class="font-semibold mb-2">Create User</div>
  <form method="post" class="grid grid-cols-1 md:grid-cols-5 gap-2">
    <input type="hidden" name="create" value="1">
    <input name="username" class="border rounded px-3 py-2" placeholder="username" required>
    <input name="full_name" class="border rounded px-3 py-2" placeholder="full name" required>
    <input name="password" class="border rounded px-3 py-2" placeholder="password" required>
    <select name="role_id" class="border rounded px-3 py-2">
      <?php foreach($roles as $r): ?>
        <option value="<?=h($r['id'])?>"><?=h($r['name'])?></option>
      <?php endforeach; ?>
    </select>
    <button class="bg-slate-900 text-white rounded px-4 py-2">Create</button>
  </form>
</div>

<div class="bg-white rounded-xl shadow p-4 overflow-auto">
  <table class="w-full text-sm">
    <thead class="text-left border-b">
      <tr><th class="py-2">User</th><th>Full name</th><th>Roles</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach($users as $u): ?>
      <tr class="border-b">
        <td class="py-2 font-semibold"><?=h($u['username'])?></td>
        <td><?=h($u['full_name'])?></td>
        <td><?=h($u['roles'])?></td>
        <td><?= $u['is_active']? 'active':'inactive' ?></td>
        <td>
          <form method="post" class="inline">
            <button name="toggle" value="<?=h($u['id'])?>" class="px-3 py-1 rounded bg-slate-700 text-white">
              Toggle
            </button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php layout_end(); ?>
