<?php
require_once __DIR__ . '/header.php';
require_login();
?>
<div class="card">
  <h2>Import from Excel (.xlsx)</h2>
  <p>File must have a header row with columns: Company, URL, Payment</p>
  <?php if (!file_exists(__DIR__ . '/../vendor/autoload.php')): ?>
    <div class="notice">
      Composer dependencies not installed. Run Composer to enable Excel import. See instructions below.
    </div>
  <?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <label>Select .xlsx file</label>
    <input type="file" name="excel" accept=".xlsx" required>
    <p><button class="btn" type="submit">Upload & Import</button></p>
  </form>
</div>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_FILES['excel']) || $_FILES['excel']['error'] !== UPLOAD_ERR_OK) {
        echo '<div class="notice">Upload failed.</div>';
    } else {
        $tmp = $_FILES['excel']['tmp_name'];
        $ext = strtolower(pathinfo($_FILES['excel']['name'], PATHINFO_EXTENSION));
        if ($ext !== 'xlsx') {
            echo '<div class="notice">Please upload a .xlsx file.</div>';
        } else if (!file_exists(__DIR__ . '/../vendor/autoload.php')) {
            echo '<div class="notice">Dependency missing. Install Composer packages first.</div>';
        } else {
            require_once __DIR__ . '/../vendor/autoload.php';
            $conn = db();
            $conn->begin_transaction();
            try {
                $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
                $spreadsheet = $reader->load($tmp);
                $sheet = $spreadsheet->getActiveSheet();
                $rows = $sheet->toArray(null, true, true, true);
                $header = array_shift($rows);
                // Map columns by header names (case-insensitive)
                $map = [];
                foreach ($header as $col => $name) {
                    $key = strtolower(trim((string)$name));
                    if (in_array($key, ['company','company name','company_name'])) $map['company'] = $col;
                    if (in_array($key, ['url','website'])) $map['url'] = $col;
                    if (in_array($key, ['payment','amount'])) $map['payment'] = $col;
                }
                if (!isset($map['company'],$map['url'],$map['payment'])) {
                    throw new Exception('Required headers not found. Expected: Company, URL, Payment');
                }
                $insert = $conn->prepare('INSERT INTO companies(company_name, url, payment) VALUES(?,?,?)');
                foreach ($rows as $r) {
                    $company = trim((string)($r[$map['company']] ?? ''));
                    $url = trim((string)($r[$map['url']] ?? ''));
                    if ($company === '' || $url === '') continue;
                    if (!preg_match('/^https?:\/\//i', $url)) $url = 'http://' . $url;
                    $payment = (float)($r[$map['payment']] ?? 0);
                    $insert->bind_param('ssd', $company, $url, $payment);
                    $insert->execute();
                }
                $conn->commit();
                echo '<div class="notice">Import completed.</div>';
            } catch (Throwable $e) {
                $conn->rollback();
                echo '<div class="notice">Error: ' . e($e->getMessage()) . '</div>';
            }
        }
    }
}
?>
<div class="card">
  <h3>How to enable Excel import</h3>
  <ol>
    <li>Open a terminal/command prompt.</li>
    <li>Run Composer install in the project folder.</li>
  </ol>
  <pre>composer install</pre>
  <p>If that doesn't install, run:</p>
  <pre>composer require phpoffice/phpspreadsheet</pre>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
