<?php require 'bootstrap.php'; require_login(); ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zone protégée</title>
</head>
<body>
<h2>Espace protégé</h2>
<p>Bonjour <strong><?= htmlspecialchars($_SESSION['user']['login']) ?></strong> !</p>
<p><a href="/logout.php">Se déconnecter</a></p>
</body>
</html>
