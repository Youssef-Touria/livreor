<?php
require __DIR__ . '/config.php';
$title = "Livre d’or";

// Récupérer commentaires + auteur (du plus récent au plus ancien)
$sql = "SELECT c.commentaire, c.date, u.login
        FROM commentaires c
        JOIN utilisateurs u ON u.id = c.id_utilisateur
        ORDER BY c.date DESC";
$res = mysqli_query($mysqli, $sql);
$rows = mysqli_fetch_all($res, MYSQLI_ASSOC);

require __DIR__ . '/header.php';
?>

<div class="card">
  <h2>Commentaires</h2>

  <?php if (!empty($_SESSION['user_id'])): ?>
    <p class="mt-2"><a class="btn" href="commentaire.php">➕ Ajouter un commentaire</a></p>
  <?php else: ?>
    <p class="muted">Connectez-vous pour laisser un commentaire.</p>
  <?php endif; ?>
</div>

<?php if (!$rows): ?>
  <p>Aucun commentaire pour l’instant.</p>
<?php else: ?>
  <?php foreach ($rows as $c): ?>
    <div class="comment">
      <div class="comment-meta">
        Posté le <?= date('d/m/Y H:i', strtotime($c['date'])) ?>
        par <b><?= htmlspecialchars($c['login']) ?></b>
      </div>
      <div class="comment-body"><?= nl2br(htmlspecialchars($c['commentaire'])) ?></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/footer.php'; ?>
