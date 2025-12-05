<?php
require_once __DIR__ . '/../functions.php';
require_login();

$header = get_section('header');
$body = get_section('body');
$footer = get_section('footer');
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  <style>body{font-family: Arial;max-width:900px;margin:30px auto;} .card{border:1px solid #ddd;padding:12px;margin-bottom:12px;border-radius:6px;} pre{white-space:pre-wrap;}</style>
</head>
<body>
  <h2>Admin Dashboard</h2>
  <p>Welcome, <?php echo e($_SESSION['admin_username']); ?> — <a href="logout.php">Logout</a></p>

  <div class="card">
    <h3>Header</h3>
    <div><pre><?php echo e($header); ?></pre></div>
    <p><a href="edit.php?section=header">Edit Header</a></p>
  </div>

  <div class="card">
    <h3>Body</h3>
    <div><pre><?php echo e($body); ?></pre></div>
    <p><a href="edit.php?section=body">Edit Body</a></p>
  </div>

  <div class="card">
    <h3>Footer</h3>
    <div><pre><?php echo e($footer); ?></pre></div>
    <p><a href="edit.php?section=footer">Edit Footer</a></p>
  </div>

  <p><a href="../public/index.php" target="_blank">View public site</a></p>
</body>
</html>
