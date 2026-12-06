<?php
include 'db.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Administrator') {
    header("Location: index.php");
    exit();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_user'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);

    if (mysqli_query($conn, "INSERT INTO users (full_name, username, password, role) VALUES ('$full_name', '$username', '$password', '$role')")) {
        log_action($conn, $_SESSION['username'], "Created user '$username' with role $role");
        $msg = "User '$username' created and assigned to $role.";
    }
}

if (isset($_GET['reset_id'])) {
    $rid = intval($_GET['reset_id']);
    mysqli_query($conn, "UPDATE users SET password='1234' WHERE id=$rid");
    log_action($conn, $_SESSION['username'], "Reset password to default for user ID #$rid");
    $msg = "Password reset to default (1234) for user #$rid.";
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC");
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
        <a href="admin_users.php" class="btn">Users &amp; Roles</a>
        <a href="admin_config.php" class="btn btn-outline">System Configuration</a>
        <a href="admin_logs.php" class="btn btn-outline">Audit Logs</a>
    </div>

    <?php if ($msg) echo "<div class='card' style='border-color:var(--border-strong); padding:14px 20px; font-size:13.5px; color:var(--accent-bright);'>$msg</div>"; ?>

    <div class="card beam-card">
        <h2>Create User &amp; Assign Role</h2>
        <p style="color:var(--text-muted); font-size:14px; margin-bottom:18px;">Provision new workspace accounts and configure role-based permissions.</p>
        <form method="POST" style="display:grid; grid-template-columns: 1.5fr 1fr 1fr 1.2fr auto; gap:12px; align-items:end;">
            <div>
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="Carlo Mendoza" style="margin-bottom:0;" required>
            </div>
            <div>
                <label>Username</label>
                <input type="text" name="username" placeholder="cmendoza" style="margin-bottom:0;" required>
            </div>
            <div>
                <label>Temporary Password</label>
                <input type="text" name="password" value="1234" style="margin-bottom:0;" required>
            </div>
            <div>
                <label>Assigned Role</label>
                <select name="role" style="margin-bottom:0;">
                    <option value="Administrator">Administrator</option>
                    <option value="Inventory Manager">Inventory Manager</option>
                    <option value="Warehouse Staff">Warehouse Staff</option>
                    <option value="Auditor">Auditor</option>
                </select>
            </div>
            <button type="submit" name="create_user" class="btn" style="height:44px;">Create User</button>
        </form>
    </div>

    <div class="card">
        <h3>Active User Directory</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Username</th>
                <th>Assigned Role</th>
                <th>Action</th>
            </tr>
            <?php while($u = mysqli_fetch_assoc($users)): ?>
            <tr>
                <td class="mono-font" style="color:var(--text-muted);">#<?php echo $u['id']; ?></td>
                <td><?php echo $u['full_name']; ?></td>
                <td class="mono-font" style="color:var(--accent-bright); font-weight:600;"><?php echo $u['username']; ?></td>
                <td><span class="badge"><?php echo $u['role']; ?></span></td>
                <td>
                    <a href="admin_users.php?reset_id=<?php echo $u['id']; ?>" class="btn btn-outline" style="padding:6px 12px; font-size:12px;">Reset password</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>

<script src="theme.js"></script>
</body>
</html>