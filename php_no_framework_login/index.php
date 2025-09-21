<?php require 'bootstrap.php'; ?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Demo Login PHP</title>
  <style>
    body{font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; max-width: 720px; margin: 2rem auto; padding: 0 1rem;}
    nav a{margin-right: 1rem;}
    form{display: grid; gap: .6rem; max-width: 420px;}
    input{padding: .6rem; border: 1px solid #ddd; border-radius: 8px;}
    button{padding: .6rem 1rem; border: 0; border-radius: 8px; cursor: pointer;}
    .primary{background: #111; color: white;}
    .card{padding: 1rem; border: 1px solid #eee; border-radius: 12px;}
  </style>
</head>
<body>
<nav>
  <a href="/index.php">Accueil</a>
  <?php if (is_logged_in()): ?>
    <a href="/protected.php">Zone protégée</a>
    <a href="/logout.php">Se déconnecter (<?= htmlspecialchars($_SESSION['user']['login']) ?>)</a>
  <?php else: ?>
    <a href="/login.php">Se connecter</a>
    <a href="/register.php">Créer un compte</a>
  <?php endif; ?>
</nav>
<main>
  <h1>Demo Login – PHP (sans framework)</h1>
  <p class="card">Inscription, connexion, session (PHP natif), hash de mot de passe.</p>
</main>
</body>
</html>
