<?php
require __DIR__ . '/config.php';
if (empty($_SESSION['user_id'])) { header("Location: connexion.php"); exit; }
$title = "Mon profil";

$info = null; $errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['new_login'])) {
        $new = trim($_POST['new_login']);
        if ($new === '') $errors[] = "Login vide.";
        else {
            $stmt = mysqli_prepare($mysqli, "SELECT id FROM utilisateurs WHERE login=? AND id<>?");
            mysqli_stmt_bind_param($stmt, "si", $new, $_SESSION['user_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) $errors[]="Login déjà pris.";
            mysqli_stmt_close($stmt);

            if (!$errors) {
                $stmt = mysqli_prepare($mysqli, "UPDATE utilisateurs SET login=? WHERE id=?");
                mysqli_stmt_bind_param($stmt, "si", $new, $_SESSION['user_id']);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                $_SESSION['login'] = $new;
                $info = "Login mis à jour.";
            }
        }
    }

    if (!empty($_POST['pass1'])) {
        if ($_POST['pass1'] !== ($_POST['pass2'] ?? '')) $errors[]="Les mots de passe ne correspondent pas.";
        else {
            $hash = password_hash($_POST['pass1'], PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($mysqli, "UPDATE utilisateurs SET password=? WHERE id=?");
            mysqli_stmt_bind_param($stmt, "si", $hash, $_SESSION['user_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $info = ($info ? $info.' ' : '')."Mot de passe mis à jour.";
        }
    }
}

require __DIR__ . '/header.php';
?>

<?php foreach ($errors as $e): ?><p class="alert err">⚠️ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
<?php if ($info): ?><p class="alert ok">✅ <?= htmlspecialchars($info) ?></p><?php endif; ?>

<div class="card">
  <h2>Mes informations</h2>
  <form method="post">
    <label>Nouveau login</label>
    <input name="new_login" value="<?= htmlspecialchars($_SESSION['login']) ?>" required>
    <button class="btn">Mettre à jour le login</button>
  </form>
</div>

<div class="card">
  <h2>Modifier mon mot de passe</h2>
  <form method="post">
    <label>Nouveau mot de passe</label>
    <input type="password" name="pass1" placeholder="*******">
    <label>Confirmation</label>
    <input type="password" name="pass2" placeholder="*******">
    <button class="btn">Mettre à jour le mot de passe</button>
  </form>
</div>

<?php require __DIR__ . '/footer.php'; ?>
