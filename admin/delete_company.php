<?php
require_once __DIR__ . '/../config.php';
require_login();
$conn = db();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conn->prepare('DELETE FROM companies WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: companies.php');
exit;
