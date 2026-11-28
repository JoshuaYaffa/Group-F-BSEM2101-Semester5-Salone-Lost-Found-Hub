<?php
require_once "db.php";
include 'includes/header.php';

// Protect the page
if (!isset($_SESSION["user_id"])) {
    header("Location: /salone-lost-found/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";
$message_type = "";

// Handle Profile Update (Text Details)
if (isset($_POST["update_profile"])) {
    $new_name = trim($_POST["name"]);
    $new_email = trim($_POST["email"]);

    if (empty($new_name) || empty($new_email)) {
        $message = "Name and Email cannot be empty.";
        $message_type = "error";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";
    } else {
        // Check if email is taken by another user
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? AND id != ?");
        mysqli_stmt_bind_param($check, "si", $new_email, $user_id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "That email is already in use by another account.";
            $message_type = "error";
        } else {
            // Update database
            $update = mysqli_prepare($conn, "UPDATE users SET name = ?, email = ? WHERE id = ?");
            mysqli_stmt_bind_param($update, "ssi", $new_name, $new_email, $user_id);
            if (mysqli_stmt_execute($update)) {
                $_SESSION["user_name"] = $new_name; // Update session
                $message = "Profile details updated successfully!";
                $message_type = "success";
            } else {
                $message = "Failed to update profile.";
                $message_type = "error";
            }
            mysqli_stmt_close($update);
        }
        mysqli_stmt_close($check);
    }
}

// Handle Profile Picture Upload
if (isset($_POST["upload_pic"])) {
    if (isset($_FILES["profile_image"]) && $_FILES["profile_image"]["error"] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["profile_image"]["name"];
        $filesize = $_FILES["profile_image"]["size"];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if (!array_key_exists($ext, $allowed)) {
            $message = "Error: Please select a valid file format (JPG, JPEG, PNG, GIF).";
            $message_type = "error";
        } elseif ($filesize > 5 * 1024 * 1024) {
            $message = "Error: File size is larger than the 5MB limit.";
            $message_type = "error";
        } else {
            $new_filename = "profile_" . $user_id . "_" . time() . "." . $ext;
            $upload_dir = "uploads/" . $new_filename;

            if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $upload_dir)) {
                $update = mysqli_prepare($conn, "UPDATE users SET profile_pic = ? WHERE id = ?");
                mysqli_stmt_bind_param($update, "si", $new_filename, $user_id);
                if (mysqli_stmt_execute($update)) {
                    $_SESSION["profile_pic"] = $new_filename;
                    $message = "Profile picture updated successfully!";
                    $message_type = "success";
                }
                mysqli_stmt_close($update);
            } else {
                $message = "Error: There was a problem uploading your file.";
                $message_type = "error";
            }
        }
    }
}

// Fetch current user data
$stmt = mysqli_prepare($conn, "SELECT name, email, role, profile_pic FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
?>

    <main class="dashboard-main">
        <div class="form-card" style="text-align: left; max-width: 700px;">
            <h1 style="text-align: center; margin-bottom: 20px;">My Profile</h1>

            <?php if ($message != ""): ?>
                <p class="<?php echo $message_type === 'success' ? 'success' : 'message'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </p>
            <?php endif; ?>

            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 30px; background: var(--pale); padding: 20px; border-radius: 12px;">
                <img src="/salone-lost-found/uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
                     alt="Profile Picture" 
                     style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 3px solid var(--blue);">
                
                <div>
                    <h2 style="margin: 0 0 5px 0;"><?php echo htmlspecialchars($user['name']); ?></h2>
                    <p class="muted" style="margin: 0;">Role: <strong><?php echo htmlspecialchars(ucfirst($user['role'])); ?></strong></p>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                <!-- Update Details Form -->
                <div>
                    <h3 style="color: var(--deep-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">Update Details</h3>
                    <form method="post" action="profile.php">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

                        <label for="email">Email Address</label>
                        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                        <button class="button" type="submit" name="update_profile" style="margin-top: 15px; width: 100%;">Save Changes</button>
                    </form>
                </div>

                <!-- Upload Picture Form -->
                <div>
                    <h3 style="color: var(--deep-blue); border-bottom: 2px solid #eee; padding-bottom: 10px;">Profile Picture</h3>
                    <form method="post" action="profile.php" enctype="multipart/form-data">
                        <label for="profile_image">Upload New Image (Max 5MB)</label>
                        <input type="file" name="profile_image" id="profile_image" accept="image/*" required style="border: none; padding-left: 0;">
                        <button class="button button-light" type="submit" name="upload_pic" style="margin-top: 15px; width: 100%;">Upload Picture</button>
                    </form>
                </div>
            </div>
            
            <div style="margin-top: 40px; text-align: center; border-top: 1px solid #eee; padding-top: 20px;">
                <a href="/salone-lost-found/dashboard.php" class="button button-light">Back to Dashboard</a>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>