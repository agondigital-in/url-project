<?php
require_once __DIR__ . '/header.php';
require_login();
$conn = db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$company = ['company_name'=>'','url'=>'','payment'=>'0.00'];
if ($id) {
    $stmt = $conn->prepare('SELECT company_name, url, payment FROM companies WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows) $company = $res->fetch_assoc();
}
?>
<div class="card">
  <h2><?php echo $id? 'Edit' : 'Add'; ?> Company</h2>
  <form method="post" action="save_company.php">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <div class="row">
      <div class="col">
        <label>Company Name</label>
        <input type="text" name="company_name" value="<?php echo e($company['company_name']); ?>" required>
      </div>
      <div class="col">
        <label>URL</label>
        <input type="url" name="url" value="<?php echo e($company['url']); ?>" required>
      </div>
      <div class="col">
        <label>Payment</label>
        <input type="number" step="0.01" name="payment" value="<?php echo e($company['payment']); ?>" required>
      </div>
    </div>
    <p>
      <button class="btn" type="submit">Save</button>
      <a class="btn secondary" href="companies.php">Cancel</a>
    </p>
  </form>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
