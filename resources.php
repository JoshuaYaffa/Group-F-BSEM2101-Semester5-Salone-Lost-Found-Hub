<?php
require_once "db.php";
include 'includes/header.php';

// Fetch resources from the database
$result = mysqli_query($conn, "SELECT * FROM resources ORDER BY created_at DESC");
?>

    <main style="padding: 40px 8%; min-height: 70vh;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--deep-blue); font-size: 2.5rem; margin-bottom: 10px;">Resources & Safety Guides</h1>
            <p class="muted" style="font-size: 1.1rem;">Helpful tips to keep your belongings safe and secure.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; max-width: 1000px; margin: 0 auto;">
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while($resource = mysqli_fetch_assoc($result)): ?>
                    <div class="dashboard-card" style="border-left: 5px solid var(--blue); background: white;">
                        <h2 style="color: var(--blue); margin-top: 0; font-size: 1.4rem;">📖 <?php echo htmlspecialchars($resource['title']); ?></h2>
                        <p style="line-height: 1.7; color: var(--text); font-size: 0.95rem;">
                            <?php echo nl2br(htmlspecialchars($resource['content'])); ?>
                        </p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: white; border-radius: 14px;">
                    <p class="muted">No resources available yet. Check back later!</p>
                </div>
            <?php endif; ?>

        </div>
    </main>

<?php include 'includes/footer.php'; ?>