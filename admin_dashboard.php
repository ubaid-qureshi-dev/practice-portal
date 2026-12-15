<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}

require_once 'config.php';

$summaryResult = $conn->query(
    "SELECT COUNT(*) AS total_users,
            COALESCE(SUM(role = 'admin'), 0) AS admin_count,
            COALESCE(SUM(role = 'user'), 0) AS user_count,
            COALESCE(SUM(DATE(created_at) = CURDATE()), 0) AS joined_today
     FROM users"
);
if (!$summaryResult) {
    die('Unable to load dashboard summary: ' . htmlspecialchars($conn->error));
}
$summary = $summaryResult->fetch_assoc();

$usersResult = $conn->query(
    'SELECT name, email, role, created_at FROM users ORDER BY id DESC LIMIT 6'
);
if (!$usersResult) {
    die('Unable to load recent users: ' . htmlspecialchars($conn->error));
}
$recentUsers = $usersResult->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Practice Portal</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-layout">
        <aside class="dashboard-sidebar">
            <a class="brand" href="#overview"><span class="brand-mark">P</span> Practice<span>Portal</span></a>
            <p class="sidebar-label">ADMIN MENU</p>
            <nav class="sidebar-nav">
                <a class="nav-link active" href="#overview"><span>▦</span> Overview</a>
                <a class="nav-link" href="#users"><span>♙</span> Users</a>
                <a class="nav-link" href="#activity"><span>◷</span> Activity</a>
            </nav>
            <div class="sidebar-note">
                <span class="online-dot"></span>
                <div><strong>System online</strong><small>Everything is running</small></div>
            </div>
        </aside>

        <main class="dashboard-main" id="overview">
            <header class="dashboard-topbar">
                <div>
                    <p class="eyebrow">ADMINISTRATION</p>
                    <h1>Dashboard</h1>
                </div>
                <div class="topbar-user">
                    <div class="avatar"><?= htmlspecialchars(strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1)), ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="topbar-user-info">
                        <strong><?= htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>Administrator</small>
                    </div>
                    <form method="post">
                        <button class="logout-button" type="submit" name="logout" value="1">Log out</button>
                    </form>
                </div>
            </header>

            <section class="welcome-banner">
                <div>
                    <p class="eyebrow">YOUR WORKSPACE</p>
                    <h2>Welcome back, <?= htmlspecialchars($_SESSION['name'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?> 👋</h2>
                    <p>Here is a quick look at what is happening in your portal.</p>
                </div>
                <div class="welcome-icon">✦</div>
            </section>

            <section class="stats-grid" aria-label="User statistics">
                <article class="stat-card">
                    <div class="stat-icon purple">♙</div>
                    <p>Total accounts</p>
                    <strong><?= (int) $summary['total_users'] ?></strong>
                    <small>Registered in the portal</small>
                </article>
                <article class="stat-card">
                    <div class="stat-icon blue">♧</div>
                    <p>User accounts</p>
                    <strong><?= (int) $summary['user_count'] ?></strong>
                    <small>Standard members</small>
                </article>
                <article class="stat-card">
                    <div class="stat-icon orange">♛</div>
                    <p>Administrators</p>
                    <strong><?= (int) $summary['admin_count'] ?></strong>
                    <small>Admin access accounts</small>
                </article>
                <article class="stat-card">
                    <div class="stat-icon green">↗</div>
                    <p>Joined today</p>
                    <strong><?= (int) $summary['joined_today'] ?></strong>
                    <small>New accounts today</small>
                </article>
            </section>

            <section class="content-card" id="users">
                <div class="section-heading">
                    <div><p class="eyebrow">MEMBERS</p><h2>Recent accounts</h2></div>
                    <span class="subtle-label">Latest 6 registrations</span>
                </div>
                <?php if (count($recentUsers) > 0): ?>
                    <div class="table-wrap">
                        <table class="dashboard-table">
                            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr></thead>
                            <tbody>
                                <?php foreach ($recentUsers as $user): ?>
                                    <tr>
                                        <td><strong><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="role-badge <?= $user['role'] === 'admin' ? 'role-admin' : 'role-user' ?>"><?= htmlspecialchars(ucfirst($user['role']), ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td><?= htmlspecialchars(date('M j, Y', strtotime($user['created_at'])), ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state"><span>♙</span><strong>No accounts yet</strong><p>New registrations will show up here.</p></div>
                <?php endif; ?>
            </section>

            <section class="content-card activity-card" id="activity">
                <div class="section-heading">
                    <div><p class="eyebrow">STATUS</p><h2>Workspace overview</h2></div>
                </div>
                <div class="status-row"><span class="status-check">✓</span><div><strong>Account management is ready</strong><p>New sign-ups appear automatically in the recent accounts list.</p></div><span class="status-pill">Operational</span></div>
                <div class="status-row"><span class="status-check">✓</span><div><strong>Administrator session active</strong><p>You are signed in as <?= htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>.</p></div><span class="status-pill">Secure</span></div>
            </section>

            <footer class="dashboard-footer">Practice Portal <span>·</span> Admin workspace</footer>
        </main>
    </div>
</body>
</html>
