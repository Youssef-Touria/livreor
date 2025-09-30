<?php
require __DIR__ . '/config.php';
$title = "Connexion";
$msg = $_GET['success'] ?? null; $error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = mysqli_prepare($mysqli, "SELECT id, login, password FROM utilisateurs WHERE login=?");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['login']   = $user['login'];
        header("Location: index.php?success=Connexion réussie");
        exit;
    } else {
        $error = "Identifiants invalides.";
    }
}

require __DIR__ . '/header.php';
?>

<?php if ($msg): ?><p class="alert ok">✅ <?= htmlspecialchars($msg) ?></p><?php endif; ?>
<?php if ($error): ?><p class="alert err">⚠️ <?= htmlspecialchars($error) ?></p><?php endif; ?>

<div class="card">
  <h2>Se connecter</h2>
  <form method="post">
    <label>Login</label>
    <input name="login" required>

    <label>Mot de passe</label>
    <input name="password" type="password" required>

    <button class="btn">Connexion</button>
  </form>
  <p class="mt-3">Pas de compte ? <a class="link" href="inscription.php">Créer un compte</a></p>
</div>

<?php require __DIR__ . '/footer.php'; ?>
