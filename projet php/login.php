<?php
include "config.php";

if (isLogged()) {
    header("Location: dashboard.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    $req = $conn->prepare("SELECT * FROM users WHERE email=?");
    $req->execute([$email]);
    $user = $req->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — CovoiturageApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="logo-icon">🚗</div>
        CovoiturageApp
    </a>
    <div class="navbar-links">
        <a href="register.php" class="btn-nav">S'inscrire</a>
    </div>
</nav>

<div class="container" style="padding-top:60px;">

    <a href="index.php" class="back-link">← Retour à l'accueil</a>

    <div class="card">

        <div class="page-header">
            <h2>Bon retour 👋</h2>
            <p>Connectez-vous à votre espace personnel.</p>
        </div>

        <?php if (!empty($error)): ?>
        <div class="alert alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">✅ Compte créé avec succès ! Vous pouvez vous connecter.</div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-group">
                <label>Adresse email</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">✉️</span>
                    <input type="email" name="email" placeholder="votre@email.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" placeholder="Votre mot de passe" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-primary" style="margin-top:8px;">
                🔑 Se connecter
            </button>

        </form>

        <div class="divider">ou</div>

        <div class="auth-link">
            Pas encore de compte ? <a href="register.php">Créer un compte</a>
        </div>

    </div>
</div>

</body>
</html>
