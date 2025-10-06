<?php
require_once __DIR__ . '/header.php';
require_login();
?>
<div class="card">
  <h2>Welcome</h2>
  <p>Use the navigation to manage companies or import from Excel.</p>
  <ul>
    <li>Companies: Add, edit, delete</li>
    <li>Import Excel: Upload .xlsx file with Company, URL, Payment</li>
  </ul>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
