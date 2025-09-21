<?php
require_once "config.php";

if (!isset($_GET['id'])) {
    echo "ID de voiture manquant.";
    exit;
}

$id = intval($_GET['id']);

try {
    $stmt = $pdo->prepare("SELECT * FROM voitures WHERE id = ?");
    $stmt->execute([$id]);
    $voiture = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$voiture) {
        echo "Voiture introuvable.";
        exit;
    }
} catch (PDOException $e) {
    die("Erreur lors de la récupération de la voiture : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du véhicule</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 30px;
        }
        .card {
            background: #fff;
            padding: 20px;
            max-width: 600px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card img {
            width: 100%;
            height: auto;
            border-radius: 10px;
        }
        h2 {
            margin-top: 0;
        }
        .info {
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="card">
    <img src="images/<?php echo htmlspecialchars($voiture['image']); ?>" alt="Voiture">
    <h2><?php echo htmlspecialchars($voiture['marque'] . ' ' . $voiture['modele']); ?></h2>
    <div class="info"><strong>Année :</strong> <?php echo $voiture['annee']; ?></div>
    <div class="info"><strong>Kilométrage :</strong> <?php echo $voiture['kilometrage']; ?> km</div>
    <div class="info"><strong>Carburant :</strong> <?php echo $voiture['carburant']; ?></div>
    <div class="info"><strong>Transmission :</strong> <?php echo $voiture['transmission']; ?></div>
    <div class="info"><strong>Prix :</strong> <?php echo $voiture['prix']; ?> FCFA</div>
</div>

</body>
</html>
