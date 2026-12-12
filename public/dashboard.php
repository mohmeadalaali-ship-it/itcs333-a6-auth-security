<?php
declare(strict_types=1);

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$name = (string) ($_SESSION['username'] ?? 'user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
</head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body>
</html>

