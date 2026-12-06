<?php
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Administrator') {
    header("Location: index.php");
    exit();
}
$logs = mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY id DESC");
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
        <a href="admin_config.php" class="btn btn-outline">System Configuration</a>
        <a href="admin_logs.php" class="btn">Audit Logs</a>
    </div>

    <div class="card beam-card">
        <h2>System Audit Logs</h2>
        <p style="color:var(--text-muted); font-size:14px;">Chronological record of user logins, account updates, configuration changes, and stock movements.</p>

        <table>
            <tr>
                <th>Log ID</th>
                <th>User</th>
                <th>Action Description</th>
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