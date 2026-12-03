<?php

include_once __DIR__ . '/db.php';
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
    <a href="add.php" class="btn btn-primary">Ajouter un livre</a>
    <table class="table table-bordered mt-3">
      <thead>
      <tr>
          <th>ID</th>
          <th>Titre</th>
          <th>Auteur</th>
          <th>Année</th>
          <th>Genre</th>
          <th>Actions</th>
      </tr>
      </thead>
      <tbody>
      <?php
      $stmt = $pdo->query("SELECT * FROM books");
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) :
      ?>
      <tr>
          <td><?= $row['id']  ?></td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= htmlspecialchars($row['author']) ?></td>
          <td><?= $row['published_year'] ?></td>
          <td><?= htmlspecialchars($row['genre']) ?></td>
          <td>
              <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Modifier</a>
              <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger">Supprimer</a>
          </td>
      </tr>
      <?php endwhile; ?>
      </tbody>
</table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>