<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - AutoMarket</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: #f7f7f7;
      color: #333;
    }

    header {
      background-color: #5b0888;
      color: white;
      padding: 20px;
      text-align: center;
    }

    .container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
      padding: 40px;
    }

    .car-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.3s ease;
    }

    .car-card:hover {
      transform: translateY(-5px);
    }

    .car-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }

    .car-info {
      padding: 20px;
    }

    .car-info h3 {
      margin: 0 0 10px;
      color: #5b0888;
    }

    .car-info p {
      margin: 4px 0;
      font-size: 0.95rem;
    }

    .btn {
      display: inline-block;
      margin-top: 10px;
      padding: 10px 16px;
      background: #5b0888;
      color: white;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      transition: background 0.3s;
    }

    .btn:hover {
      background: #43015c;
    }
  </style>
</head>
<body>

<header>
  <h1>Bienvenue chez AutoMarket</h1>
  <p>Découvrez nos véhicules en stock</p>
</header>

<div class="container">
  <?php
  $stmt = $pdo->query("SELECT * FROM voitures");
  while ($voiture = $stmt->fetch()) {
      echo '<div class="car-card">';
      echo '<img src="uploads/' . htmlspecialchars($voiture['image']) . '" alt="voiture">';
      echo '<div class="car-info">';
      echo '<h3>' . htmlspecialchars($voiture['marque']) . ' ' . htmlspecialchars($voiture['modele']) . '</h3>';
      echo '<p>Année: ' . htmlspecialchars($voiture['annee']) . '</p>';
      echo '<p>Carburant: ' . htmlspecialchars($voiture['carburant']) . '</p>';
      echo '<p>Kilométrage: ' . htmlspecialchars($voiture['kilometrage']) . ' km</p>';
      echo '<p>Transmission: ' . htmlspecialchars($voiture['transmission']) . '</p>';
      echo '<p><strong>Prix: ' . htmlspecialchars($voiture['prix']) . ' FCFA</strong></p>';
      echo '<a href="fiche_voiture.php?id=' . $voiture['id'] . '" class="btn">Voir Détails</a>';
      echo '</div></div>';
  }
  ?>
</div>

</body>
</html>
