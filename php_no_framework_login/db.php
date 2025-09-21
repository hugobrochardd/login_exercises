<?php
// db.php — PDO connection to SQLite + auto-init schema at first run
$DB_PATH = __DIR__ . '/database.db';
try {
  $pdo = new PDO('sqlite:' . $DB_PATH);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $pdo->exec('PRAGMA foreign_keys = ON;');

  // Auto-init si la table 'users' n'existe pas
  $exists = $pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn();
  if (!$exists) {
    $schema = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($schema);
  }
} catch (PDOException $e) {
  die('DB error: ' . $e->getMessage());
}
?>