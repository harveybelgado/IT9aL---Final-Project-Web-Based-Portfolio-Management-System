<?php
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$database = 'portfolio_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $db_user, $db_password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
?>