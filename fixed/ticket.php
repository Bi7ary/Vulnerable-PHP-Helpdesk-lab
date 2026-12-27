<?php require 'app.php'; $u = auth();
$id = (int)($_GET['id'] ?? 0);
$st = $db->prepare("SELECT title FROM tickets WHERE id=? AND (user_id=? OR ?='admin')");
$st->bind_param('iis', $id, $u['id'], $u['role']);
$st->execute();
$ticket = $st->get_result()->fetch_assoc();
if (!$ticket) { http_response_code(404); exit('Ticket not found'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $st = $db->prepare('INSERT INTO replies (ticket_id, user_id, body) VALUES (?,?,?)');
  $body = $_POST['body'] ?? '';
  $st->bind_param('iis', $id, $u['id'], $body);
  $st->execute();
  header("Location: ticket.php?id=$id"); exit;
}
top($ticket['title']);
foreach ($db->query("SELECT u.username, r.body FROM replies r JOIN users u ON u.id=r.user_id WHERE ticket_id=$id ORDER BY r.id") as $r) {
  // FIXED: output encoding
  echo '<div class="t"><b>'.e($r['username']).'</b><br>'.nl2br(e($r['body'])).'</div>';
}
?>
<div class="card"><form method="post"><textarea name="body" rows="4" required></textarea><br><button>Send reply</button></form></div>
