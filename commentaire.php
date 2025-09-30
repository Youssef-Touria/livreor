<?php
require __DIR__ . '/config.php';
if (empty($_SESSION['user_id'])) { header("Location: connexion.php"); exit; }
$title = "Ajouter un commentaire";
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $txt = trim($_POST['commentaire'] ?? '');
    if ($txt === '') $error = "Commentaire vide.";
    if (!$error) {
        $stmt = mysqli_prepare($mysqli, "INSERT INTO commentaires (commentaire, id_utilisateur, date) VALUES (?,?, NOW())");
        mysqli_stmt_bind_param($stmt, "si", $txt, $_SESSION['user_id']);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: livre-or.php");
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<?php if ($error): ?><p class="alert err">⚠️ <?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="card">
  <h2>Nouveau commentaire</h2>
  <form method="post">
    <label>Votre message</label>
    <textarea name="commentaire" required><?= htmlspecialchars($_POST['commentaire'] ?? '') ?></textarea>
    <button class="btn">Publier</button>
  </form>
</div>

<?php require __DIR__ . '/footer.php'; ?>
