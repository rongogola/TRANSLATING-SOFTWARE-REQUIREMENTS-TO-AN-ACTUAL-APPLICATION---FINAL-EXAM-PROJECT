<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Inventory Manager' && $_SESSION['role'] != 'Administrator')) {
    header("Location: index.php");
    exit();
}

$msg = "";

// 1. Create Sales Order
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_so'])) {
    $cust = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $pid = intval($_POST['product_id']);
    $qty = intval($_POST['quantity']);

    $prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$pid"));
    $total = $prod['unit_cost'] * $qty;
    $so_num = "SO-2026-" . str_pad(rand(2, 999), 3, "0", STR_PAD_LEFT);

    mysqli_query($conn, "INSERT INTO sales_orders (so_number, customer_name, product_id, quantity, total_amount, status) VALUES ('$so_num', '$cust', $pid, $qty, $total, 'Approved')");
    log_action($conn, $_SESSION['username'], "Created Sales Order $so_num for $cust (₱$total)");
    $msg = "Sales Order $so_num created and approved.";
}

// 2. Generate Invoice from Sales Order
if (isset($_GET['generate_inv'])) {
    $so_id = intval($_GET['generate_inv']);
    $so = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sales_orders WHERE id=$so_id"));
    if ($so && $so['status'] == 'Approved') {
        $inv_num = "VGS-2026-INV-" . str_pad($so_id, 3, "0", STR_PAD_LEFT);
        $cust = mysqli_real_escape_string($conn, $so['customer_name']);
        $amt = $so['total_amount'];

        mysqli_query($conn, "INSERT INTO customer_invoices (invoice_number, so_id, customer_name, amount, status) VALUES ('$inv_num', $so_id, '$cust', $amt, 'Unpaid')");
        mysqli_query($conn, "UPDATE sales_orders SET status='Invoiced' WHERE id=$so_id");

        // Deduct stock & Post to General Ledger (AR + Sales, COGS + Inventory)
        mysqli_query($conn, "UPDATE products SET quantity = quantity - {$so['quantity']} WHERE id={$so['product_id']}");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$inv_num', '1100 - Accounts Receivable', $amt, 0.00, 'Customer Invoice $inv_num - $cust')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$inv_num', '4000 - Sales Revenue', 0.00, $amt, 'Revenue recognized for $inv_num')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$inv_num', '5000 - Cost of Goods Sold', $amt, 0.00, 'COGS for $inv_num')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('$inv_num', '1200 - Inventory Asset', 0.00, $amt, 'Inventory dispatch for $inv_num')");

        log_action($conn, $_SESSION['username'], "Generated Customer Invoice $inv_num from {$so['so_number']}");
        $msg = "Invoice $inv_num generated from {$so['so_number']} and posted to General Ledger.";
    }
}

