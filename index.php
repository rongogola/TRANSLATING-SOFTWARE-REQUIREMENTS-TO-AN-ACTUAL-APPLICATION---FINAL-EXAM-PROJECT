<?php
include 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        log_action($conn, $user['username'], "Signed in as " . $user['role']);

        if ($user['role'] == 'Administrator') header("Location: admin_home.php");
        elseif ($user['role'] == 'Inventory Manager') header("Location: manager_home.php");
        elseif ($user['role'] == 'Warehouse Staff') header("Location: warehouse_home.php");
        elseif ($user['role'] == 'Auditor') header("Location: auditor_home.php");
        exit();
    } else {
        $error = "Invalid username or password. Please try again.";
    }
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

<div class="login-wrapper">
    <div style="width:100%; max-width:960px; display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <span class="badge"><span class="status-dot"></span> Enterprise Inventory &amp; RBAC</span>
        <button id="theme-btn" class="theme-toggle" onclick="toggleTheme()"></button>
    </div>

    <div class="showcase-shell">
        <div class="showcase-left">
            <div>
                <div class="brand-group" style="margin-bottom: 24px;">
                    <div class="brand-mark">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                            <polyline points="2 17 12 22 22 17"></polyline>
                            <polyline points="2 12 12 17 22 12"></polyline>
                        </svg>
                    </div>
                    <span style="font-weight:700; font-size:15px; letter-spacing:-0.01em;">Vanguard Stock</span>
                </div>

                <h1 class="gradient-title" style="font-size: 36px; line-height: 1.15; margin-bottom: 14px;">Precision inventory control for every role.</h1>
                <p style="color: var(--text-muted); font-size: 14.5px; line-height: 1.6;">Unified stock telemetry, real-time warehouse movements, valuation reporting, and immutable audit trails in one secure workspace.</p>

                <div class="feature-pill-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                        <div>
                            <div style="font-size:13.5px; font-weight:600;">Role-based workspace routing</div>
                            <div style="font-size:12px; color:var(--text-muted);">Dedicated portals for Admin, Manager, Staff, and Auditor</div>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <svg class="svg-icon" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                        </div>
                        <div>
                            <div style="font-size:13.5px; font-weight:600;">Live valuation &amp; stock tracking</div>
                            <div style="font-size:12px; color:var(--text-muted);">FIFO, Weighted Average, and Standard Cost reporting</div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="font-size:12px; color:var(--text-muted); display:flex; align-items:center; gap:8px; margin-top:24px;">
                <span class="status-dot"></span>
                <span>Connected to MySQL inventory_db</span>
            </div>
        </div>

        <div class="showcase-right">
            <h2 style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 6px;">Welcome back</h2>
            <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 24px;">Enter your credentials or select a demo role below</p>

            <?php if ($error) echo "<div style='background:rgba(244,63,94,0.12); border:1px solid rgba(244,63,94,0.35); color:var(--danger); padding:11px 14px; border-radius:10px; margin-bottom:18px; font-size:13px; font-weight:500;'>$error</div>"; ?>

            <form method="POST">
                <label>Username</label>
                <div class="input-group">
                    <span class="input-icon">
                        <svg class="svg-icon" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    </span>
                    <input type="text" id="user_input" name="username" placeholder="Enter your username" required>
                </div>

                <label>Password</label>
                <div class="input-group">
                    <span class="input-icon">
                        <svg class="svg-icon" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    </span>
                    <input type="password" id="pass_input" name="password" placeholder="Enter your password" required>
                </div>

                <button type="submit" class="btn" style="width:100%; margin-top: 4px; padding: 13px;">
                    <span>Sign in to workspace</span>
                    <svg class="svg-icon" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>

            <div class="role-chips">
                <div class="chip" onclick="fillLogin('admin')">
                    <svg class="svg-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                    <span>Admin</span>
                </div>
                <div class="chip" onclick="fillLogin('manager')">
                    <svg class="svg-icon" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                    <span>Manager</span>
                </div>
                <div class="chip" onclick="fillLogin('warehouse')">
                    <svg class="svg-icon" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"></rect><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path></svg>
                    <span>Staff</span>
                </div>
                <div class="chip" onclick="fillLogin('auditor')">
                    <svg class="svg-icon" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                    <span>Auditor</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillLogin(role) {
    document.getElementById('user_input').value = role;
    document.getElementById('pass_input').value = '1234';
}
</script>
<script src="theme.js"></script>
</body>
</html>