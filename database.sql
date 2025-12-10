-- Database Name: greed_store

-- Games Table
CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    description TEXT,
    category ENUM('standard', 'trending', 'upcoming') DEFAULT 'standard',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Library Table
CREATE TABLE IF NOT EXISTS user_library (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (game_id) REFERENCES games(id)
);

-- Insert Sample Data
INSERT INTO games (title, price, image_url, description, category) VALUES
('Death Stranding 2', 59.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/24634.jpg', 'An intense action RPG set in deep space.', 'standard'),
('Little Nightmares 3', 49.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/23014.jpg', 'A stealth thriller with high stakes.', 'standard'),
('Destiny 2', 29.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/12747.jpg', 'Cyberpunk arena combat.', 'standard'),
('Solo leveling OVERDRIVE', 39.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/24734.jpg', 'Explore the depths of the unknown.', 'standard'),
('Assassins Creed Valhalla', 55.00, 'https://4kwallpapers.com/images/walls/thumbs_3t/546.jpg', 'Strategy game of future warfare.', 'standard'),
('Hell is Us', 19.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/21659.jpg', 'Psychological horror mystery.', 'standard'),
-- Trending Games
('', 69.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/24433.jpg', '', 'trending'),
('', 45.00, 'https://4kwallpapers.com/images/walls/thumbs_3t/8677.jpg', '', 'trending'),
('', 39.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/14785.jpg', '', 'trending'),
('', 59.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/23275.jpg', '', 'trending'),
('', 29.99, 'https://4kwallpapers.com/images/walls/thumbs_3t/22872.jpg', '', 'trending'),
-- Upcoming Games
('GTA 6', 0.00, 'https://4kwallpapers.com/images/walls/thumbs_3t/13626.jpg', 'Coming soon to GreeD.', 'upcoming'),
('Ghost of Yotei', 0.00, 'https://4kwallpapers.com/images/walls/thumbs_3t/19048.jpg', 'Coming soon to GreeD.', 'upcoming');
