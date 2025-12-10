<?php
// login.php
require 'auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - GreeD Store</title>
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
            <h2>Login</h2>
            <?php if ($error): ?>
                <p class="error-msg"><?php echo $error; ?></p><?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-buy" style="width:100%; margin-top:20px;">Login</button>
            </form>
            <p style="margin-top:20px; text-align:center; color:#aaa;">New to GreeD? <a href="signup.php"
                    class="text-red">Sign Up</a></p>
        </div>
    </main>
</body>

</html>