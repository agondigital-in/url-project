<?php
require_once __DIR__ . '/../config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === $ADMIN_USERNAME && $p === $ADMIN_PASSWORD) {
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid credentials';
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login</title>
  <link rel="stylesheet" href="/home project/styles.css">
</head>
<body>
  <div class="container">
    <h1>Admin Login</h1>
    <?php if ($error): ?>
      <div class="notice"><?php echo e($error); ?></div>
    <?php endif; ?>
    <form method="post">
      <div class="row">
        <div class="col">
          <label>Username</label>
          <input type="text" name="username" required>
        </div>
        <div class="col">
          <label>Password</label>
          <input type="password" name="password" required>
        </div>
      </div>
      <p>
        <button class="btn" type="submit">Login</button>
        <a class="btn secondary" href="/home project/">Back</a>
      </p>
    </form>
  </div>
</body>
</html>
