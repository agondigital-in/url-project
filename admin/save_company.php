<?php
require_once __DIR__ . '/../config.php';
require_login();
$conn = db();

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$company_name = trim($_POST['company_name'] ?? '');
$url = trim($_POST['url'] ?? '');
preg_match('/^https?:\/\//i', $url) || ($url = 'http://' . $url);
$payment = (float)($_POST['payment'] ?? 0);

if ($company_name === '' || $url === '') {
    die('Company name and URL are required.');
}

if ($id) {
    $stmt = $conn->prepare('UPDATE companies SET company_name=?, url=?, payment=? WHERE id=?');
    $stmt->bind_param('ssdi', $company_name, $url, $payment, $id);
    $stmt->execute();
} else {
    $stmt = $conn->prepare('INSERT INTO companies(company_name, url, payment) VALUES(?,?,?)');
    $stmt->bind_param('ssd', $company_name, $url, $payment);
    $stmt->execute();
}

header('Location: companies.php');
exit;
