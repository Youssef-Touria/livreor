<?php
// header.php – à inclure après config.php
$title = $title ?? 'Livre d’or';
function active($file){ return basename($_SERVER['SCRIPT_NAME']) === $file ? 'active' : ''; }
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>📖 Livre d’or</h1>
  <nav>
    <a class="<?= active('index.php') ?>" href="index.php">Accueil</a>
    <a class="<?= active('livre-or.php') ?>" href="livre-or.php">Livre d’or</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <span class="who">Connecté(e) : <?= htmlspecialchars($_SESSION['login']) ?></span>
      <a class="<?= active('profil.php') ?>" href="profil.php">Mon profil</a>
      <a href="deconnexion.php">Se déconnecter</a>
    <?php else: ?>
      <a class="<?= active('inscription.php') ?>" href="inscription.php">Inscription</a>
      <a class="<?= active('connexion.php') ?>" href="connexion.php">Connexion</a>
    <?php endif; ?>
  </nav>
  <div class="container">
