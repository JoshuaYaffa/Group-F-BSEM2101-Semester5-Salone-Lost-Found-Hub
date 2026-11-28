<?php
require_once "db.php";
include 'includes/header.php';

$message = "";
$name = "";
$email = "";

if (isset($_SESSION['user_id'])) {
    header("Location: /salone-lost-found/dashboard.php");
    exit;
}

if (isset($_POST["register"])) {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if ($name == "" || $email == "" || $password == "") {
        $message = "Please fill in every field.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match. Please try again.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $message = "Your password must be at least 8 characters.";
    } else {
        $check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check, "s", $email);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) > 0) {
            $message = "This email is already registered. Please log in.";
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $default_pic = 'default.png';

            $insert = mysqli_prepare($conn, "INSERT INTO users (name, email, password, profile_pic) VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($insert, "ssss", $name, $email, $hashedPassword, $default_pic);

            if (mysqli_stmt_execute($insert)) {
                // Simulate sending an email (Uncomment mail() in production)
                $to = $email;
                $subject = "Welcome to Salone Lost & Found Hub!";
                $email_message = "Hello $name,\n\nWelcome to the community! You can now report lost items and help others find theirs.\n\nThank you for joining.";
                $headers = "From: no-reply@salonelostandfound.com";
                
                // mail($to, $subject, $email_message, $headers); 

                header("Location: /salone-lost-found/login.php?registered=1");
                exit;
            } else {
                $message = "Registration failed. Please try again later.";
            }
        }
    }
}
?>

    <main class="form-page">
        <div class="form-card">
            <img class="form-logo" src="/salone-lost-found/images/Salone lost and found pic.jpeg" alt="Project logo">
            <h1>Create an account</h1>
            <p class="muted">Join the Salone Lost & Found Hub community.</p>

            <?php if ($message != ""): ?>
                <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>

            <form method="post" action="register.php">
                <label for="name">Your Full Name</label>
                <input id="name" type="text" name="name" maxlength="100" value="<?php echo htmlspecialchars($name); ?>" required>

                <label for="email">Email address</label>
                <input id="email" type="email" name="email" maxlength="150" value="<?php echo htmlspecialchars($email); ?>" required>

                <label for="password">Password (at least 8 characters)</label>
                <input id="password" type="password" name="password" minlength="8" required>

                <label for="confirm_password">Confirm Password</label>
                <input id="confirm_password" type="password" name="confirm_password" minlength="8" required>

                <button class="button full-width" type="submit" name="register">Register</button>
            </form>

            <p class="form-bottom">Already registered? <a href="login.php">Log in here</a>.</p>
            <a href="index.php">Back to home</a>
        </div>
    </main>

<?php include 'includes/footer.php'; ?>