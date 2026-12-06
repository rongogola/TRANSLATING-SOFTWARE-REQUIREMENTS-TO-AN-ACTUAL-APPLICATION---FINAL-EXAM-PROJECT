<?php
include 'db.php';
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Auditor' && $_SESSION['role'] != 'Administrator')) {
    header("Location: index.php");
    exit();
}
$logs_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM audit_logs"))['c'];
$total_val = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity * unit_cost) AS v FROM products"))['v'];
$logs = mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY id DESC LIMIT 12");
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
        <span class="badge"><span class="status-dot"></span> Auditor (Read-Only)</span>
    </div>
    <div class="nav-actions">
        <span style="font-size:13px; color:var(--text-muted);"><?php echo $_SESSION['full_name']; ?></span>
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="grid">
        <div class="stat-box">
            <h3>Access Mode</h3>
            <p style="color:var(--accent-bright);">Read-Only</p>
        </div>
        <div class="stat-box">
            <h3>Verified Asset Value</h3>
            <p>₱<?php echo number_format($total_val, 2); ?></p>
        </div>
        <div class="stat-box">
            <h3>Recorded Audit Entries</h3>
            <p><?php echo $logs_count; ?></p>
        </div>
    </div>

    <div class="card beam-card">
        <h2>Auditor Compliance &amp; Activity Trail</h2>
        <p style="color:var(--text-muted); font-size:14px;">Read-only inspection of system trails and inventory balances for compliance verification.</p>
        <table>
            <tr>
                <th>Trace ID</th>
                <th>User</th>
                <th>Recorded Action</th>
                <th>Timestamp</th>
            </tr>
            <?php while($l = mysqli_fetch_assoc($logs)): ?>
            <tr>
                <td class="mono-font" style="color:var(--text-muted);">#<?php echo $l['id']; ?></td>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $l['username']; ?></td>
                <td><?php echo $l['action_description']; ?></td>
                <td class="mono-font" style="font-size:12.5px; color:var(--text-muted);"><?php echo $l['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>