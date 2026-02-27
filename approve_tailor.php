<?php
require_once '../config.php';
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
if (isset($_GET['id'])) {
    $conn = getDB();
    $stmt = $conn->prepare("UPDATE tailors SET status='approved' WHERE tid=?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
}
header("Location: dashboard.php");
exit();
?>
