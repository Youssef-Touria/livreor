<?php
require __DIR__ . '/config.php';
$title = "Accueil — Livre d’or";
require __DIR__ . '/header.php';
?>

<?php if (!empty($_GET['success'])): ?>
  <p class="alert ok">✅ <?= htmlspecialchars($_GET['success']) ?></p>
<?php endif; ?>

<div class="card">
  <p>Ceci est la page d’accueil de votre projet “Livre d’or”.</p>
  <ul>
    <li>Créez un compte via <em>Inscription</em>.</li>
    <li>Connectez-vous via <em>Connexion</em>.</li>
    <li>Consultez les messages sur <a class="link" href="livre-or.php">le livre d’or</a>.</li>
  </ul>
</div>

<?php require __DIR__ . '/footer.php'; ?>
