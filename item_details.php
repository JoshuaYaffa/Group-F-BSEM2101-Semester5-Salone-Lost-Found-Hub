<?php
require_once "db.php";
include 'includes/header.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: /salone-lost-found/browse_items.php");
    exit;
}

$item_id = (int)$_GET['id'];
$message = "";

if (isset($_POST['submit_comment']) && isset($_SESSION['user_id'])) {
    $comment_text = trim($_POST['comment_text']);
    $user_id = $_SESSION['user_id'];

    if (!empty($comment_text)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO comments (item_id, user_id, comment_text) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iis", $item_id, $user_id, $comment_text);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire('Success!', 'Your comment has been posted.', 'success').then(() => {
                    window.location.href = 'item_details.php?id=$item_id';
                });
            });
        </script>";
    }
}

if (isset($_POST['resolve_item']) && isset($_SESSION['user_id'])) {
    $stmt = mysqli_prepare($conn, "UPDATE items SET status = 'Resolved' WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $item_id, $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: item_details.php?id=$item_id&resolved=1");
    exit;
}

$sql = "SELECT items.*, users.name as reporter_name, users.id as reporter_id 
        FROM items 
        JOIN users ON items.user_id = users.id 
        WHERE items.id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$item) {
    echo "<main class='dashboard-main'><h2>Item not found.</h2><a href='browse_items.php'>Go back</a></main>";
    include 'includes/footer.php';
    exit;
}
?>

    <main style="padding: 40px 8%; min-height: 70vh;">
        <a href="/salone-lost-found/browse_items.php" style="text-decoration: none; font-weight: bold; margin-bottom: 20px; display: inline-block;" class="no-print">&larr; Back to Browse</a>

        <?php if (isset($_GET['resolved'])): ?>
            <p class="success" style="max-width: 800px;" class="no-print">This item has been marked as resolved!</p>
        <?php endif; ?>

        <div class="print-header">
            <h2>LOST & FOUND NOTICE</h2>
            <p>Please help return this item to its owner.</p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1; box-shadow: 0 4px 15px rgba(0,0,0,0.05);" class="item-details-grid">
            
            <div>
                <!-- Check if image is a web link or local file -->
                <?php 
                $image_src = (strpos($item['image'], 'http') === 0) ? $item['image'] : '/salone-lost-found/uploads/' . $item['image'];
                if (empty($item['image']) || $item['image'] === 'default_item.png') {
                    echo '<div style="width: 100%; height: 300px; display: flex; align-items: center; justify-content: center; background: #e9ecef; border-radius: 8px;" class="item-image">
                            <span style="font-size: 4rem;">📦</span>
                          </div>';
                } else {
                    echo '<img src="' . htmlspecialchars($image_src) . '" alt="Item Image" style="width: 100%; border-radius: 8px; object-fit: cover;" class="item-image">';
                }
                ?>
            </div>

            <div>
                <?php if ($item['type'] === 'Lost'): ?>
                    <span class="badge badge-lost" style="font-size: 1rem;">Lost Item</span>
                <?php else: ?>
                    <span class="badge badge-found" style="font-size: 1rem;">Found Item</span>
                <?php endif; ?>

                <?php if ($item['status'] === 'Resolved'): ?>
                    <span class="badge" style="font-size: 1rem; background: #eee; color: #555; margin-left: 5px;">Resolved</span>
                <?php endif; ?>

                <h1 style="color: var(--deep-blue); margin: 15px 0;"><?php echo htmlspecialchars($item['title']); ?></h1>
                <p style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;"><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>
                
                <div style="background: var(--pale); padding: 15px; border-radius: 8px;">
                    <p style="margin: 0 0 5px 0;"><strong>📍 Location:</strong> <?php echo htmlspecialchars($item['location']); ?></p>
                    
                    <p style="margin: 0 0 5px 0;">
                        <strong>👤 Reported By:</strong> <?php echo htmlspecialchars($item['reporter_name']); ?>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] != $item['reporter_id']): ?>
                            <a href="mailto:reporter@salonelostandfound.com?subject=Regarding your lost item: <?php echo urlencode($item['title']); ?>" 
                               style="margin-left: 10px; font-size: 0.8rem; background: var(--blue); color: white; padding: 3px 8px; border-radius: 5px; text-decoration: none;">
                               ✉️ Message
                            </a>
                        <?php endif; ?>
                    </p>

                    <p style="margin: 0 0 5px 0;"><strong>📦 Category:</strong> <?php echo htmlspecialchars($item['category'] ?? 'Other'); ?></p>
                    <p style="margin: 0;"><strong>📅 Date:</strong> <?php echo date("F j, Y", strtotime($item['created_at'])); ?></p>
                </div>

                <div class="print-contact">
                    <p>If you have information, please visit:</p>
                    <strong>www.salonelostandfound.com</strong>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;" class="no-print">
                    <button onclick="window.print()" class="button button-light" style="flex: 1;">🖨️ Print Poster</button>

                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $item['reporter_id'] && $item['status'] === 'Open'): ?>
                        <form method="post" style="flex: 1; margin: 0;">
                            <button type="submit" name="resolve_item" class="button" style="background: var(--green); border-color: var(--green); width: 100%;">✅ Mark Resolved</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div style="margin-top: 40px; background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1;" class="no-print">
            <h2 style="color: var(--deep-blue); border-bottom: 2px solid var(--pale); padding-bottom: 10px; margin-bottom: 20px;">Community Discussion</h2>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="post" style="margin-bottom: 30px;">
                    <label style="font-weight: bold; margin-bottom: 5px; display: block;">Have information about this item?</label>
                    <textarea name="comment_text" rows="3" required style="width: 100%; padding: 12px; border-radius: 7px; border: 1px solid #c6d2e0; font-family: inherit;" placeholder="Leave a comment..."></textarea>
                    <button type="submit" name="submit_comment" class="button" style="margin-top: 10px;">Post Comment</button>
                </form>
            <?php else: ?>
                <p style="margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px;">Please <a href="/salone-lost-found/login.php" style="font-weight: bold;">log in</a> to join the discussion.</p>
            <?php endif; ?>

            <?php
            $c_sql = "SELECT comments.*, users.name as commenter_name, users.profile_pic 
                      FROM comments 
                      JOIN users ON comments.user_id = users.id 
                      WHERE comments.item_id = ? 
                      ORDER BY comments.created_at DESC";
            $c_stmt = mysqli_prepare($conn, $c_sql);
            mysqli_stmt_bind_param($c_stmt, "i", $item_id);
            mysqli_stmt_execute($c_stmt);
            $c_result = mysqli_stmt_get_result($c_stmt);

            if (mysqli_num_rows($c_result) > 0) {
                while($comment = mysqli_fetch_assoc($c_result)) {
                    ?>
                    <div style="display: flex; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                        <img src="/salone-lost-found/uploads/<?php echo htmlspecialchars($comment['profile_pic']); ?>" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;" alt="User">
                        <div>
                            <strong style="color: var(--blue);"><?php echo htmlspecialchars($comment['commenter_name']); ?></strong>
                            <span style="font-size: 0.8rem; color: #888; margin-left: 10px;"><?php echo date("M j, Y g:i a", strtotime($comment['created_at'])); ?></span>
                            <p style="margin: 5px 0 0 0;"><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p class='muted'>No comments yet. Start the conversation!</p>";
            }
            ?>
        </div>
    </main>

    <style>
        @media (max-width: 800px) {
            main > div { grid-template-columns: 1fr !important; }
        }
    </style>

<?php include 'includes/footer.php'; ?>