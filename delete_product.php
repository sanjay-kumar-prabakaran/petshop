<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { exit("Access Denied"); }
require_once 'includes/db_connect.php';

if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
}

header("Location: admin.php?msg=deleted");
exit();
?>