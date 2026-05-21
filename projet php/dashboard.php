<?php
include "config.php";
requireLogin();

$total_trips = $conn->prepare("SELECT COUNT(*) FROM trips WHERE user_id=?");
$total_trips->execute([$_SESSION['user']['id']]);
$nb_trips = $total_trips->fetchColumn();

$total_bookings = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE user_id=?");
$total_bookings->execute([$_SESSION['user']['id']]);
$nb_bookings = $total_bookings->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord — CovoiturageApp</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <a href="dashboard.php" class="navbar-brand">
        <div class="logo-icon">🚗</div>
        CovoiturageApp
    </a>
    <div class="navbar-links">
        <a href="search.php">🔍 Rechercher</a>
        <a href="my_trips.php">Mes trajets</a>
        <a href="logout.php" class="btn-nav" style="background:rgba(239,68,68,0.15);border-color:rgba(239,68,68,0.3);color:#fca5a5;">
            Déconnexion
        </a>
    </div>
</nav>

<div class="container-wide">

    
    <div class="dash-welcome" style="padding-top:16px;">
        <h2>Bienvenue, <span><?= userName() ?></span> 👋</h2>
        <p>Que souhaitez-vous faire aujourd'hui ?</p>
    </div>

    
    <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;" class="stats-anim">
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:16px 24px;display:flex;align-items:center;gap:12px;animation:fadeUp 0.4s 0.1s ease both;">
            <span style="font-size:1.6rem;">🗺️</span>
            <div>
                <div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:var(--accent);"><?= $nb_trips ?></div>
                <div style="font-size:0.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Mes trajets</div>
            </div>
        </div>
        <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:16px 24px;display:flex;align-items:center;gap:12px;animation:fadeUp 0.4s 0.2s ease both;">
            <span style="font-size:1.6rem;">📋</span>
            <div>
                <div style="font-family:'Syne',sans-serif;font-size:1.4rem;font-weight:800;color:var(--success);"><?= $nb_bookings ?></div>
                <div style="font-size:0.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;">Réservations</div>
            </div>
        </div>
    </div>

    
    <div class="dash-grid">

        <a href="add_trip.php" class="dash-card">
            <div class="dash-card-icon blue">🚀</div>
            <div>
                <div class="dash-card-title">Ajouter un trajet</div>
                <div class="dash-card-desc">Publiez votre prochain déplacement et trouvez des passagers.</div>
            </div>
            <span class="dash-card-arrow">→</span>
        </a>

        <a href="search.php" class="dash-card">
            <div class="dash-card-icon cyan">🔍</div>
            <div>
                <div class="dash-card-title">Rechercher un trajet</div>
                <div class="dash-card-desc">Trouvez un trajet disponible vers votre destination.</div>
            </div>
            <span class="dash-card-arrow">→</span>
        </a>

        <a href="my_trips.php" class="dash-card">
            <div class="dash-card-icon green">🗺️</div>
            <div>
                <div class="dash-card-title">Mes trajets</div>
                <div class="dash-card-desc">Gérez les trajets que vous avez proposés.</div>
            </div>
            <span class="dash-card-arrow">→</span>
        </a>

        <a href="my_bookings.php" class="dash-card">
            <div class="dash-card-icon gold">📋</div>
            <div>
                <div class="dash-card-title">Mes réservations</div>
                <div class="dash-card-desc">Consultez et gérez vos réservations en cours.</div>
            </div>
            <span class="dash-card-arrow">→</span>
        </a>

    </div>

</div>

</body>
</html>
