<?php
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Administrator') {
    header("Location: index.php");
    exit();
}
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM users"))['c'];
$items_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM products"))['c'];
$logs_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM audit_logs"))['c'];
$logs = mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY id DESC LIMIT 5");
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
        <span style="font-size:13px; color:var(--text-muted);"><?php echo $_SESSION['full_name']; ?></span>
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
        <a href="logout.php" class="logout-link">Sign out</a>
    </div>
</div>

<div class="container">
    <div class="menu-links">
        <a href="admin_home.php" class="btn">Dashboard</a>
        <a href="admin_users.php" class="btn btn-outline">Users &amp; Roles</a>
        <a href="admin_config.php" class="btn btn-outline">System Configuration</a>
        <a href="admin_logs.php" class="btn btn-outline">Audit Logs</a>
        <a href="manager_home.php" class="btn btn-outline">Override: Inventory</a>
    </div>

    <div class="grid">
        <div class="stat-box">
            <h3>Registered Users</h3>
            <p><?php echo $users_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Catalog SKUs</h3>
            <p><?php echo $items_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Audit Events</h3>
            <p><?php echo $logs_count; ?></p>
        </div>
        <div class="stat-box">
            <h3>Access Clearance</h3>
            <p style="color:var(--accent-bright);">Full Root</p>
        </div>
    </div>

    <div class="card beam-card">
        <h2>Administrator Overview</h2>
        <p style="color:var(--text-muted); font-size:14px;">Recent authentication and system configuration events across the workspace.</p>
        <table>
            <tr>
                <th>Log ID</th>
                <th>User</th>
                <th>Activity Description</th>
                <th>Timestamp</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($logs)): ?>
            <tr>
                <td class="mono-font" style="color:var(--text-muted);">#<?php echo $row['id']; ?></td>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $row['username']; ?></td>
                <td><?php echo $row['action_description']; ?></td>
                <td class="mono-font" style="font-size:12.5px; color:var(--text-muted);"><?php echo $row['created_at']; ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>