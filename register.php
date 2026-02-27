<?php
require_once '../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shop = $_POST['shop_name'];
    $owner = $_POST['owner_name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $mobile = $_POST['mobile'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $confirm = $_POST['confirmpassword'];
    if ($pass !== $confirm) {
        $error = "Passwords do not match!";
    } else {
        $conn = getDB();
        $check = $conn->prepare("SELECT * FROM tailors WHERE username=?");
        $check->bind_param("s", $user);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = "Username already taken! Please choose another.";
        } else {
            $stmt = $conn->prepare("INSERT INTO tailors (shop_name,owner_name,address,city,state,mobile,username,password,status) VALUES (?,?,?,?,?,?,?,?,'pending')");
            $stmt->bind_param("ssssssss", $shop, $owner, $address, $city, $state, $mobile, $user, $pass);
            $stmt->execute();
            header("Location: login.php?msg=Registration successful! Awaiting admin approval.");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StitchEase - Tailor Registration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="navbar-brand">🧵 StitchEase</a>
    <div class="nav-links"><a href="../index.php">← Back to Home</a></div>
</nav>
<div class="form-container" style="max-width:520px;">
    <h2>✂️ Tailor Registration</h2>
    <p class="subtitle">Register your tailoring shop on StitchEase</p>
    <?php if($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Shop Name</label>
            <input type="text" name="shop_name" placeholder="Enter your shop name" required>
        </div>
        <div class="form-group">
            <label>Owner Name</label>
            <input type="text" name="owner_name" placeholder="Enter owner full name" required>
        </div>
        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" placeholder="Shop address" required>
        </div>
        <div class="form-group">
            <label>City</label>
            <input type="text" name="city" placeholder="Enter city" required>
        </div>
        <div class="form-group">
            <label>State</label>
            <select name="state" required>
                <option value="">-- Select State --</option>
                <option>Telangana</option>
                <option>Andhra Pradesh</option>
                <option>Karnataka</option>
                <option>Tamil Nadu</option>
                <option>Maharashtra</option>
                <option>Other</option>
            </select>
        </div>
        <div class="form-group">
            <label>Mobile Number</label>
            <input type="text" name="mobile" placeholder="Enter mobile number" required>
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Choose a username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirmpassword" placeholder="Confirm your password" required>
        </div>
        <button type="submit" class="btn-primary">Register Shop</button>
    </form>
    <div class="form-footer">
        Already registered? <a href="login.php">Login here</a>
    </div>
</div>
</body>
</html>
