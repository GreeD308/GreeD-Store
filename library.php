<?php
// library.php
require 'auth.php';
requireLogin();

$user_id = getCurrentUserId();
$stmt = $pdo->prepare("
    SELECT g.*, ul.purchase_date 
    FROM games g 
    JOIN user_library ul ON g.id = ul.game_id 
    WHERE ul.user_id = ? 
    ORDER BY ul.purchase_date DESC
");
$stmt->execute([$user_id]);
$games = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Library - GreeD Store</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">
</head>

<body>
    <header class="main-header">
        <div class="logo"><a href="index.php" style="text-decoration:none; color:inherit;">GreeD <span
                    class="red-dot">.</span></a></div>
        <nav>
            <a href="index.php">Store</a>
            <a href="library.php" class="active">Library</a>
            <a href="profile.php">Profile</a>
            <a href="cart.php" class="cart-icon">Cart</a>
        </nav>
    </header>

    <main class="container">
        <h1>My Library</h1>

        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="success-msg" style="color:#00ff00; margin-bottom:20px;">
                <?php echo $_SESSION['success_msg'];
                unset($_SESSION['success_msg']); ?>
            </div>
        <?php endif; ?>

        <div class="games-grid">
            <?php if (count($games) > 0): ?>
                <?php foreach ($games as $game): ?>
                    <div class="game-card">
                        <div class="card-image">
                            <img src="<?php echo htmlspecialchars($game['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($game['title']); ?>">
                        </div>
                        <div class="card-content">
                            <h3><?php echo htmlspecialchars($game['title']); ?></h3>
                            <p class="description">Purchased on <?php echo date('M d, Y', strtotime($game['purchase_date'])); ?>
                            </p>
                            <button class="btn-buy" style="background:#333; cursor:default;">Owned</button>
                            <button class="btn-buy" style="margin-left:10px;">Download</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You haven't bought any games yet.</p>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>