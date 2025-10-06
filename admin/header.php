<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__ . '/../config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin</title>
  <link rel="stylesheet" href="/home project/styles.css">
</head>
<body>
  <div class="container">
    <h1>Admin Panel</h1>
    <nav>
      <a href="/home project/admin/dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':''; ?>">Dashboard</a>
      <a href="/home project/admin/companies.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='companies.php'?'active':''; ?>">Companies</a>
      <a href="/home project/admin/import.php" class="<?php echo basename($_SERVER['PHP_SELF'])==='import.php'?'active':''; ?>">Import Excel</a>
      <a href="/home project/admin/logout.php">Logout</a>
    </nav>
