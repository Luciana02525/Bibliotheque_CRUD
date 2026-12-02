<?php

require_once  __DIR__. '/../vendor/autoload.php';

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
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  </head>
  <body>
  <div class="container mt-4">
    <h1 class="text-center">Liste des livres</h1>
    
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
  </body>
</html>