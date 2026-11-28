<?php
require_once "db.php";
include 'includes/header.php';

$message = "";
$email = "";

// If user is already logged in, redirect to dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: /salone-lost-found/dashboard.php");
    exit;
}

if (isset($_POST["login"])) {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } else {
        $sql = "SELECT id, name, password, role, profile_pic FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) === 1) {
                mysqli_stmt_bind_result($stmt, $userId, $userName, $savedPasswordHash, $userRole, $userPic);
                mysqli_stmt_fetch($stmt);

                if (password_verify($password, $savedPasswordHash)) {
                    // Secure the session
                    session_regenerate_id(true);

                    // Set session variables
                    $_SESSION["user_id"] = $userId;
                    $_SESSION["user_name"] = $userName;
                    $_SESSION["user_role"] = $userRole;
                    $_SESSION["profile_pic"] = $userPic;

                    mysqli_stmt_close($stmt);
                    header("Location: /salone-lost-found/dashboard.php");
                    exit;
                } else {
                    // Security best practice: Don't reveal if the email is correct
                    $message = "Invalid email or password. Please try again.";
                }
            } else {
                // Security best practice: Don't reveal if the email exists
                $message = "Invalid email or password. Please try again.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

    <main class="form-page">
        <div class="form-card">
            <img class="form-logo" src="/salone-lost-found/images/Salone lost and found pic.jpeg" alt="Project logo">
            <h1>Welcome back</h1>
            <p class="muted">Log in to open your dashboard.</p>

            <?php if (isset($_GET["registered"])): ?>
                <p class="success">Your account was created successfully. Please log in.</p>
            <?php endif; ?>
            
            <?php if (isset($_GET["logged_out"])): ?>
                <p class="success">You have been logged out safely.</p>
            <?php endif; ?>

            <?php if ($message != ""): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="login.php">
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <button class="button full-width" type="submit" name="login">Log in</button>
            </form>

            <p class="form-bottom">Don't have an account? <a href="register.php">Register here</a>.</p>
            <a href="index.php">Back to home</a>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>