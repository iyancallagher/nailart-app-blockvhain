<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="nav">
    <div class="brand">
        <div class="logo-circle">NA</div>
        <div>
            <div class="brand-title">d'Nailart</div>
            <div class="brand-sub">Digital Nail Designs</div>
        </div>
    </div>

    <nav class="nav-menu">
        <a href="index.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="orders.php">My Orders</a>

        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin'): ?>
            <a href="admin/index.php" class="admin-link">Admin Panel</a>
        <?php endif; ?>
    </nav>

    <div class="nav-menu">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="login-btn">Register</a>
        <?php else: ?>
            <span class="user-pill">
                Hi, <?= htmlspecialchars($_SESSION['username']) ?>
            </span>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php endif; ?>
    </div>
</div>
