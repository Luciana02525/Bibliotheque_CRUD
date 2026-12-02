<?php
require_once 'C:\Users\l.totobe\example-app\vendor\autoload.php';

use Dotenv\Dotenv;

try {
    $envDir= __DIR__ . '/../';
    $dotenv = Dotenv::createImmutable($envDir, '.env.local');
    $dotenv->load();
    $dotenv->required(['DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD']);

    //Accès aux variables d'environements
    echo "DB Host: " . ($_ENV['DB_HOST'] ?? 'mysql') . "\n";
    echo "DB Database: " . ($_ENV['DB_DATABASE'] ?? 'library') . "\n";
    echo "DB Username: " . ($_ENV['DB_USERNAME'] ?? '') . "\n";
    echo "DB Password: " . ($_ENV['DB_PASSWORD'] ?? '') . "\n";
} catch (Exception $e) {
    echo "Error loading .env file: " . $e->getMessage();
    exit(1);
}


try {
    $pdo = new PDO("mysql:host=" . $_ENV['DB_HOST'] . ";dbname=" . $_ENV['DB_DATABASE'] . ";charset=utf8mb4", $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}