<?php
require __DIR__ . '/config.php';
$title = "Inscription";
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass1 = $_POST['password'] ?? '';
    $pass2 = $_POST['password_confirm'] ?? '';

    if ($login === '' || $pass1 === '' || $pass2 === '') $errors[] = "Tous les champs sont obligatoires.";
    if ($pass1 !== $pass2) $errors[] = "Les mots de passe ne correspondent pas.";

    if (!$errors) {
        $stmt = mysqli_prepare($mysqli, "SELECT id FROM utilisateurs WHERE login=?");
        mysqli_stmt_bind_param($stmt, "s", $login);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) $errors[] = "Ce login est déjà pris.";
        mysqli_stmt_close($stmt);
    }

    if (!$errors) {
        $hash = password_hash($pass1, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($mysqli, "INSERT INTO utilisateurs (login, password) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt, "ss", $login, $hash);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: connexion.php?success=Compte créé, vous pouvez vous connecter");
        exit;
    }
}

require __DIR__ . '/header.php';
?>

<?php foreach ($errors as $e): ?>
  <p class="alert err">⚠️ <?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<div class="card">
  <h2>Créer un compte</h2>
  <form method="post">
    <label>Login</label>
    <input name="login" required value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">

    <label>Mot de passe</label>
    <input name="password" type="password" required>

    <label>Confirmation du mot de passe</label>
    <input name="password_confirm" type="password" required>

    <button class="btn">S’inscrire</button>
  </form>
  <p class="mt-3">Déjà un compte ? <a class="link" href="connexion.php">Se connecter</a></p>
</div>

<?php require __DIR__ . '/footer.php'; ?>
