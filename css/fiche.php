<?php
session_start();
 'config.php';

if (!isset($_GET['id'])) {
    die("Aucune voiture sélectionnée.");
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = ?");
$stmt->execute([$id]);
$voiture = $stmt->fetch();

if (!$voiture) {
    die("Voiture introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']) ?> - Fiche</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f9f9f9;
            margin: 0;
        }

        header {
            background: #660066;
            color: white;
            padding: 1rem 2rem;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }

        .voiture-image {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 10px;
        }

        h2 {
            margin-top: 1rem;
            color: #9900cc;
        }

        .info {
            margin: 1rem 0;
            font-size: 1.1rem;
        }

        .acheter-btn {
            display: inline-block;
            margin-top: 2rem;
            padding: 12px 20px;
            background: #9900cc;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }

        .acheter-btn:hover {
            background: #bb33ff;
        }

        .reservation {
            background: #f4efff;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 2rem;
        }
    </style>
</head>
<body>

<header>
    <h1>ZINA_AutoMarket - Fiche véhicule</h1>
</header>

<div class="container">
    <img src="images/<?= htmlspecialchars($voiture['image']) ?>" alt="Voiture" class="voiture-image">

    <h2><?= htmlspecialchars($voiture['marque']) ?> <?= htmlspecialchars($voiture['modele']) ?></h2>

    <div class="info">Année : <?= htmlspecialchars($voiture['annee']) ?></div>
    <div class="info">Kilométrage : <?= htmlspecialchars($voiture['kilometrage']) ?> km</div>
    <div class="info">Énergie : <?= htmlspecialchars($voiture['energie']) ?></div>
    <div class="info">Transmission : <?= htmlspecialchars($voiture['transmission']) ?></div>
    <div class="info">Catégorie : <?= htmlspecialchars($voiture['categorie']) ?></div>
    <div class="info"><strong>Prix : <?= htmlspecialchars($voiture['prix']) ?> €</strong></div>

    <div class="reservation">
        <?php if (isset($_SESSION['client_id'])): ?>
            <p>Vous êtes connecté. Cliquez sur le bouton ci-dessous pour réserver cette voiture :</p>
            <a class="acheter-btn" href="achat.php?id=<?= $voiture['id'] ?>">Réserver / Acheter</a>
        <?php else: ?>
            <p><strong>⚠️ Vous devez être connecté pour réserver ou acheter ce véhicule.</strong></p>
            <a class="acheter-btn" href="inscription.php">Se connecter</a>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