// 3. Record Payment Receipt
if (isset($_GET['pay_inv'])) {
    $inv_id = intval($_GET['pay_inv']);
    $inv = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM customer_invoices WHERE id=$inv_id"));
    if ($inv && $inv['status'] == 'Unpaid') {
        $amt = $inv['amount'];
        $inv_num = $inv['invoice_number'];
        mysqli_query($conn, "UPDATE customer_invoices SET status='Paid', payment_method='Bank Transfer' WHERE id=$inv_id");

        // Post Payment Receipt to General Ledger
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('RCPT-$inv_id', '1010 - Cash & Bank', $amt, 0.00, 'Payment received for $inv_num')");
        mysqli_query($conn, "INSERT INTO general_ledger (reference_no, account_name, debit, credit, description) VALUES ('RCPT-$inv_id', '1100 - Accounts Receivable', 0.00, $amt, 'Settled AR for $inv_num')");

        log_action($conn, $_SESSION['username'], "Recorded payment receipt for $inv_num (₱$amt)");
        $msg = "Payment receipt recorded for $inv_num. Status updated to Paid.";
    }
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
$orders = mysqli_query($conn, "SELECT s.*, p.product_name FROM sales_orders s JOIN products p ON s.product_id = p.id ORDER BY s.id DESC");
$invoices = mysqli_query($conn, "SELECT * FROM customer_invoices ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Invoicing & Payments</title>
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
        <a href="customer_invoicing.php" class="btn">Customer Invoicing</a>
        <a href="general_ledger.php" class="btn btn-outline">General Ledger</a>
    </div>

    <?php if ($msg) echo "<div class='card' style='border-color:var(--border-strong); padding:14px 20px; font-size:13.5px; color:var(--accent-bright);'>$msg</div>"; ?>

    <div class="card beam-card">
        <h2>1. Sales Orders (Create &amp; Generate Invoices)</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:18px;">Create customer sales orders and convert approved orders directly into itemized customer invoices.</p>

        <form method="POST" style="display:grid; grid-template-columns: 1.5fr 1.5fr 0.8fr auto; gap:12px; align-items:end; margin-bottom:20px;">
            <div>
                <label>Customer Name</label>
                <input type="text" name="customer_name" placeholder="Metro Trading Inc." style="margin-bottom:0;" required>
            </div>
            <div>
                <label>Select Item SKU</label>
                <select name="product_id" style="margin-bottom:0;">
                    <?php while($p = mysqli_fetch_assoc($products)): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo $p['sku'] . " - " . $p['product_name'] . " (₱" . $p['unit_cost'] . ")"; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label>Quantity</label>
                <input type="number" name="quantity" value="5" min="1" style="margin-bottom:0;" required>
            </div>
            <button type="submit" name="create_so" class="btn" style="height:44px;">Create Sales Order</button>
        </form>

        <table>
            <tr>
                <th>SO Number</th>
                <th>Customer</th>
                <th>Item</th>
                <th>Qty</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($so = mysqli_fetch_assoc($orders)): ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $so['so_number']; ?></td>
                <td><?php echo $so['customer_name']; ?></td>
                <td><?php echo $so['product_name']; ?></td>
                <td class="mono-font"><?php echo $so['quantity']; ?></td>
                <td class="mono-font">₱<?php echo number_format($so['total_amount'], 2); ?></td>
                <td><span class="badge"><?php echo $so['status']; ?></span></td>
                <td>
                    <?php if($so['status'] == 'Approved'): ?>
                        <a href="customer_invoicing.php?generate_inv=<?php echo $so['id']; ?>" class="btn" style="padding:6px 12px; font-size:12px;">Generate Invoice</a>
                    <?php else: ?>
                        <span style="color:var(--text-muted); font-size:12px;">Invoice Created</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h2>2. Customer Invoices &amp; Payment Receipts</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:12px;">Track generated customer invoices and record incoming payment receipts.</p>
        <table>
            <tr>
                <th>Invoice #</th>
                <th>Customer</th>
                <th>Amount Due</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php while($inv = mysqli_fetch_assoc($invoices)): ?>
            <tr>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $inv['invoice_number']; ?></td>
                <td><?php echo $inv['customer_name']; ?></td>
                <td class="mono-font">₱<?php echo number_format($inv['amount'], 2); ?></td>
                <td><?php echo $inv['payment_method']; ?></td>
                <td>
                    <?php if($inv['status'] == 'Paid'): ?>
                        <span class="badge" style="color:#34d399; border-color:rgba(52,211,153,0.4);">Paid</span>
                    <?php else: ?>
                        <span class="badge" style="color:var(--danger); border-color:rgba(251,113,133,0.4);">Unpaid</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($inv['status'] == 'Unpaid'): ?>
                        <a href="customer_invoicing.php?pay_inv=<?php echo $inv['id']; ?>" class="btn" style="padding:6px 12px; font-size:12px;">Record Receipt</a>
                    <?php else: ?>
                        <span style="color:#34d399; font-size:12px; font-weight:600;">Receipt Logged</span>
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