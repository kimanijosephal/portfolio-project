<?php
require_once __DIR__ . '/../config.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        if (password_verify($password, $row['password_hash'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $row['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = 'Invalid credentials.';
        }
    } else {
        $errors[] = 'Invalid credentials.';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Login</title>
  <style>body{font-family: Arial; max-width:400px;margin:40px auto;} label{display:block;margin-top:10px;} .error{color:red;}</style>
</head>
<body>
  <h2>Admin Login</h2>
  <?php foreach ($errors as $err) echo '<div class="error">'.e($err).'</div>'; ?>
  <form method="post">
    <label>Username<br><input name="username" required></label>
    <label>Password<br><input type="password" name="password" required></label>
    <button type="submit">Login</button>
  </form>
</body>
</html>
