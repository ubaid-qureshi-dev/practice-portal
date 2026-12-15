<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}

$name = $_SESSION['name'] ?? 'User';
$firstName = explode(' ', trim($name))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard | Practice Portal</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-layout">
        <aside class="dashboard-sidebar">
            <a class="brand" href="#overview"><span class="brand-mark">P</span> Practice<span>Portal</span></a>
            <p class="sidebar-label">YOUR SPACE</p>
            <nav class="sidebar-nav">
                <a class="nav-link active" href="#overview"><span>▦</span> Overview</a>
                <a class="nav-link" href="#account"><span>♙</span> My account</a>
                <a class="nav-link" href="#getting-started"><span>✦</span> Getting started</a>
            </nav>
            <div class="sidebar-note">
                <span class="online-dot"></span>
                <div><strong>Account active</strong><small>Welcome to the portal</small></div>
            </div>
        </aside>

        <main class="dashboard-main" id="overview">
            <header class="dashboard-topbar">
                <div>
                    <p class="eyebrow">MEMBER AREA</p>
                    <h1>My dashboard</h1>
                </div>
                <div class="topbar-user">
                    <div class="avatar"><?= htmlspecialchars(strtoupper(substr($name, 0, 1)), ENT_QUOTES, 'UTF-8') ?></div>
                    <div class="topbar-user-info">
                        <strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong>
                        <small>Member</small>
                    </div>
                    <form method="post">
                        <button class="logout-button" type="submit" name="logout" value="1">Log out</button>
                    </form>
                </div>
            </header>

            <section class="welcome-banner user-banner">
                <div>
                    <p class="eyebrow">YOUR PERSONAL SPACE</p>
                    <h2>Hey <?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>, glad you’re here! 👋</h2>
                    <p>Your account is ready. This is your home base in Practice Portal.</p>
                </div>
                <div class="welcome-icon">✦</div>
            </section>

            <section class="member-grid" id="account">
                <article class="content-card profile-card">
                    <div class="section-heading">
                        <div><p class="eyebrow">PROFILE</p><h2>Account details</h2></div>
                        <span class="profile-avatar"><?= htmlspecialchars(strtoupper(substr($name, 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="profile-detail"><span>Full name</span><strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div class="profile-detail"><span>Email address</span><strong><?= htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong></div>
                    <div class="profile-detail"><span>Account type</span><strong>Standard member</strong></div>
                    <div class="profile-detail"><span>Status</span><strong><span class="online-dot inline-dot"></span> Active</strong></div>
                </article>
                <article class="content-card welcome-card">
                    <div class="stat-icon purple">✦</div>
                    <p class="eyebrow">A GOOD PLACE TO START</p>
                    <h2>Make yourself at home</h2>
                    <p>Your profile is set up and ready. Keep your sign-in details safe, and come back here whenever you log in.</p>
                    <a class="text-link" href="#getting-started">See your getting-started guide <span>→</span></a>
                </article>
            </section>

            <section class="content-card getting-started-card" id="getting-started">
                <div class="section-heading">
                    <div><p class="eyebrow">QUICK GUIDE</p><h2>Getting started</h2></div>
                    <span class="subtle-label">Your next steps</span>
                </div>
                <div class="steps-grid">
                    <article class="step-item"><span class="step-number">01</span><div><strong>Check your account</strong><p>Your name and email are shown in the account details card.</p></div><span class="step-done">✓</span></article>
                    <article class="step-item"><span class="step-number">02</span><div><strong>Keep your password private</strong><p>Never share your password with anyone.</p></div><span class="step-done">✓</span></article>
                    <article class="step-item"><span class="step-number">03</span><div><strong>Come back any time</strong><p>Log in again to return to your personal dashboard.</p></div><span class="step-done">✓</span></article>
                </div>
            </section>

            <section class="content-card activity-card">
                <div class="section-heading">
                    <div><p class="eyebrow">YOUR ACTIVITY</p><h2>Recent activity</h2></div>
                </div>
                <div class="empty-state"><span>◷</span><strong>You’re all caught up</strong><p>Your recent activity will appear here as you use the portal.</p></div>
            </section>

            <footer class="dashboard-footer">Practice Portal <span>·</span> Your personal workspace</footer>
        </main>
    </div>
</body>
</html>
