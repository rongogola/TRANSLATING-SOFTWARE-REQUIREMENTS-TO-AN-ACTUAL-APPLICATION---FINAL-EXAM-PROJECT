<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Inventory Manager' && $_SESSION['role'] != 'Administrator')) {
    header("Location: index.php");
    exit();
}

$msg = "";

// Post an Inventory Movement directly to General Ledger Accounts
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['post_movement'])) {
    $pid = intval($_POST['product_id']);
    $type = $_POST['move_type'];
    $qty = intval($_POST['quantity']);

    $prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$pid"));
    $amount = $prod['unit_cost'] * $qty;
    $ref = "GL-MOV-" . rand(100, 999);

    if ($type == 'Stock In') {
        mysqli_query($conn, "UPDATE products SET quantity = quantity + $qty WHERE id=$pid");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$ref', '1200 - Inventory Asset', $amount, 0.00, 'Stock In ($qty {$prod['unit']}) - {$prod['product_name']}')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$ref', '2000 - Accounts Payable', 0.00, $amount, 'Supplier liability for {$prod['sku']}')");
        $msg = "Stock In posted: Debited Inventory Asset & Credited Accounts Payable (₱" . number_format($amount, 2) . ").";
    } else {
        mysqli_query($conn, "UPDATE products SET quantity = quantity - $qty WHERE id=$pid");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$ref', '5000 - Cost of Goods Sold', $amount, 0.00, 'Stock Out ($qty {$prod['unit']}) - {$prod['product_name']}')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$ref', '1200 - Inventory Asset', 0.00, $amount, 'Inventory reduction for {$prod['sku']}')");
        $msg = "Stock Out posted: Debited Cost of Goods Sold & Credited Inventory Asset (₱" . number_format($amount, 2) . ").";
    }

    log_action($conn, $_SESSION['username'], "Posted $type movement ($qty x {$prod['sku']}) to General Ledger ($ref)");
}

$tot_debit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(debit) AS d FROM general_ledger"))['d'];
$tot_credit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(credit) AS c FROM general_ledger"))['c'];
$inv_bal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(debit - credit) AS b FROM general_ledger WHERE account_name LIKE '1200%'"))['b'];

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$entries = mysqli_query($conn, "SELECT * FROM general_ledger ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>General Ledger Integration</title>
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
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="menu-links">
        <a href="manager_home.php" class="btn btn-outline">Stock Overview</a>
        <a href="valuation_report.php" class="btn btn-outline">Inventory Valuation</a>
        <a href="warehouse_home.php" class="btn btn-outline">Stock Movements</a>
        <a href="customer_invoicing.php" class="btn btn-outline">Customer Invoicing</a>
        <a href="general_ledger.php" class="btn">General Ledger</a>
    </div>

    <?php if ($msg) echo "<div class='card' style='border-color:var(--border-strong); padding:14px 20px; font-size:13.5px; color:var(--accent-bright);'>$msg</div>"; ?>

    <div class="grid">
        <div class="stat-box">
            <h3>1200 - Inventory Asset</h3>
            <p style="color:var(--accent-bright);">₱<?php echo number_format($inv_bal, 2); ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Ledger Debits</h3>
            <p>₱<?php echo number_format($tot_debit, 2); ?></p>
        </div>
        <div class="stat-box">
            <h3>Total Ledger Credits</h3>
            <p>₱<?php echo number_format($tot_credit, 2); ?></p>
        </div>
    </div>

    <div class="card beam-card">
        <h2>Post Inventory Movement to Accounts</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:18px;">Execute a warehouse movement to automatically generate balanced Debit/Credit entries in the General Ledger.</p>

        <form method="POST" style="display:grid; grid-template-columns: 1.5fr 1fr 0.8fr auto; gap:12px; align-items:end;">
            <div>
                <label>Select Item SKU</label>
                <select name="product_id" style="margin-bottom:0;">
                    <?php while($p = mysqli_fetch_assoc($products)): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo $p['sku'] . " - " . $p['product_name'] . " (₱" . $p['unit_cost'] . ")"; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label>Movement Type</label>
                <select name="move_type" style="margin-bottom:0;">
                    <option value="Stock In">Stock In (+ Asset / + AP)</option>
                    <option value="Stock Out">Stock Out (+ COGS / - Asset)</option>
                </select>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" value="10" min="1" style="margin-bottom:0;" required>
            </div>
            <button type="submit" name="post_movement" class="btn" style="height:44px;">Post to Ledger</button>
        </form>
    </div>

    <div class="card">
        <h2>General Ledger Journal Entries</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:12px;">Real-time double-entry accounting log synchronized with inventory valuation.</p>
        <table>
            <tr>
                <th>Ref #</th>
                <th>Account Name</th>
                <th>Description</th>
                <th>Debit (₱)</th>
                <th>Credit (₱)</th>
                <th>Timestamp</th>
            </tr>
            <?php while($gl = mysqli_fetch_assoc($entries)): ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $gl['reference_no']; ?></td>
                <td style="font-weight:600;"><?php echo $gl['account_name']; ?></td>
                <td><?php echo $gl['description']; ?></td>
                <td class="mono-font"><?php echo $gl['debit'] > 0 ? "₱" . number_format($gl['debit'], 2) : "-"; ?></td>
                <td class="mono-font"><?php echo $gl['credit'] > 0 ? "₱" . number_format($gl['credit'], 2) : "-"; ?></td>
                <td class="mono-font" style="font-size:12px; color:var(--text-muted);"><?php echo $gl['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>