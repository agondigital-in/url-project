<?php
require_once __DIR__ . '/header.php';
require_login();
$conn = db();
$res = $conn->query("SELECT id, company_name, url, payment FROM companies ORDER BY updated_at DESC");
?>
<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
    <h2 style="margin:0">Companies</h2>
    <div>
      <a class="btn" href="company_form.php">Add Company</a>
    </div>
  </div>
  <table style="margin-top:10px">
    <thead>
      <tr>
        <th>#</th>
        <th>Company</th>
        <th>URL</th>
        <th>Payment</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php $i=1; while($row = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo e($row['company_name']); ?></td>
        <td><a href="<?php echo e($row['url']); ?>" target="_blank"><?php echo e($row['url']); ?></a></td>
        <td><?php echo number_format((float)$row['payment'], 2); ?></td>
        <td>
          <a class="btn secondary" href="company_form.php?id=<?php echo $row['id']; ?>">Edit</a>
          <a class="btn danger" onclick="return confirm('Delete this company?')" href="delete_company.php?id=<?php echo $row['id']; ?>">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
