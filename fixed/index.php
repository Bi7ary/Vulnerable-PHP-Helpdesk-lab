<?php require 'app.php'; $u = auth();
$status = $_GET['status'] ?? 'open';
top('Tickets'); ?>
<p class="tabs"><a href="?status=open">Open</a><a href="?status=closed">Closed</a></p>
<?php
$where = $u['role'] === 'admin' ? '1' : 'user_id=' . (int)$u['id'];
// FIXED: prepared statement, no DB errors shown
$sql = "SELECT id, title, status FROM tickets WHERE $where AND status=?";
try {
  $st = $db->prepare($sql);
  $st->bind_param('s', $status);
  $st->execute();
  foreach ($st->get_result() as $t)
    echo '<div class="t"><a href="ticket.php?id='.e($t['id']).'">#'.e($t['id']).' '.e($t['title']).'</a> ('.e($t['status']).')</div>';
} catch (mysqli_sql_exception $ex) {
  echo '<p>Something went wrong.</p>';
}
