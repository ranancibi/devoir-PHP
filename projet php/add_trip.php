<?php
include "config.php";
requireLogin();

$success = false;
$error = '';

if (isset($_POST['add'])) {
    $departure   = htmlspecialchars(trim($_POST['departure']));
    $destination = htmlspecialchars(trim($_POST['destination']));
    $date        = $_POST['date'];
    $seats       = (int)$_POST['seats'];
    $price       = (float)$_POST['price'];

    if (!$departure || !$destination || !$date || $seats < 1 || $price < 0) {
        $error = "Veuillez remplir tous les champs correctement.";
    } else {
        $req = $conn->prepare("INSERT INTO trips(user_id,departure,destination,date,seats,price)
                               VALUES(?,?,?,?,?,?)");
        $req->execute([$_SESSION['user']['id'], $departure, $destination, $date, $seats, $price]);
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un trajet — CovoiturageApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="navbar-brand">
        <div class="logo-icon">🚗</div>
        CovoiturageApp
    </a>
    <div class="navbar-links">
        <a href="dashboard.php">Tableau de bord</a>
        <a href="my_trips.php">Mes trajets</a>
        <a href="logout.php" class="btn-nav" style="background:rgba(239,68,68,0.15);border-color:rgba(239,68,68,0.3);color:#fca5a5;">
            Déconnexion
        </a>
    </div>
</nav>

<div class="container" style="padding-top:40px;">

    <a href="dashboard.php" class="back-link">← Tableau de bord</a>

    <div class="card">

        <div class="page-header">
            <h2>🚀 Ajouter un trajet</h2>
            <p>Publiez votre prochain déplacement.</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-error">⚠️ <?= $error ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
        <div class="alert alert-success">✅ Trajet publié avec succès ! <a href="my_trips.php" style="color:var(--success);font-weight:600;">Voir mes trajets →</a></div>
        <?php endif; ?>

        <form method="POST">

            <div class="form-row">
                <div class="form-group">
                    <label>Ville de départ</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon">📍</span>
                        <input type="text" name="departure" placeholder="Ex: Tunis" required
                               value="<?= htmlspecialchars($_POST['departure'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Destination</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon">🏁</span>
                        <input type="text" name="destination" placeholder="Ex: Sousse" required
                               value="<?= htmlspecialchars($_POST['destination'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Date du trajet</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">📅</span>
                    <input type="date" name="date" required
                           value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Nombre de places</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon">💺</span>
                        <input type="number" name="seats" placeholder="Ex: 3" min="1" max="8" required
                               value="<?= htmlspecialchars($_POST['seats'] ?? '') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Prix par place (DT)</label>
                    <div class="input-icon-wrap">
                        <span class="input-icon">💰</span>
                        <input type="number" name="price" placeholder="Ex: 15" min="0" step="0.5" required
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <button type="submit" name="add" class="btn btn-primary" style="margin-top:8px;">
                🚀 Publier le trajet
            </button>

        </form>

    </div>
</div>

</body>
</html>
