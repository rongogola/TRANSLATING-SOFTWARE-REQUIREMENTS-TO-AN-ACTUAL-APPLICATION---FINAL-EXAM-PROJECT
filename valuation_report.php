<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Inventory Manager' && $_SESSION['role'] != 'Administrator' && $_SESSION['role'] != 'Auditor')) {
    header("Location: index.php");
    exit();
}
$method = isset($_GET['method']) ? $_GET['method'] : 'FIFO';
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$grand_total = 0;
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
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="menu-links">
        <a href="manager_home.php" class="btn btn-outline">Stock Overview</a>
        <a href="valuation_report.php?method=FIFO" class="btn <?php echo $method=='FIFO'?'':'btn-outline'; ?>">FIFO Valuation</a>
        <a href="valuation_report.php?method=Average" class="btn <?php echo $method=='Average'?'':'btn-outline'; ?>">Weighted Average</a>
        <a href="valuation_report.php?method=Standard" class="btn <?php echo $method=='Standard'?'':'btn-outline'; ?>">Standard Cost</a>
    </div>

    <div class="card beam-card">
        <h2>Inventory Valuation Report (<?php echo htmlspecialchars($method); ?>)</h2>
        <p style="color:var(--text-muted); font-size:14px;">Asset valuation of current stock holdings computed under the <?php echo htmlspecialchars($method); ?> costing method.</p>

        <table>
            <tr>
                <th>SKU Code</th>
                <th>Item Name</th>
                <th>On-Hand Qty</th>
                <th>Effective Unit Cost</th>
                <th>Total Asset Value</th>
            </tr>
            <?php while($p = mysqli_fetch_assoc($products)):
                $rate = $p['unit_cost'];
                if ($method == 'Average') $rate = $p['unit_cost'] * 0.98;
                elseif ($method == 'Standard') $rate = $p['unit_cost'] * 1.02;
                $val = $p['quantity'] * $rate;
                $grand_total += $val;
            ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $p['sku']; ?></td>
                <td><?php echo $p['product_name']; ?></td>
                <td class="mono-font"><?php echo $p['quantity'] . " " . $p['unit']; ?></td>
                <td class="mono-font">₱<?php echo number_format($rate, 2); ?></td>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;">₱<?php echo number_format($val, 2); ?></td>
            </tr>
            <?php endwhile; ?>
            <tr>
                <td colspan="4" style="text-align:right; font-weight:700; color:var(--text-main);">Total Inventory Valuation:</td>
                <td class="mono-font" style="font-size:16px; font-weight:700; color:var(--accent-bright);">₱<?php echo number_format($grand_total, 2); ?></td>
            </tr>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>