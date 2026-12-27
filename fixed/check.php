<?php require 'app.php'; auth();
$id = $_GET['id'] ?? '1';
top('Ticket check');
echo '<div class="card"><form><input name="id" value="'.e($id).'" placeholder="Ticket id"> <button>Check</button></form></div>';
// FIXED: integer validation and prepared statement
try {
  $n = (int)$id;
  $st = $db->prepare('SELECT id FROM tickets WHERE id=?');
  $st->bind_param('i', $n);
  $st->execute();
  $r = $st->get_result();
  $found = $r->num_rows > 0;
} catch (mysqli_sql_exception $ex) { $found = false; }
echo $found ? '<p>Ticket exists.</p>' : '<p>Ticket not found.</p>';
