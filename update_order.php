<?php
require_once '../config.php';
if (!isset($_SESSION['tailor'])) { header("Location: login.php"); exit(); }
$conn = getDB();
$oid = $_POST['oid'];
$status = $_POST['status'];
$stmt = $conn->prepare("UPDATE orders SET status=? WHERE oid=?");
$stmt->bind_param("si", $status, $oid);
$stmt->execute();
header("Location: dashboard.php?status_updated=1#orders");
exit();
?>
