<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Inventory Manager' && $_SESSION['role'] != 'Administrator')) {
    header("Location: index.php");
    exit();
}
$items_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
$total_qty = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) AS s FROM products"))['s'];
$total_val = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity * unit_cost) AS v FROM products"))['v'];
$low_stock = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS l FROM products WHERE quantity < 50"))['l'];
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Exam</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<canvas id="space-canvas"></canvas>

<div class="navbar">
    <div class="brand-group">
        <div class="brand-mark">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                <polyline points="2 17 12 22 22 17"></polyline>
                <polyline points="2 12 12 17 22 12"></polyline>
            </svg>
        </div>
        <h2>Vanguard Stock</h2>
        <span class="badge"><span class="status-dot"></span> <?php echo $_SESSION['role']; ?></span>
    </div>
    <div class="nav-actions">
        <span style="font-size:13px; color:var(--text-muted);"><?php echo $_SESSION['full_name']; ?></span>
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
        <?php if ($_SESSION['role'] == 'Administrator'): ?>
            <a href="admin_home.php" class="theme-toggle">Back to Admin</a>
        <?php endif; ?>
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="menu-links">
        <a href="manager_home.php" class="btn">Stock Overview</a>
        <a href="valuation_report.php" class="btn btn-outline">Inventory Valuation</a>
        <a href="warehouse_home.php" class="btn btn-outline">Stock Movements</a>
        <a href="customer_invoicing.php" class="btn btn-outline">Customer Invoicing</a>
        <a href="general_ledger.php" class="btn btn-outline">General Ledger</a>
    </div>

    <div class="grid">
        <div class="stat-box">
            <h3>Total Catalog SKUs</h3>
            <p><?php echo $items_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Units On-Hand</h3>
            <p><?php echo number_format($total_qty); ?></p>
        </div>
        <div class="stat-box">
            <h3>Portfolio Valuation</h3>
            <p style="color:var(--accent-bright);">₱<?php echo number_format($total_val, 2); ?></p>
        </div>
        <div class="stat-box">
            <h3>Low Stock Alerts</h3>
            <p style="color:var(--danger);"><?php echo $low_stock; ?></p>
        </div>
    </div>

    <div class="card beam-card">
        <h2>Inventory Manager Overview</h2>
        <p style="color:var(--text-muted); font-size:14px;">Real-time stock valuation, unit costing, and catalog balance monitoring.</p>
        <table>
            <tr>
                <th>SKU Code</th>
                <th>Item Name</th>
                <th>Unit</th>
                <th>On-Hand Qty</th>
                <th>Unit Cost</th>
                <th>Total Value</th>
            </tr>
            <?php while($p = mysqli_fetch_assoc($products)): ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $p['sku']; ?></td>
                <td><?php echo $p['product_name']; ?></td>
                <td><?php echo $p['unit']; ?></td>
                <td class="mono-font"><?php echo $p['quantity']; ?></td>
                <td class="mono-font">₱<?php echo number_format($p['unit_cost'], 2); ?></td>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;">₱<?php echo number_format($p['quantity'] * $p['unit_cost'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>
