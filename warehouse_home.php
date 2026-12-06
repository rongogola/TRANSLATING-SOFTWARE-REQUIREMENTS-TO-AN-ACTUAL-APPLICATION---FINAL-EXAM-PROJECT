<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Warehouse Staff' && $_SESSION['role'] != 'Inventory Manager' && $_SESSION['role'] != 'Administrator')) {
    header("Location: index.php");
    exit();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['product_id']);
    $type = $_POST['move_type'];
    $qty = intval($_POST['qty']);

    $item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
    if ($item && $qty > 0) {
        $new_qty = ($type == 'IN') ? ($item['quantity'] + $qty) : max(0, $item['quantity'] - $qty);
        mysqli_query($conn, "UPDATE products SET quantity=$new_qty WHERE id=$id");
        log_action($conn, $_SESSION['username'], "Warehouse stock $type ($qty " . $item['unit'] . ") for " . $item['sku']);
        $msg = "Stock movement recorded: " . $item['sku'] . " updated to $new_qty " . $item['unit'] . ".";
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$products_list = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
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
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <?php if ($msg) echo "<div class='card' style='border-color:var(--border-strong); padding:14px 20px; font-size:13.5px; color:var(--accent-bright);'>$msg</div>"; ?>

    <div class="card beam-card">
        <h2>Warehouse Operations</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Record incoming stock deliveries or dispatch outbound warehouse orders.</p>
        <form method="POST" style="display:grid; grid-template-columns: 2fr 1fr 1fr auto; gap:14px; align-items:end;">
            <div>
                <label>Select Item SKU</label>
                <select name="product_id" style="margin-bottom:0;">
                    <?php while($opt = mysqli_fetch_assoc($products)): ?>
                        <option value="<?php echo $opt['id']; ?>"><?php echo $opt['sku'] . " - " . $opt['product_name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label>Movement Type</label>
                <select name="move_type" style="margin-bottom:0;">
                    <option value="IN">Stock In (+)</option>
                    <option value="OUT">Dispatch (-)</option>
                </select>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="qty" min="1" value="10" style="margin-bottom:0;" required>
            </div>
            <button type="submit" class="btn" style="height:44px;">Record Movement</button>
        </form>
    </div>

    <div class="card">
        <h3>Warehouse Storage Balance</h3>
        <table>
            <tr>
                <th>SKU Code</th>
                <th>Item Name</th>
                <th>Unit</th>
                <th>Available Qty</th>
                <th>Status</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($products_list)): ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $row['sku']; ?></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo $row['unit']; ?></td>
                <td class="mono-font" style="font-weight:600;"><?php echo $row['quantity']; ?></td>
                <td>
                    <?php if ($row['quantity'] < 50): ?>
                        <span class="badge" style="border-color:rgba(251,113,133,0.45); color:var(--danger); background:rgba(251,113,133,0.12);">Low stock</span>
                    <?php else: ?>
                        <span class="badge">Optimal</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>