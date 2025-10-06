<?php
require_once __DIR__ . '/config.php';
$conn = db();
$res = $conn->query("SELECT id, company_name, url, payment FROM companies ORDER BY created_at DESC");
?>
<!doctype html>git init

<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Companies</title>
  <link rel="stylesheet" href="/home project/styles.css">
</head>
<body>
  <div class="container">
    <h1>Company List</h1>
    <p><a class="btn" href="/home project/admin/login.php">Admin Login</a></p>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Company</th>
          <th>URL</th>
          <th>Payment</th>
        </tr>
      </thead>
      <tbody>
        <?php $i=1; while($row = $res->fetch_assoc()): ?>
          <tr>
            <td><?php echo $i++; ?></td>
            <td><?php echo e($row['company_name']); ?></td>
            <td><a href="<?php echo e($row['url']); ?>" target="_blank"><?php echo e($row['url']); ?></a></td>
            <td><?php echo number_format((float)$row['payment'], 2); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
