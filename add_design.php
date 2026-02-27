<?php
require_once '../config.php';
if (!isset($_SESSION['tailor'])) { header("Location: login.php"); exit(); }
$conn = getDB();
$tid = $_SESSION['tailor_id'];
$name = $_POST['design_name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$stmt = $conn->prepare("INSERT INTO designs (tid, design_name, description, price) VALUES (?,?,?,?)");
$stmt->bind_param("issd", $tid, $name, $desc, $price);
$stmt->execute();
header("Location: dashboard.php?design_added=1#adddesign");
exit();
?>
