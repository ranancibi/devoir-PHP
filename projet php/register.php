><?php
include "config.php";

$error = '';

if (isset($_POST['register'])) {
    $name     = htmlspecialchars(trim($_POST['name']));
    $email    = htmlspecialchars(trim($_POST['email']));
    $password = $_POST['password'];

    if (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "Cette adresse email est déjà utilisée.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $req = $conn->prepare("INSERT INTO users(name, email, password) VALUES(?,?,?)");
            $req->execute([$name, $email, $hashed]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — CovoiturageApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">
        <div class="logo-icon">🚗</div>
        CovoiturageApp
    </a>
    <div class="navbar-links">
        <a href="login.php">Déjà inscrit ? Connexion</a>
    </div>
</nav>

<div class="container" style="padding-top:60px;">

    <a href="index.php" class="back-link">← Retour à l'accueil</a>

    <div class="card">

        <div class="page-header">
            <h2>Créer un compte</h2>
            <p>Rejoignez des milliers de conducteurs et passagers.</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">

            <div class="form-group">
                <label>Nom complet</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">👤</span>
                    <input type="text" name="name" placeholder="Votre nom" required
                           value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Adresse email</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">✉️</span>
                    <input type="email" name="email" placeholder="votre@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Mot de passe</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">🔒</span>
                    <input type="password" name="password" placeholder="Min. 6 caractères" required>
                </div>
            </div>

            <button type="submit" name="register" class="btn btn-primary" style="margin-top:8px;">
                ✅ Créer mon compte
            </button>

        </form>

        <div class="divider">ou</div>

        <div class="auth-link">
            Vous avez déjà un compte ? <a href="login.php">Se connecter</a>
        </div>

    </div>
</div>

</body>
</html>
