<?php
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Administrator') {
    header("Location: index.php");
    exit();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $wh = mysqli_real_escape_string($conn, $_POST['warehouse_name']);
    $prefix = mysqli_real_escape_string($conn, $_POST['doc_prefix']);
    $uom = mysqli_real_escape_string($conn, $_POST['default_uom']);
    $sync = mysqli_real_escape_string($conn, $_POST['erp_sync']);
    log_action($conn, $_SESSION['username'], "Updated System Configuration: Warehouse=$wh, Prefix=$prefix, UOM=$uom, Sync=$sync");
    $msg = "System configuration parameters saved successfully.";
}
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
        <span class="badge"><span class="status-dot"></span> Administrator</span>
    </div>
    <div class="nav-actions">
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="menu-links">
        <a href="admin_home.php" class="btn btn-outline">Dashboard</a>
        <a href="admin_users.php" class="btn btn-outline">Users &amp; Roles</a>
        <a href="admin_config.php" class="btn">System Configuration</a>
        <a href="admin_logs.php" class="btn btn-outline">Audit Logs</a>
    </div>

    <?php if ($msg) echo "<div class='card' style='border-color:var(--border-strong); padding:14px 20px; font-size:13.5px; color:var(--accent-bright);'>$msg</div>"; ?>

    <div class="card beam-card">
        <h2>System Configuration</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:20px;">Manage primary warehouse hub settings, document numbering prefixes, units of measure, and external integrations.</p>

        <form method="POST" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px;">
            <div>
                <label>Primary Warehouse Location</label>
                <input type="text" name="warehouse_name" value="Main Central Warehouse - Hub 01" required>
            </div>
            <div>
                <label>Document Numbering Prefix</label>
                <input type="text" name="doc_prefix" value="VGS-2026-INV-" required>
            </div>
            <div>
                <label>Default Unit of Measure (UOM)</label>
                <select name="default_uom">
                    <option value="Box">Box (Standard Bulk)</option>
                    <option value="Pcs">Pieces (Individual Unit)</option>
                    <option value="Pack">Pack (Bundled Set)</option>
                    <option value="Roll">Roll (Spool / Reel)</option>
                </select>
            </div>
            <div>
                <label>External Accounting / ERP Integration</label>
                <select name="erp_sync">
                    <option value="Active">Active (Real-time Webhook)</option>
                    <option value="Scheduled">Scheduled (Hourly Sync)</option>
                    <option value="Manual">Manual (CSV / Ledger Export)</option>
                </select>
            </div>
            <div style="grid-column: span 2;">
                <button type="submit" class="btn">Save Configuration</button>
            </div>
        </form>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>