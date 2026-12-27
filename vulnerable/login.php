<?php require 'app.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st = $db->prepare('SELECT id, username, role FROM users WHERE username=? AND password=?');
  $hash = hash('sha256', $_POST['password'] ?? '');
  $name = $_POST['username'] ?? '';
  $st->bind_param('ss', $name, $hash);
  $st->execute();
  if ($user = $st->get_result()->fetch_assoc()) {
    session_regenerate_id(true);
    $_SESSION['user'] = $user;
    header('Location: index.php'); exit;
  }
  $error = 'Wrong username or password.';
}
top('Log in'); ?>
<div class="hint"><b>Demo account:</b> user / password123<br><b>The challenge:</b> this app hides a reflected XSS, a stored XSS, an in-band (UNION) SQLi and a blind SQLi. Find each one, use the SQLi to recover the admin password hash, then crack it offline.</div>
<div class="card">
<p class="err"><?= e($error) ?></p>
<form method="post"><input name="username" placeholder="Username"><br><input type="password" name="password" placeholder="Password"><br><button>Log in</button></form>
</div>
