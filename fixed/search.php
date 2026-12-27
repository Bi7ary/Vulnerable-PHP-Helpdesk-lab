<?php require 'app.php'; $u = auth();
$q = $_GET['q'] ?? '';
top('Search'); ?>
<div class="card"><form><input name="q" placeholder="Ticket title"> <button>Search</button></form></div>
<?php
if ($q !== '') {
  // FIXED: output encoding
  echo '<p>Results for: '.e($q).'</p>';
  $st = $db->prepare("SELECT id, title FROM tickets WHERE title LIKE ? AND (user_id=? OR ?='admin')");
  $like = "%$q%";
  $st->bind_param('sis', $like, $u['id'], $u['role']);
  $st->execute();
  foreach ($st->get_result() as $t)
    echo '<div class="t"><a href="ticket.php?id='.e($t['id']).'">'.e($t['title']).'</a></div>';
}
