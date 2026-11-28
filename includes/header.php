<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Salone Lost & Found Hub</title>
    
    <!-- CSS Path -->
    <link rel="stylesheet" href="/salone-lost-found/assets/style.css">
    
    <!-- SweetAlert2 for beautiful popups -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header class="site-header">
        <a class="brand" href="/salone-lost-found/index.php">
            <img src="/salone-lost-found/images/Salone lost and found pic.jpeg" alt="Project logo">
            <span>Salone Lost & Found Hub</span>
        </a>
        <nav>
            <a href="/salone-lost-found/index.php">Home</a>
            <a href="/salone-lost-found/browse_items.php">Browse Items</a>
            <a href="/salone-lost-found/events.php">Events</a>
            <a href="/salone-lost-found/resources.php">Resources</a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- Logged in view -->
                <a href="/salone-lost-found/dashboard.php">Dashboard</a>
                
                <!-- User Profile Link -->
                <a href="/salone-lost-found/profile.php" style="display: flex; align-items: center; gap: 8px; text-decoration: none; border-left: 1px solid #ddd; padding-left: 15px; margin-left: 5px;">
                    <img src="/salone-lost-found/uploads/<?php echo htmlspecialchars($_SESSION['profile_pic'] ?? 'default.png'); ?>" 
                         alt="Profile" 
                         style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid var(--blue);">
                    <span style="font-size: 0.9rem; color: var(--deep-blue); font-weight: bold;">
                        <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>
                    </span>
                </a>
                
                <a class="nav-button" href="/salone-lost-found/logout.php">Logout</a>
            <?php else: ?>
                <!-- Logged out view -->
                <a href="/salone-lost-found/login.php">Login</a>
                <a class="nav-button" href="/salone-lost-found/register.php">Create account</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>