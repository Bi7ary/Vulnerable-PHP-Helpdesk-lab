<?php
session_name('fixed');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
$db = new mysqli(getenv('DB_HOST') ?: '127.0.0.1', 'help', 'help', 'helpdesk');

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function auth() { if (empty($_SESSION['user'])) { header('Location: login.php'); exit; } return $_SESSION['user']; }
function top($title) {
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8">'
     . '<meta name="viewport" content="width=device-width, initial-scale=1">'
     . '<title>'.e($title).'</title>'
     . '<link rel="preconnect" href="https://fonts.googleapis.com">'
     . '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'
     . '<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">'
     . '<link rel="stylesheet" href="style.css"></head><body>';
  echo '<nav><b>Deskline</b><a href="index.php">Tickets</a><a href="search.php">Search</a><a href="check.php?id=1">Ticket check</a>';
  if (!empty($_SESSION['user'])) echo '<a href="logout.php">Log out '.e($_SESSION['user']['username']).'</a>';
  echo '</nav><main>';
  if (!empty($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') {
    echo '<div class="banner">You cracked it — admin access reached. Nice work.</div>';
  }
  echo '<h1>'.e($title).'</h1>';
}
