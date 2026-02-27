<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StitchEase - A Digital Platform for Custom Tailoring Services</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        🧵 StitchEase
        <span>A Digital Platform for Custom Tailoring Services</span>
    </a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="customer/login.php">Customer Login</a>
        <a href="tailor/login.php">Tailor Login</a>
        <a href="admin/login.php" class="btn-nav">Admin</a>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <h1>Welcome to <span>StitchEase</span></h1>
    <p>A Digital Platform for Custom Tailoring Services. Connect with expert tailors, upload your designs, and get your outfits stitched on time!</p>
    <div class="hero-btns">
        <a href="customer/register.php" class="btn-white">👕 I'm a Customer</a>
        <a href="tailor/register.php" class="btn-outline">✂️ I'm a Tailor</a>
    </div>
</div>

<!-- FEATURE CARDS -->
<div class="cards-section">
    <div class="card">
        <div class="card-icon">👤</div>
        <h3>For Customers</h3>
        <p>Register, search nearby tailors, upload your design, place orders and track them easily from home.</p>
        <a href="customer/register.php">Get Started</a>
    </div>
    <div class="card">
        <div class="card-icon">✂️</div>
        <h3>For Tailors</h3>
        <p>Register your shop, upload your designs, manage customer orders and grow your business online.</p>
        <a href="tailor/register.php">Join Now</a>
    </div>
    <div class="card">
        <div class="card-icon">⚙️</div>
        <h3>Admin Panel</h3>
        <p>Manage all customers, tailors, orders and feedback from a single powerful dashboard.</p>
        <a href="admin/login.php">Admin Login</a>
    </div>
</div>

<!-- HOW IT WORKS -->
<div style="background:#fff; padding:50px 30px; text-align:center;">
    <h2 style="color:#1a237e; font-size:28px; margin-bottom:10px;">How StitchEase Works</h2>
    <p style="color:#888; margin-bottom:40px;">Simple steps to get your outfit stitched</p>
    <div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap;">
        <?php
        $steps = [
            ["1", "#e3f2fd", "📝", "Register", "Create your free account as a customer or tailor"],
            ["2", "#e8f5e9", "🔍", "Search Tailors", "Find tailors near you and view their designs"],
            ["3", "#fff3e0", "📐", "Place Order", "Upload your design and share measurements"],
            ["4", "#fce4ec", "🎽", "Get Delivered", "Receive your outfit stitched perfectly on time"],
        ];
        foreach($steps as $s) {
            echo "<div style='width:200px;'>
                <div style='background:{$s[1]};width:70px;height:70px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:30px;margin:0 auto 15px;'>{$s[2]}</div>
                <h4 style='color:#1a237e;margin-bottom:8px;'>{$s[3]}</h4>
                <p style='color:#888;font-size:13px;'>{$s[4]}</p>
            </div>";
        }
        ?>
    </div>
</div>

<footer>
    <strong>StitchEase</strong> — A Digital Platform for Custom Tailoring Services<br>
    Developed by Vaagdevi College of Engineering &copy; 2024
</footer>

</body>
</html>
