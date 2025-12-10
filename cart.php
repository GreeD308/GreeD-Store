<?php
// cart.php
require 'auth.php';

// Handle Add to Cart (POST request)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $price = $_POST['price'];

        // Initialize cart if needed
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Check if already in cart
        $found = false;
        foreach ($_SESSION['cart'] as $item) {
            if ($item['id'] == $id) {
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $id,
                'title' => $title,
                'price' => $price
            ];
        }

        // Redirect back to whence they came
        header("Location: cart.php");
        exit;
    }

    if ($_POST['action'] === 'remove') {
        $index = $_POST['index'];
        if (isset($_SESSION['cart'][$index])) {
            array_splice($_SESSION['cart'], $index, 1);
        }
        header("Location: cart.php");
        exit;
    }

    if ($_POST['action'] === 'checkout') {
        requireLogin(); // Must be logged in to buy

        if (!empty($_SESSION['cart'])) {
            $user_id = getCurrentUserId();
            $stmt = $pdo->prepare("INSERT INTO user_library (user_id, game_id) VALUES (?, ?)");

            foreach ($_SESSION['cart'] as $item) {
                // Ignore duplicates if for some reason they exist in DB (simple check)
                try {
                    $stmt->execute([$user_id, $item['id']]);
                } catch (Exception $e) {
                    // Ignore errors (like duplicates) for now
                }
            }

            // Clear cart
            $_SESSION['cart'] = [];
            $_SESSION['success_msg'] = "Purchase successful! Games added to your library.";
            header("Location: library.php");
            exit;
        }
    }
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Your Cart - GreeD Store</title>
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
            <?php if (isLoggedIn()): ?>
                <a href="profile.php">Profile</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <h1>Your Cart</h1>

        <?php if (count($cart) > 0): ?>
            <div class="cart-list">
                <?php foreach ($cart as $index => $item): ?>
                    <div class="cart-item">
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <span class="price">$<?php echo htmlspecialchars($item['price']); ?></span>
                        </div>
                        <form method="POST" action="cart.php">
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="index" value="<?php echo $index; ?>">
                            <button type="submit" class="btn-remove">Remove</button>
                        </form>
                    </div>
                <?php endforeach; ?>

                <div class="cart-total">
                    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
                </div>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn-buy checkout-btn">Checkout</button>
                </form>
            </div>
        <?php else: ?>
            <p style="color:var(--text-secondary); margin-top:20px;">Your cart is empty.</p>
            <a href="index.php" class="btn-buy" style="display:inline-block; margin-top:20px; text-decoration:none;">Go
                Shopping</a>
        <?php endif; ?>
    </main>
</body>

</html>