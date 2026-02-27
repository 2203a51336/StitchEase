<?php
require_once '../config.php';
if (!isset($_SESSION['customer'])) { header("Location: login.php"); exit(); }
$conn = getDB();
$cid = $_SESSION['customer_id'];
$tid = $_POST['tid'];
$design = $_POST['design_name'];
$measurements = $_POST['measurements'];
$price = $_POST['price'];
$stmt = $conn->prepare("INSERT INTO orders (cid, tid, design_name, measurements, price, status) VALUES (?,?,?,?,?,'Pending')");
$stmt->bind_param("iissd", $cid, $tid, $design, $measurements, $price);
$stmt->execute();
header("Location: dashboard.php?order_success=1#myorders");
exit();
?>
