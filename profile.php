<?php
// profile.php
require 'auth.php';
requireLogin();

// Simple logout logic if requested
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$user = [
    'username' => $_SESSION['username'],
    // In a real app we'd fetch more user/email info here
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Profile - GreeD Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <header class="main-header">
        <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;">GreeD <span
                    class="red-dot">.</span></a></div>
        <nav>
            <a href="index.php">Store</a>
            <a href="library.php">Library</a>
            <a href="profile.php" class="active">Profile</a>
        </nav>
    </header>

    <main class="container">
        <div class="auth-form-container">
            <h1>User Profile</h1>
            <div class="profile-card" style="margin-top:20px; text-align:center;">
                <div class="avatar"
                    style="width:100px; height:100px; background:#222; border-radius:50%; margin:0 auto 20px; display:flex; align-items:center; justify-content:center; font-size:2rem; color:#555;">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p style="color:#888;">Member</p>

                <a href="profile.php?logout=true" class="btn-buy"
                    style="display:inline-block; margin-top:30px; background:#333; text-decoration:none;">Logout</a>
            </div>
        </div>
    </main>
</body>

</html>