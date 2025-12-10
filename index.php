<?php
// index.php
require 'auth.php'; // Includes session_start() and db connection

// Fetch games separated by category
try {
    // Standard Games (Just a few for the grid)
    $stmt = $pdo->query("SELECT * FROM games WHERE category = 'standard' ORDER BY created_at DESC LIMIT 6");
    $standard_games = $stmt->fetchAll();

    // Trending Games (For marquee)
    $stmt = $pdo->query("SELECT * FROM games WHERE category = 'trending' ORDER BY created_at DESC");
    $trending_games = $stmt->fetchAll();
    // Duplicate for smooth marquee connection
    if (count($trending_games) > 0 && count($trending_games) < 10) {
        $trending_games = array_merge($trending_games, $trending_games);
    }

    // Upcoming Games (For bottom section)
    $stmt = $pdo->query("SELECT * FROM games WHERE category = 'upcoming' ORDER BY created_at DESC LIMIT 4");
    $upcoming_games = $stmt->fetchAll();

} catch (PDOException $e) {
    $standard_games = [];
    $trending_games = [];
    $upcoming_games = [];
    $error = "Could not fetch games: " . $e->getMessage();
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = count($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GreeD Store</title>
    <!-- Use version query to bust cache -->
    <link rel="stylesheet" href="style.css?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;600;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <header class="main-header">
        <div class="logo">GreeD <span class="red-dot">.</span></div>
        <nav>
            <a href="index.php" class="active">Store</a>
            <a href="library.php">Library</a>
            <?php if (isLoggedIn()): ?>
                <a href="profile.php">Profile</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
            <a href="cart.php" class="cart-icon">Cart (<?php echo $cart_count; ?>)</a>
        </nav>
    </header>

    <!-- Hero Section with Background Scroll -->
    <section class="hero-container">
        <!-- Infinite Rolling Banner Behind -->
        <div class="infinite-banner">
            GREED STORE &nbsp;&bull;&nbsp; UNLEASH YOURSELF &nbsp;&bull;&nbsp; GREED STORE &nbsp;&bull;&nbsp; UNLEASH
            YOURSELF &nbsp;&bull;&nbsp;
        </div>

        <div class="hero-content">
            <h1>UNLEASH YOUR <span class="text-red">GREED</span></h1>
            <p>The ultimate collection of digital experiences.</p>
        </div>
    </section>

    <?php if (isset($error)): ?>
        <div class="error-msg" style="background:red; color:white; padding:20px; text-align:center; margin:20px;">
            ⚠️ ERROR: <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Trending Games Marquee -->
    <?php if (count($trending_games) > 0): ?>
        <section class="trending-section">
            <h2 class="section-title">Trending Now</h2>
            <div class="marquee-track">
                <?php foreach ($trending_games as $game): ?>
                    <!-- ONCLICK to open Modal -->
                    <div class="trending-card" onclick="openModal(
                    '<?php echo addslashes($game['title']); ?>', 
                    '<?php echo addslashes($game['description']); ?>', 
                    '<?php echo $game['price']; ?>', 
                    '<?php echo $game['image_url']; ?>', 
                    '<?php echo $game['id']; ?>'
                )">
                        <img src="<?php echo htmlspecialchars($game['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($game['title']); ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Standard Games Grid -->
    <main class="container">
        <h2 class="section-title" style="text-align:left;">Featured Titles</h2>
        <div class="games-grid">
            <?php foreach ($standard_games as $game): ?>
                <div class="game-card">
                    <div class="card-image">
                        <img src="<?php echo htmlspecialchars($game['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($game['title']); ?>">
                    </div>
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($game['title']); ?></h3>
                        <p class="description"><?php echo htmlspecialchars($game['description']); ?></p>
                        <div class="card-footer">
                            <span class="price">$<?php echo htmlspecialchars($game['price']); ?></span>
                            <form method="POST" action="cart.php" style="display:inline;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="id" value="<?php echo $game['id']; ?>">
                                <input type="hidden" name="title" value="<?php echo htmlspecialchars($game['title']); ?>">
                                <input type="hidden" name="price" value="<?php echo $game['price']; ?>">
                                <button type="submit" class="btn-buy">Buy</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <!-- Upcoming Games Section -->
    <?php if (count($upcoming_games) > 0): ?>
        <section class="upcoming-section">
            <div class="container">
                <h2 class="section-title">Coming Soon</h2>
                <div class="upcoming-grid">
                    <?php foreach ($upcoming_games as $game): ?>
                        <div class="upcoming-card">
                            <img src="<?php echo htmlspecialchars($game['image_url']); ?>"
                                alt="<?php echo htmlspecialchars($game['title']); ?>">
                            <div class="upcoming-content">
                                <h3><?php echo htmlspecialchars($game['title']); ?></h3>
                                <p class="description"><?php echo htmlspecialchars($game['description']); ?></p>
                                <button class="btn-buy" style="background:#333; cursor:not-allowed;">Pre-order</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- MODAL STRUCTURE -->
    <div id="gameModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <div class="modal-body">
                <img id="modalImg" src="" alt="Game Image" class="modal-img">
                <h2 id="modalTitle" class="modal-title">Game Title</h2>
                <p id="modalDesc" class="modal-desc">Description</p>
                <span id="modalPrice" class="modal-price">$0.00</span>

                <form method="POST" action="cart.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" id="input_id" name="id" value="">
                    <input type="hidden" id="input_title" name="title" value="">
                    <input type="hidden" id="input_price" name="price" value="">
                    <button type="submit" class="btn-buy" style="width:100%; font-size:1.2rem;">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ADVANCED FOOTER -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h4>Connect With Us</h4>
                <ul>
                    <li><a href="https://www.facebook.com/share/1CswS12A6C/"><i
                                class="fab fa-facebook-f"></i>Facebook</a></li>
                    <li><a href="https://www.instagram.com/ahm_mahi?igsh=OHl5dXBjaXltYjY2"><i
                                class="fab fa-instagram"></i>Instagram</a></li>
                    <li><a href="https://discord.gg/djFjBGDmGU"><i class="fab fa-discord"></i>Discord Server</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contact Info</h4>
                <ul>
                    <li><i class="fas fa-phone"></i> +880 1828035599</li>
                    <li><i class="fas fa-map-marker-alt"></i> Uttara, Dhaka-1230|</li>
                    <li><i class="fas fa-envelope"></i> support@greedstore.com</li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.php">Store Home</a></li>
                    <li><a href="library.php">My Library</a></li>
                    <li><a href="profile.php">Account</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 GreeD Store. All rights reserved. Unleash your Greed.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>

</html>