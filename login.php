<?php
require_once '../config.php';
$error = ''; $msg = $_GET['msg'] ?? '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $conn = getDB();
    $stmt = $conn->prepare("SELECT * FROM tailors WHERE username=? AND password=?");
    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if ($row['status'] !== 'approved') {
            $error = "Your account is pending admin approval. Please wait.";
        } else {
            $_SESSION['tailor'] = $row['username'];
            $_SESSION['tailor_id'] = $row['tid'];
            $_SESSION['tailor_name'] = $row['shop_name'];
            header("Location: dashboard.php");
            exit();
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StitchEase - Tailor Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="navbar-brand">🧵 StitchEase</a>
    <div class="nav-links"><a href="../index.php">← Back to Home</a></div>
</nav>
<div class="form-container">
    <h2>✂️ Tailor Login</h2>
    <p class="subtitle">Login to manage your shop and orders</p>
    <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <?php if($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <button type="submit" class="btn-primary">Login</button>
    </form>
    <div class="alert alert-info" style="margin-top:16px;">
        ℹ️ New registrations require admin approval before login.
    </div>
    <div class="form-footer">
        Don't have an account? <a href="register.php">Register here</a>
    </div>
</div>
</body>
</html>
