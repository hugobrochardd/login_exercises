<?php require 'bootstrap.php'; require 'db.php'; ?>
<?php
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $email = strtolower(trim($_POST['email'] ?? ''));
  $password = $_POST['password'] ?? '';
  if ($login && $email && $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    try {
      $stmt = $pdo->prepare('INSERT INTO users(login, email, password_hash) VALUES (?, ?, ?)');
      $stmt->execute([$login, $email, $hash]);
      header('Location: /login.php?created=1'); exit;
    } catch (PDOException $e) {
      $msg = 'Login ou email déjà utilisé.';
    }
  } else { $msg = 'Tous les champs sont obligatoires.'; }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un compte</title>
</head>
<body>
<h2>Créer un compte</h2>
<?php if ($msg): ?><div style="background:#fffae5;border:1px solid #ffe08a;padding:.6rem .8rem;border-radius:8px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post">
  <label>Login<br><input type="text" name="login" required></label><br>
  <label>Email<br><input type="email" name="email" required></label><br>
  <label>Mot de passe<br><input type="password" name="password" required></label><br>
  <button class="primary" type="submit">Créer</button>
</form>
</body>
</html>
