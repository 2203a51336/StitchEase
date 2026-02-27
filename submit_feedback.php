<?php
require_once '../config.php';
if (!isset($_SESSION['customer'])) { header("Location: login.php"); exit(); }
$conn = getDB();
$cid = $_SESSION['customer_id'];
$tid = $_POST['tid'];
$fb = $_POST['feedback'];
$rating = $_POST['rating'];
$date = date('Y-m-d');
$stmt = $conn->prepare("INSERT INTO feedback (cid, tid, feedback, rating, fdate) VALUES (?,?,?,?,?)");
$stmt->bind_param("iisis", $cid, $tid, $fb, $rating, $date);
$stmt->execute();
header("Location: dashboard.php?fb_success=1#feedback");
exit();
?>
