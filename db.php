<?php
// db.php
// Database configuration
// CHANGE THESE TO MATCH YOUR LOCAL SETUP
$host = 'localhost';
$db   = 'greed_store';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Attempt connection
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Basic error handling for beginners
    // In production, you wouldn't echo the error directly like this
    echo "<h1>Database Connection Failed</h1>";
    echo "<p>Please ensure your database 'greed_store' exists and XAMPP/WAMP is running.</p>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
    exit;
}
?>
