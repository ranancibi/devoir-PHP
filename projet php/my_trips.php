<?php
include "config.php";
requireLogin();

$req = $conn->prepare("
    SELECT trips.*, COUNT(bookings.id) AS nb_passengers
    FROM trips
    LEFT JOIN bookings ON trips.id = bookings.trip_id
    WHERE trips.user_id = ?
    GROUP BY trips.id
    ORDER BY trips.date DESC
");
$req->execute([$_SESSION['user']['id']]);
$trips = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes trajets — CovoiturageApp</title>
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
        <a href="add_trip.php" class="btn-nav">+ Ajouter trajet</a>
        <a href="logout.php" style="color:#fca5a5;margin-left:4px;">Déconnexion</a>
    </div>
</nav>

<div class="container-wide" style="padding-top:40px;">

    <a href="dashboard.php" class="back-link">← Tableau de bord</a>

    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:8px;">
        <div class="page-header" style="margin:0;">
            <h2>🗺️ Mes trajets</h2>
            <p>Trajets que vous avez publiés.</p>
        </div>
        <a href="add_trip.php" class="btn btn-primary" style="width:auto;">
            + Nouveau trajet
        </a>
    </div>

    <?php if (empty($trips)): ?>
        <div class="empty-state" style="margin-top:40px;">
            <div class="empty-icon">🚗</div>
            <h3>Aucun trajet publié</h3>
            <p>Proposez votre premier trajet et trouvez des passagers !</p>
            <a href="add_trip.php" class="btn btn-primary" style="width:auto;margin-top:20px;">
                🚀 Publier un trajet
            </a>
        </div>
    <?php else: ?>
        <div class="trips-list" style="margin-top:24px;">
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
                        <span class="tag">💺 <?= $trip['seats'] ?> places</span>
                        <span class="tag">👥 <?= $trip['nb_passengers'] ?> passager(s)</span>
                    </div>
                </div>
                <div class="trip-actions">
                    <div class="trip-price"><?= number_format($trip['price'], 2) ?> <span>DT</span></div>
                    <a href="delete_trip.php?id=<?= $trip['id'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Supprimer ce trajet ?')">
                        🗑️ Supprimer
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

</body>
</html>
