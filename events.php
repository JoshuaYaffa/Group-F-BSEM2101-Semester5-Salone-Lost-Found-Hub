<?php
require_once "db.php";
include 'includes/header.php';

// Handle RSVP
$rsvp_message = "";
if (isset($_POST['rsvp_event']) && isset($_SESSION['user_id'])) {
    $event_id = (int)$_POST['event_id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if already RSVP'd
    $check = mysqli_prepare($conn, "SELECT id FROM event_attendees WHERE event_id = ? AND user_id = ?");
    mysqli_stmt_bind_param($check, "ii", $event_id, $user_id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    
    if (mysqli_stmt_num_rows($check) == 0) {
        $stmt = mysqli_prepare($conn, "INSERT INTO event_attendees (event_id, user_id) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ii", $event_id, $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        $rsvp_message = "You have successfully RSVP'd!";
    } else {
        $rsvp_message = "You are already registered for this event.";
    }
    mysqli_stmt_close($check);
}

// Fetch Upcoming Events
$upcoming_query = "SELECT events.*, (SELECT COUNT(*) FROM event_attendees WHERE event_id = events.id) as attendees 
                   FROM events 
                   WHERE event_status = 'Upcoming' 
                   ORDER BY event_date ASC";
$upcoming_result = mysqli_query($conn, $upcoming_query);

// Fetch Past Events
$past_query = "SELECT events.*, (SELECT COUNT(*) FROM event_attendees WHERE event_id = events.id) as attendees 
               FROM events 
               WHERE event_status = 'Past' 
               ORDER BY event_date DESC";
$past_result = mysqli_query($conn, $past_query);
?>

    <main style="padding: 40px 8%; min-height: 70vh;">
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--deep-blue); font-size: 2.5rem; margin-bottom: 10px;">Community Events</h1>
            <p class="muted" style="font-size: 1.1rem;">Join us in helping reconnect Sierra Leone, one item at a time.</p>
        </div>

        <?php if ($rsvp_message != ""): ?>
            <p class="success" style="max-width: 600px; margin: 0 auto 30px auto; text-align: center;"><?php echo htmlspecialchars($rsvp_message); ?></p>
        <?php endif; ?>

        <!-- UPCOMING EVENTS -->
        <h2 style="color: var(--blue); border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 25px;">Upcoming Events</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 50px;">
            <?php if (mysqli_num_rows($upcoming_result) > 0): ?>
                <?php while($event = mysqli_fetch_assoc($upcoming_result)): ?>
                    <div class="dashboard-card" style="border-top: 5px solid var(--blue); display: flex; flex-direction: column;">
                        <h3 style="color: var(--blue); margin-top: 0;"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p style="font-weight: bold; color: var(--deep-blue);">📅 <?php echo date("F j, Y", strtotime($event['event_date'])); ?></p>
                        <p style="color: var(--muted); margin-bottom: 20px; flex: 1;"><?php echo htmlspecialchars($event['description']); ?></p>
                        
                        <div style="background: var(--pale); padding: 10px; border-radius: 8px; font-size: 0.9rem; margin-bottom: 15px;">
                            📍 <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?><br>
                            👥 <strong>Attending:</strong> <?php echo $event['attendees']; ?> people
                        </div>

                        <?php if(isset($_SESSION['user_id'])): ?>
                            <form method="post">
                                <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                                <button type="submit" name="rsvp_event" class="button full-width">RSVP Now</button>
                            </form>
                        <?php else: ?>
                            <a href="login.php" class="button full-width button-light">Log in to RSVP</a>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1;">
                    <p style="color: var(--muted); font-size: 1.1rem;">No upcoming events scheduled yet.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- PAST EVENTS -->
        <h2 style="color: #888; border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 25px;">Past Events</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <?php if (mysqli_num_rows($past_result) > 0): ?>
                <?php while($event = mysqli_fetch_assoc($past_result)): ?>
                    <div class="dashboard-card" style="border-top: 5px solid #ccc; opacity: 0.8;">
                        <h3 style="color: #555; margin-top: 0;"><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p style="font-weight: bold; color: #777;">📅 <?php echo date("F j, Y", strtotime($event['event_date'])); ?></p>
                        <p style="color: var(--muted); margin-bottom: 20px;"><?php echo htmlspecialchars($event['description']); ?></p>
                        
                        <div style="background: #f8f9fa; padding: 10px; border-radius: 8px; font-size: 0.9rem;">
                            📍 <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?><br>
                            👥 <strong>Attended:</strong> <?php echo $event['attendees']; ?> people
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; background: white; padding: 30px; border-radius: 14px; border: 1px solid #e0e8f1;">
                    <p style="color: var(--muted); font-size: 1.1rem;">No past events yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>