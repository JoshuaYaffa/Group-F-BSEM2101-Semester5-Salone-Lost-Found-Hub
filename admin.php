<?php
require_once "db.php";
include 'includes/header.php';

// STRICT SECURITY: Only Admins can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== 'admin') {
    header("Location: /salone-lost-found/dashboard.php");
    exit;
}

// Handle Resource Creation
if (isset($_POST['add_resource'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO resources (title, content) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "ss", $title, $content);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php?resource_added=1");
    exit;
}

// Handle Event Creation
if (isset($_POST['add_event'])) {
    $title = trim($_POST['title']);
    $date = $_POST['event_date'];
    $location = trim($_POST['location']);
    $description = trim($_POST['description']);
    
    $stmt = mysqli_prepare($conn, "INSERT INTO events (title, event_date, location, description) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $title, $date, $location, $description);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php?event_added=1");
    exit;
}

// Handle Comment Deletion
if (isset($_POST['delete_comment'])) {
    $comment_id = (int)$_POST['comment_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM comments WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $comment_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit;
}

// Handle Event Status Toggle
if (isset($_POST['toggle_event_status'])) {
    $event_id = (int)$_POST['event_id'];
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'Upcoming') ? 'Past' : 'Upcoming';
    
    $stmt = mysqli_prepare($conn, "UPDATE events SET event_status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $event_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit;
}

// Handle Item Status Update
if (isset($_POST['toggle_status'])) {
    $item_id = (int)$_POST['item_id'];
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'Open') ? 'Resolved' : 'Open';
    
    $stmt = mysqli_prepare($conn, "UPDATE items SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $new_status, $item_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit;
}

// Handle Item Deletion
if (isset($_POST['delete_item'])) {
    $item_id = (int)$_POST['item_id'];
    $stmt = mysqli_prepare($conn, "DELETE FROM items WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit;
}

// Handle Promoting a User to Admin (RBAC)
if (isset($_POST['promote_user'])) {
    $promote_id = (int)$_POST['promote_id'];
    $stmt = mysqli_prepare($conn, "UPDATE users SET role = 'admin' WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $promote_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit;
}

// Handle User Deletion
if (isset($_POST['delete_user'])) {
    $delete_id = (int)$_POST['delete_id'];
    if ($delete_id !== $_SESSION['user_id']) { // Prevent admin from deleting themselves
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $delete_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: admin.php");
    exit;
}

// Fetch Analytics Data
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users"))['count'];
$item_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items"))['count'];
$resolved_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM items WHERE status = 'Resolved'"))['count'];

// Fetch Data for Tables
$items_result = mysqli_query($conn, "SELECT items.*, users.name as reporter_name FROM items JOIN users ON items.user_id = users.id ORDER BY items.created_at DESC");
$users_result = mysqli_query($conn, "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
$events_result = mysqli_query($conn, "SELECT events.*, (SELECT COUNT(*) FROM event_attendees WHERE event_id = events.id) as attendees FROM events ORDER BY event_date DESC");
$comments_result = mysqli_query($conn, "SELECT comments.*, users.name as commenter, items.title as item_title FROM comments JOIN users ON comments.user_id = users.id JOIN items ON comments.item_id = items.id ORDER BY comments.created_at DESC");
?>

    <main class="dashboard-main">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="color: var(--deep-blue); margin: 0;">Admin Panel</h1>
                <p class="muted">Manage users, items, events, and resources.</p>
            </div>
            <a href="/salone-lost-found/dashboard.php" class="button button-light">Back to Dashboard</a>
        </div>

        <!-- Analytics Cards -->
        <div class="dashboard-cards" style="margin-bottom: 40px;">
            <div class="dashboard-card" style="border-left: 5px solid var(--blue);">
                <h3 style="margin: 0; color: var(--muted);">Total Users</h3>
                <p style="font-size: 2.5rem; margin: 10px 0 0 0; font-weight: bold; color: var(--deep-blue);"><?php echo $user_count; ?></p>
            </div>
            <div class="dashboard-card" style="border-left: 5px solid var(--gold);">
                <h3 style="margin: 0; color: var(--muted);">Total Items Reported</h3>
                <p style="font-size: 2.5rem; margin: 10px 0 0 0; font-weight: bold; color: var(--deep-blue);"><?php echo $item_count; ?></p>
            </div>
            <div class="dashboard-card" style="border-left: 5px solid var(--green);">
                <h3 style="margin: 0; color: var(--muted);">Items Recovered</h3>
                <p style="font-size: 2.5rem; margin: 10px 0 0 0; font-weight: bold; color: var(--green);"><?php echo $resolved_count; ?></p>
            </div>
        </div>

        <!-- Create Event & Resource Forms (Side by Side) -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
            
            <!-- Create Event Form -->
            <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1;">
                <h2 style="color: var(--deep-blue); margin-top: 0;">Create New Event</h2>
                <?php if(isset($_GET['event_added'])): ?><p class="success" style="font-size: 0.9rem;">Event published!</p><?php endif; ?>
                <form method="post" style="display: grid; gap: 10px;">
                    <input type="text" name="title" required placeholder="Event Title" style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <input type="date" name="event_date" required style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <input type="text" name="location" required placeholder="Location" style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <textarea name="description" required placeholder="Description" style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;" rows="2"></textarea>
                    <button type="submit" name="add_event" class="button" style="justify-self: start;">Publish Event</button>
                </form>
            </div>

            <!-- Create Resource Form -->
            <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1;">
                <h2 style="color: var(--deep-blue); margin-top: 0;">Create Resource / Guide</h2>
                <?php if(isset($_GET['resource_added'])): ?><p class="success" style="font-size: 0.9rem;">Resource published!</p><?php endif; ?>
                <form method="post" style="display: grid; gap: 10px;">
                    <input type="text" name="title" required placeholder="Guide Title (e.g., Safe Exchange Zones)" style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                    <textarea name="content" required placeholder="Write the guide content here..." style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;" rows="5"></textarea>
                    <button type="submit" name="add_resource" class="button" style="justify-self: start;">Publish Resource</button>
                </form>
            </div>
        </div>

        <!-- Manage Comments Table -->
        <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1; margin-bottom: 40px; overflow-x: auto;">
            <h2 style="color: var(--deep-blue); margin-top: 0;">Manage Comments (Moderation)</h2>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; min-width: 800px;">
                <thead>
                    <tr style="background: var(--pale); border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px;">User</th>
                        <th style="padding: 12px;">Comment</th>
                        <th style="padding: 12px;">On Item</th>
                        <th style="padding: 12px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($comment = mysqli_fetch_assoc($comments_result)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($comment['commenter']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars(substr($comment['comment_text'], 0, 50)) . '...'; ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($comment['item_title']); ?></td>
                            <td style="padding: 12px;">
                                <form method="post" style="margin: 0;" onsubmit="return confirm('Delete this comment?');">
                                    <input type="hidden" name="comment_id" value="<?php echo $comment['id']; ?>">
                                    <button type="submit" name="delete_comment" class="button" style="padding: 6px 12px; font-size: 0.8rem; background: #d32f2f; border-color: #d32f2f;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Manage Events Table -->
        <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1; margin-bottom: 40px; overflow-x: auto;">
            <h2 style="color: var(--deep-blue); margin-top: 0;">Manage Events</h2>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; min-width: 800px;">
                <thead>
                    <tr style="background: var(--pale); border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px;">Date</th>
                        <th style="padding: 12px;">Event Title</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">RSVPs</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($event = mysqli_fetch_assoc($events_result)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px;"><?php echo date("M j, Y", strtotime($event['event_date'])); ?></td>
                            <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($event['title']); ?></td>
                            <td style="padding: 12px;">
                                <span style="color: <?php echo $event['event_status'] === 'Upcoming' ? 'var(--blue)' : '#888'; ?>; font-weight: bold;">
                                    <?php echo $event['event_status']; ?>
                                </span>
                            </td>
                            <td style="padding: 12px;">👥 <?php echo $event['attendees']; ?></td>
                            <td style="padding: 12px; display: flex; gap: 10px;">
                                <form method="post" style="margin: 0;">
                                    <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                    <input type="hidden" name="current_status" value="<?php echo $event['event_status']; ?>">
                                    <button type="submit" name="toggle_event_status" class="button button-light" style="padding: 6px 12px; font-size: 0.8rem;">
                                        Mark as <?php echo $event['event_status'] === 'Upcoming' ? 'Past' : 'Upcoming'; ?>
                                    </button>
                                </form>
                                <form method="post" style="margin: 0;" onsubmit="return confirm('Delete this event?');">
                                    <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                    <button type="submit" name="delete_event" class="button" style="padding: 6px 12px; font-size: 0.8rem; background: #d32f2f; border-color: #d32f2f;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Manage Items Table -->
        <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1; margin-bottom: 40px; overflow-x: auto;">
            <h2 style="color: var(--deep-blue); margin-top: 0;">Manage Items</h2>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; min-width: 800px;">
                <thead>
                    <tr style="background: var(--pale); border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px;">Title</th>
                        <th style="padding: 12px;">Reporter</th>
                        <th style="padding: 12px;">Status</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($item = mysqli_fetch_assoc($items_result)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($item['title']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($item['reporter_name']); ?></td>
                            <td style="padding: 12px;">
                                <span style="color: <?php echo $item['status'] === 'Open' ? 'var(--blue)' : 'var(--green)'; ?>; font-weight: bold;"><?php echo $item['status']; ?></span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 10px;">
                                <form method="post" style="margin: 0;">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="current_status" value="<?php echo $item['status']; ?>">
                                    <button type="submit" name="toggle_status" class="button button-light" style="padding: 6px 12px; font-size: 0.8rem;">Toggle Status</button>
                                </form>
                                <form method="post" style="margin: 0;" onsubmit="return confirm('Delete this item?');">
                                    <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                    <button type="submit" name="delete_item" class="button" style="padding: 6px 12px; font-size: 0.8rem; background: #d32f2f; border-color: #d32f2f;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Manage Users Table -->
        <div style="background: white; padding: 20px; border-radius: 14px; border: 1px solid #e0e8f1; overflow-x: auto;">
            <h2 style="color: var(--deep-blue); margin-top: 0;">Manage Users</h2>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; min-width: 800px;">
                <thead>
                    <tr style="background: var(--pale); border-bottom: 2px solid #ddd;">
                        <th style="padding: 12px;">Name</th>
                        <th style="padding: 12px;">Email</th>
                        <th style="padding: 12px;">Role</th>
                        <th style="padding: 12px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($users_result)): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 12px; font-weight: bold;"><?php echo htmlspecialchars($user['name']); ?></td>
                            <td style="padding: 12px;"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="padding: 12px;">
                                <span style="color: <?php echo $user['role'] === 'admin' ? 'var(--gold)' : 'var(--muted)'; ?>; font-weight: bold; text-transform: capitalize;"><?php echo $user['role']; ?></span>
                            </td>
                            <td style="padding: 12px; display: flex; gap: 10px;">
                                <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                                    
                                    <?php if ($user['role'] === 'member'): ?>
                                        <form method="post" style="margin: 0;" onsubmit="return confirm('Promote this user to Admin?');">
                                            <input type="hidden" name="promote_id" value="<?php echo $user['id']; ?>">
                                            <button type="submit" name="promote_user" class="button button-light" style="padding: 6px 12px; font-size: 0.8rem; border-color: var(--gold); color: var(--gold);">Make Admin</button>
                                        </form>
                                    <?php endif; ?>

                                    <form method="post" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                        <input type="hidden" name="delete_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" name="delete_user" class="button" style="padding: 6px 12px; font-size: 0.8rem; background: #d32f2f; border-color: #d32f2f;">Delete</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #888; font-size: 0.8rem;">(Current User)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </main>

<?php include 'includes/footer.php'; ?>