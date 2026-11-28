<?php
require_once "db.php";
include 'includes/header.php'; 
?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-text">
            <p class="eyebrow">COMMUNITY • CARE • CONNECTION</p>
            <h1>Lost something? Let's help you find it.</h1>
            <p class="intro">
                A simple community website designed to help people in Sierra Leone
                reconnect with belongings that have been lost or found.
            </p>
            <div class="hero-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="button" href="/salone-lost-found/dashboard.php">Go to Dashboard</a>
                    <a class="button button-light" href="/salone-lost-found/browse_items.php">Browse Items</a>
                <?php else: ?>
                    <a class="button" href="/salone-lost-found/register.php">Create an account</a>
                    <a class="button button-light" href="/salone-lost-found/login.php">Log in</a>
                <?php endif; ?>
            </div>
            <p class="date-note">Today is <?php echo date("l, F jS, Y"); ?></p>
        </div>

        <div class="hero-art">
            <img src="/salone-lost-found/images/Salone lost and found pic.jpeg" alt="Salone Lost & Found Hub emblem">
            <div class="logo-caption">
                <strong>Lost it. Found it. Reconnect.</strong>
                <span>Helping Sierra Leone, one item at a time.</span>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section style="padding: 40px 8%; background: white; text-align: center; border-bottom: 1px solid #eee;">
        <div style="max-width: 800px; margin: 0 auto;">
            <h2 style="color: var(--deep-blue); font-size: 2rem; margin-bottom: 10px;">Community Impact</h2>
            <p class="muted" style="margin-bottom: 30px;">Together, we are making a difference.</p>
            
            <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap;">
                <?php
                // Fetch the count of resolved items
                $resolved_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE status = 'Resolved'");
                $resolved_count = mysqli_fetch_assoc($resolved_query)['count'];
                
                // Fetch total users
                $users_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM users");
                $users_count = mysqli_fetch_assoc($users_query)['count'];
                ?>
                
                <div>
                    <h3 style="font-size: 3rem; color: var(--green); margin: 0;"><?php echo $resolved_count; ?></h3>
                    <p style="font-weight: bold; color: var(--muted);">Items Reunited</p>
                </div>
                <div>
                    <h3 style="font-size: 3rem; color: var(--blue); margin: 0;"><?php echo $users_count; ?></h3>
                    <p style="font-weight: bold; color: var(--muted);">Community Members</p>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS SECTION -->
    <section style="padding: 60px 8%; background: #f6f9fd;">
        <h2 style="text-align: center; color: var(--deep-blue); margin-bottom: 40px; font-size: 2rem;">How it works</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 30px; max-width: 1000px; margin: 0 auto;">
            
            <!-- Step 1 -->
            <article style="background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <span class="card-number">01</span>
                <h3 style="color: var(--deep-blue); margin: 10px 0;">Create an account</h3>
                <p style="color: var(--muted); line-height: 1.6;">Register securely with your name, email, and password to join the community hub.</p>
            </article>
            
            <!-- Step 2 -->
            <article style="background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <span class="card-number">02</span>
                <h3 style="color: var(--deep-blue); margin: 10px 0;">Report or Browse</h3>
                <p style="color: var(--muted); line-height: 1.6;">Found something? Report it with a picture. Lost something? Browse our database to see if it was found.</p>
            </article>
            
            <!-- Step 3 -->
            <article style="background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
                <span class="card-number">03</span>
                <h3 style="color: var(--deep-blue); margin: 10px 0;">Reconnect safely</h3>
                <p style="color: var(--muted); line-height: 1.6;">Leave a comment on the item's page, arrange a safe exchange, and get your belongings back.</p>
            </article>

        </div>
    </section>

<?php include 'includes/footer.php'; ?>