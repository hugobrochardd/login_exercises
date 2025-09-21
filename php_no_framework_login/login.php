<?php require 'bootstrap.php'; require 'db.php'; ?>
<?php
$msg = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ?');
  $stmt->execute([$login]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user'] = ['id'=>$user['id'], 'login'=>$user['login']];
    $pdo->prepare('UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = ?')->execute([$user['id']]);
    header('Location: /protected.php'); exit;
  } else {
    $msg = 'Identifiants incorrects.';
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Se connecter</title>
</head>
<body>
<h2>Se connecter</h2>
<?php if (isset($_GET['created'])): ?><div>Compte créé. Vous pouvez vous connecter.</div><?php endif; ?>
<?php if ($msg): ?><div style="background:#fffae5;border:1px solid #ffe08a;padding:.6rem .8rem;border-radius:8px;"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="post">
  <label>Login<br><input type="text" name="login" required></label><br>
  <label>Mot de passe<br><input type="password" name="password" required></label><br>
  <button class="primary" type="submit">Connexion</button>
</form>
</body>
</html>
