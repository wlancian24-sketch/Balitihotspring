<?php
// db_connect.php
$host = 'localhost';
$db   = 'balitihotspring_db';   // change if your DB name is different
$user = 'root';                 // XAMPP default
$pass = '';                     // XAMPP default is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // For development show error; in production log and show friendly message
    die("Database connection failed: " . $e->getMessage());
}
