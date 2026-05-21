<?php
include "config.php";
requireLogin();

$trips = [];
$searched = false;

if (isset($_POST['search'])) {
    $searched = true;
    $departure = htmlspecialchars(trim($_POST['departure']));

    $req = $conn->prepare("SELECT trips.*, users.name AS driver_name
                           FROM trips
                           JOIN users ON trips.user_id = users.id
                           WHERE LOWER(trips.departure) LIKE LOWER(?)
                           ORDER BY trips.date ASC");
    $req->execute(['%' . $departure . '%']);
    $trips = $req->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rechercher un trajet — CovoiturageApp</title>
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
        <a href="add_trip.php">+ Ajouter trajet</a>
        <a href="logout.php" class="btn-nav" style="background:rgba(239,68,68,0.15);border-color:rgba(239,68,68,0.3);color:#fca5a5;">
            Déconnexion
        </a>
    </div>
</nav>

<div class="container-wide" style="padding-top:40px;">

    <a href="dashboard.php" class="back-link">← Tableau de bord</a>

    <div class="page-header">
        <h2>🔍 Rechercher un trajet</h2>
        <p>Trouvez un trajet disponible vers votre destination.</p>
    </div>

    <!-- Search Bar -->
    <form method="POST">
        <div class="search-card">
            <div class="form-group" style="margin:0;flex:1;">
                <label>Ville de départ</label>
                <div class="input-icon-wrap">
                    <span class="input-icon">📍</span>
                    <input type="text" name="departure" placeholder="Ex: Tunis, Sfax, Sousse..."
                           value="<?= htmlspecialchars($_POST['departure'] ?? '') ?>" autofocus>
                </div>
            </div>
            <button type="submit" name="search" class="btn btn-primary" style="width:auto;padding:13px 28px;margin-top:24px;">
                🔍 Rechercher
            </button>
        </div>
    </form>

    <!-- Results -->
    <?php if ($searched): ?>
        <?php if (empty($trips)): ?>
            <div class="empty-state">
                <div class="empty-icon">😔</div>
                <h3>Aucun trajet trouvé</h3>
                <p>Essayez une autre ville ou revenez plus tard.</p>
                <a href="add_trip.php" class="btn btn-ghost" style="margin-top:16px;">
                    Proposer votre trajet
                </a>
            </div>
        <?php else: ?>
            <p style="color:var(--muted);font-size:0.88rem;margin-bottom:8px;">
                <?= count($trips) ?> trajet(s) trouvé(s)
            </p>
            <div class="trips-list">
                <?php foreach ($trips as $i => $trip): ?>
                <div class="trip-card" style="--i:<?= $i ?>;">
                    <div style="flex:1;">
                        <div class="trip-route">
                            <span class="city"><?= htmlspecialchars($trip['departure']) ?></span>
                            <span class="arrow">→</span>
                            <span class="city"><?= htmlspecialchars($trip['destination']) ?></span>
                        </div>
                        <div class="trip-meta">
                            <span class="tag">📅 <?= date('d/m/Y', strtotime($trip['date'])) ?></span>
                            <span class="tag">💺 <?= $trip['seats'] ?> place(s)</span>
                            <span class="tag">👤 <?= htmlspecialchars($trip['driver_name']) ?></span>
                        </div>
                    </div>
                    <div class="trip-actions">
                        <div class="trip-price"><?= number_format($trip['price'], 2) ?> <span>DT</span></div>
                        <a href="book.php?id=<?= $trip['id'] ?>" class="btn btn-success btn-sm">
                            ✅ Réserver
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">🗺️</div>
            <h3>Où voulez-vous aller ?</h3>
            <p>Saisissez une ville de départ pour trouver des trajets disponibles.</p>
        </div>
    <?php endif; ?>

</div>

</body>
</html>