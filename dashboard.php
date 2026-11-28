<?php
require_once "db.php";
include 'includes/header.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: /salone-lost-found/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$name = htmlspecialchars($_SESSION["user_name"] ?? "User");
$role = $_SESSION["user_role"] ?? "member";

// Fetch User Stats
$stmt = mysqli_prepare($conn, "SELECT 
    (SELECT COUNT(*) FROM items WHERE user_id = ? AND type = 'Lost') as lost_count,
    (SELECT COUNT(*) FROM items WHERE user_id = ? AND type = 'Found') as found_count
");
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Fetch Recent Items
$recent_query = "SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC LIMIT 3";
$recent_stmt = mysqli_prepare($conn, $recent_query);
mysqli_stmt_bind_param($recent_stmt, "i", $user_id);
mysqli_stmt_execute($recent_stmt);
$recent_result = mysqli_stmt_get_result($recent_stmt);
?>

    <main class="dashboard-main">
        <section class="dashboard-welcome">
            <p class="eyebrow">YOUR PERSONAL DASHBOARD</p>
            <h1>Welcome, <?php echo $name; ?>!</h1>
            <p>You have successfully logged in to Salone Lost & Found Hub.</p>
            
            <?php if ($role === 'admin'): ?>
                <div style="margin-top: 15px;">
                    <a href="/salone-lost-found/admin.php" class="button" style="background: var(--gold); border-color: var(--gold); color: #000;">👑 Go to Admin Panel</a>
                </div>
            <?php endif; ?>
        </section>

        <section class="dashboard-cards">
            <article class="dashboard-card">
                <span class="card-number">01</span>
                <h2>Your Account</h2>
                <p>You are signed in successfully as a <strong><?php echo htmlspecialchars($role); ?></strong>.</p>
                <p style="margin-top: 10px; color: var(--blue); font-weight: bold;">
                    Lost Items Reported: <?php echo $stats['lost_count']; ?><br>
                    Found Items Reported: <?php echo $stats['found_count']; ?>
                </p>
                <br>
                <a href="/salone-lost-found/profile.php" class="button button-light" style="padding: 8px 15px; font-size: 0.9rem;">View Profile</a>
            </article>
            
            <article class="dashboard-card">
                <span class="card-number">02</span>
                <h2>Report an Item</h2>
                <p>Lost something? Or found something? Let the community know right away.</p>
                <br>
                <a href="/salone-lost-found/report_item.php" class="button" style="padding: 8px 15px; font-size: 0.9rem;">Report Item</a>
            </article>
            
            <article class="dashboard-card">
                <span class="card-number">03</span>
                <h2>Browse Items</h2>
                <p>Check the latest lost and found reports and help reconnect people with their belongings.</p>
                <br>
                <a href="/salone-lost-found/browse_items.php" class="button button-light" style="padding: 8px 15px; font-size: 0.9rem;">Browse Now</a>
            </article>
        </section>

        <!-- NEW: Recent Activity Section -->
        <section style="margin-top: 40px;">
            <h2 style="color: var(--deep-blue); margin-bottom: 20px;">Your Recent Reports</h2>
            
            <?php if (mysqli_num_rows($recent_result) > 0): ?>
                <div style="background: white; border-radius: 14px; border: 1px solid #e0e8f1; overflow: hidden;">
                    <?php while($item = mysqli_fetch_assoc($recent_result)): ?>
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid #eee;">
                            <div>
                                <span class="badge <?php echo $item['type'] === 'Lost' ? 'badge-lost' : 'badge-found'; ?>" style="margin-bottom: 5px; font-size: 0.7rem;">
                                    <?php echo $item['type']; ?>
                                </span>
                                <h4 style="margin: 0; color: var(--deep-blue);"><?php echo htmlspecialchars($item['title']); ?></h4>
                            </div>
                            <div>
                                <a href="/salone-lost-found/item_details.php?id=<?php echo $item['id']; ?>" class="button button-light" style="padding: 6px 12px; font-size: 0.8rem;">View</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1; text-align: center;">
                    <p class="muted">You haven't reported any items yet.</p>
                </div>
            <?php endif; ?>
        </section>
    </main>

<?php include 'includes/footer.php'; ?>