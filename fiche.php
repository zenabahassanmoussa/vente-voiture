<?php
require_once 'includes/config.php'; // Connexion à la base

// Vérifie si un ID est passé dans l'URL
if (!isset($_GET['id'])) {
    echo "Véhicule non spécifié.";
    exit;
}

$id = intval($_GET['id']); // Sécurité
$sql = "SELECT * FROM voitures WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "Véhicule introuvable.";
    exit;
}

$voiture = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche véhicule - <?= htmlspecialchars($voiture['marque']) . " " . htmlspecialchars($voiture['modele']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= htmlspecialchars($voiture['marque']) . " " . htmlspecialchars($voiture['modele']) ?></h1>
    <img src="images/<?= htmlspecialchars($voiture['image']) ?>" alt="Image du véhicule" width="300">
    <p><strong>Prix :</strong> <?= number_format($voiture['prix'], 0, ',', ' ') ?> FCFA</p>
    <p><strong>Catégorie :</strong> <?= htmlspecialchars($voiture['categorie']) ?></p>
    <a href="catalogue.php>← Retour au catalogue</a>
</body>
</html>
