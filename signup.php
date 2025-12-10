<?php
// signup.php
require 'auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            $error = "Username or Email already taken.";
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            if ($stmt->execute([$username, $email, $hashed_password])) {
                $success = "Account created! You can now <a href='login.php' class='text-red'>Login</a>.";
            } else {
                $error = "Something went wrong.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sign Up - GreeD Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <header class="main-header">
        <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;">GreeD <span
                    class="red-dot">.</span></a></div>
    </header>

    <main class="container">
        <div class="auth-form-container">
            <h2>Sign Up</h2>
            <?php if ($error): ?>
                <p class="error-msg"><?php echo $error; ?></p><?php endif; ?>
            <?php if ($success): ?>
                <p class="success-msg" style="color:#00ff00; text-align:center; margin-bottom:20px;"><?php echo $success; ?>
                </p><?php endif; ?>

            <?php if (empty($success)): ?>
                <form method="POST" action="signup.php">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" required>
                    </div>
                    <button type="submit" class="btn-buy" style="width:100%; margin-top:20px;">Create Account</button>
                </form>
                <p style="margin-top:20px; text-align:center; color:#aaa;">Already have an account? <a href="login.php"
                        class="text-red">Login</a></p>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>