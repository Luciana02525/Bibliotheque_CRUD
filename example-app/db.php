<?php

$host = getenv('DB_HOST') ?: 'mysql'; // 'db' = nom du service MySQL dans docker-compose
$db   = getenv('DB_DATABASE');
$username = getenv('MYSQL_USERNAME');
$password = getenv('MYSQL_PASSWORD');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo("Erreur de connexion : " . $e->getMessage());
}