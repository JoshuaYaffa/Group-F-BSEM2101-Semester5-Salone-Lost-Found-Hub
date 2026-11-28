<?php
require_once "db.php";
include 'includes/header.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: /salone-lost-found/login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

if (isset($_POST["submit_item"])) {
    $type = $_POST["type"] ?? "";
    $category = $_POST["category"] ?? "Other";
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $image_name = "default_item.png"; 

    if (isset($_FILES["item_image"]) && $_FILES["item_image"]["error"] == 0) {
        $allowed = array("jpg" => "image/jpg", "jpeg" => "image/jpeg", "gif" => "image/gif", "png" => "image/png");
        $filename = $_FILES["item_image"]["name"];
        $filetype = $_FILES["item_image"]["type"];
        $filesize = $_FILES["item_image"]["size"];
        $ext = pathinfo($filename, PATHINFO_EXTENSION);

        if (!array_key_exists($ext, $allowed)) {
            $message = "Error: Please select a valid file format (JPG, JPEG, PNG, GIF).";
        } elseif (!in_array($filetype, $allowed)) {
            $message = "Error: The file is not a valid image.";
        } elseif ($filesize > 5 * 1024 * 1024) {
            $message = "Error: File size is larger than the 5MB limit.";
        } else {
            $new_filename = "item_" . $user_id . "_" . time() . "." . $ext;
            $upload_dir = "uploads/" . $new_filename;
            if (move_uploaded_file($_FILES["item_image"]["tmp_name"], $upload_dir)) {
                $image_name = $new_filename;
            } else {
                $message = "Failed to upload image. Check folder permissions.";
            }
        }
    }

    if (empty($message)) {
        if ($type == "" || $title == "" || $description == "") {
            $message = "Please fill in all required fields.";
        } else {
            $stmt = mysqli_prepare($conn, "INSERT INTO items (user_id, type, category, title, description, location, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "issssss", $user_id, $type, $category, $title, $description, $location, $image_name);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: /salone-lost-found/browse_items.php?success=1");
                exit;
            } else {
                $message = "Database Error: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

    <main class="form-page">
        <div class="form-card" style="max-width: 600px;">
            <h1>Report an Item</h1>
            <p class="muted">Help the community by reporting what you lost or found.</p>

            <!-- SweetAlert Safety Tip -->
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Safety Tip',
                        text: 'Never share sensitive information like bank PINs or full ID numbers in your report. Keep it safe!',
                        icon: 'info',
                        confirmButtonText: 'Got it',
                        confirmButtonColor: '#0753a5'
                    });
                });
            </script>

            <?php if ($message != ""): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="report_item.php" enctype="multipart/form-data">
                
                <label for="type">I am reporting a: *</label>
                <select name="type" id="type" required style="width: 100%; padding: 12px; border-radius: 7px; border: 1px solid #c6d2e0; font-family: inherit;">
                    <option value="Lost">Lost Item</option>
                    <option value="Found">Found Item</option>
                </select>

                <label for="category">Category *</label>
                <select name="category" id="category" required style="width: 100%; padding: 12px; border-radius: 7px; border: 1px solid #c6d2e0; font-family: inherit;">
                    <option value="Electronics">Electronics (Phones, Laptops)</option>
                    <option value="Documents">Documents & IDs</option>
                    <option value="Bags">Bags & Luggage</option>
                    <option value="Keys">Keys & Wallets</option>
                    <option value="Clothing">Clothing & Shoes</option>
                    <option value="Other">Other</option>
                </select>

                <label for="title">Item Name / Title *</label>
                <input type="text" name="title" id="title" placeholder="e.g., Blue Samsung Phone, Student ID Card" required>

                <label for="location">Location (Where was it lost/found?)</label>
                <input type="text" name="location" id="location" placeholder="e.g., Lumley Beach, Juba Bridge">

                <label for="description">Detailed Description *</label>
                <textarea name="description" id="description" rows="4" placeholder="Provide details like color, brand, or identifying marks..." required></textarea>

                <label for="item_image">Upload a Photo (Max 5MB)</label>
                <input type="file" name="item_image" id="item_image" accept="image/*" style="border: none; padding-left: 0;">

                <button class="button full-width" type="submit" name="submit_item" style="margin-top: 25px;">Submit Report</button>
            </form>

            <div style="margin-top: 20px; text-align: center;">
                <a href="/salone-lost-found/dashboard.php">Cancel and go back</a>
            </div>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>