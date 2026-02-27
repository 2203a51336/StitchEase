<?php
require_once '../config.php';
if (!isset($_SESSION['tailor'])) { header("Location: login.php"); exit(); }
$conn = getDB();
$tid = $_SESSION['tailor_id'];
$orders = $conn->query("SELECT o.*, c.name as cname, c.mobile as cmobile FROM orders o JOIN customers c ON o.cid=c.cid WHERE o.tid=$tid ORDER BY o.order_date DESC");
$designs = $conn->query("SELECT * FROM designs WHERE tid=$tid ORDER BY created_at DESC");
$feedbacks = $conn->query("SELECT f.*, c.name as cname FROM feedback f JOIN customers c ON f.cid=c.cid WHERE f.tid=$tid ORDER BY f.fdate DESC");
$totalOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE tid=$tid")->fetch_assoc()['c'];
$pendingOrders = $conn->query("SELECT COUNT(*) as c FROM orders WHERE tid=$tid AND status='Pending'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StitchEase - Tailor Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="../index.php" class="navbar-brand">🧵 StitchEase <span>Tailor Dashboard</span></a>
    <div class="nav-links">
        <a href="logout.php">🚪 Logout (<?= htmlspecialchars($_SESSION['tailor_name']) ?>)</a>
    </div>
</nav>

<div class="dashboard">
    <div class="sidebar">
        <div class="sidebar-user">
            <div class="avatar">✂️</div>
            <h4><?= htmlspecialchars($_SESSION['tailor_name']) ?></h4>
            <p>Tailor Shop</p>
        </div>
        <a href="#home" class="active"><span class="icon">🏠</span> Home</a>
        <a href="#orders"><span class="icon">📦</span> Manage Orders</a>
        <a href="#designs"><span class="icon">🎨</span> My Designs</a>
        <a href="#adddesign"><span class="icon">➕</span> Add Design</a>
        <a href="#feedback"><span class="icon">⭐</span> View Feedback</a>
        <div class="logout-link">
            <a href="logout.php"><span class="icon">🚪</span> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div id="home">
            <h1 class="page-title"><?= htmlspecialchars($_SESSION['tailor_name']) ?></h1>
            <p class="page-subtitle">Manage your orders, designs and customer feedback</p>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#e3f2fd;">📦</div>
                    <div><h3><?= $totalOrders ?></h3><p>Total Orders</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fff3e0;">⏳</div>
                    <div><h3><?= $pendingOrders ?></h3><p>Pending Orders</p></div>
                </div>
            </div>
        </div>

        <!-- MANAGE ORDERS -->
        <div class="table-container" id="orders" style="margin-bottom:24px;">
            <h3>📦 Customer Orders</h3>
            <?php if(isset($_GET['status_updated'])): ?>
                <div class="alert alert-success">✅ Order status updated!</div>
            <?php endif; ?>
            <table>
                <tr><th>#</th><th>Customer</th><th>Mobile</th><th>Design</th><th>Measurements</th><th>Price</th><th>Status</th><th>Update</th></tr>
                <?php $i=1; while($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($o['cname']) ?></td>
                    <td><?= htmlspecialchars($o['cmobile']) ?></td>
                    <td><?= htmlspecialchars($o['design_name']) ?></td>
                    <td style="font-size:12px;"><?= htmlspecialchars($o['measurements']) ?></td>
                    <td>₹<?= $o['price'] ?></td>
                    <td><span class="badge badge-<?= strtolower($o['status']) ?>"><?= $o['status'] ?></span></td>
                    <td>
                        <form method="POST" action="update_order.php" style="display:flex;gap:4px;">
                            <input type="hidden" name="oid" value="<?= $o['oid'] ?>">
                            <select name="status" style="padding:4px;font-size:12px;border-radius:6px;border:1px solid #ddd;">
                                <option <?= $o['status']=='Pending'?'selected':'' ?>>Pending</option>
                                <option <?= $o['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                                <option <?= $o['status']=='Completed'?'selected':'' ?>>Completed</option>
                            </select>
                            <button type="submit" style="background:#1a237e;color:#fff;border:none;padding:4px 10px;border-radius:6px;cursor:pointer;font-size:12px;">Save</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- VIEW DESIGNS -->
        <div class="table-container" id="designs" style="margin-bottom:24px;">
            <h3>🎨 My Designs</h3>
            <table>
                <tr><th>#</th><th>Design Name</th><th>Description</th><th>Price</th><th>Added On</th></tr>
                <?php $i=1; while($d = $designs->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($d['design_name']) ?></td>
                    <td><?= htmlspecialchars($d['description']) ?></td>
                    <td>₹<?= $d['price'] ?></td>
                    <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <!-- ADD DESIGN -->
        <div class="table-container" id="adddesign" style="margin-bottom:24px;">
            <h3>➕ Add New Design</h3>
            <?php if(isset($_GET['design_added'])): ?>
                <div class="alert alert-success">✅ Design added successfully!</div>
            <?php endif; ?>
            <form method="POST" action="add_design.php" style="max-width:450px;">
                <div class="form-group">
                    <label>Design Name</label>
                    <input type="text" name="design_name" placeholder="e.g. Salwar Kameez, Blouse..." required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Describe the design..." style="height:70px;"></textarea>
                </div>
                <div class="form-group">
                    <label>Price (₹)</label>
                    <input type="number" name="price" placeholder="Enter price" required>
                </div>
                <button type="submit" class="btn-primary" style="width:auto;padding:10px 30px;">Add Design</button>
            </form>
        </div>

        <!-- VIEW FEEDBACK -->
        <div class="table-container" id="feedback">
            <h3>⭐ Customer Feedback</h3>
            <table>
                <tr><th>#</th><th>Customer</th><th>Feedback</th><th>Rating</th><th>Date</th></tr>
                <?php $i=1; while($f = $feedbacks->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= htmlspecialchars($f['cname']) ?></td>
                    <td><?= htmlspecialchars($f['feedback']) ?></td>
                    <td><?= str_repeat('⭐', $f['rating']) ?></td>
                    <td><?= $f['fdate'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
