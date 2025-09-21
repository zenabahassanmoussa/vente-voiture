<?php
session_start();
require 'config.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: client.html');
    exit;
}

$client_id = $_SESSION['client_id'];
$voiture_id = $_GET['id'] ?? null;

if ($voiture_id) {
    // Enregistrement de l'achat
    $stmt = $conn->prepare("INSERT INTO achats (client_id, voiture_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $client_id, $voiture_id);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Achat effectué avec succès !'); window.location='mes_achats.php';</script>";
} else {
    echo "Erreur : identifiant véhicule manquant.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Espace Client - Zinat AutoMarket</title>
  <a href="n.html">🔙 Retour au tableau de bord</a>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background-color: #f7f7f7;
      
    }

    h1, h2 {
      color: #007bff;
      text-align: center;
      
    }

    .cars-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .car-card {
      background-image: white;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      text-align: center;
      
    }

    .car-card img {
      max-width: 100%;
      height: 150px;
      border-radius: 8px;
      object-fit: cover;
      
    }

    .car-card h3 {
      margin: 10px 0 5px;
      font-size: 1.2rem;
    }

    .car-card p {
      margin: 0;
    }

    .car-card button {
      margin-top: 10px;
      padding: 10px 20px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .car-card button:hover {
      background-color: #218838;
    }

    /* Formulaire de message */
    .contact-form {
      margin-top: 50px;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
      
    }

    .contact-form input, .contact-form textarea {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      
    }

    .contact-form button {
      margin-top: 15px;
      background-color: #007bff;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      
    }

    .contact-form button:hover {
      background-color: #0056b3;
    }
    img {
  transition: transform 0.4s ease;
}

img:hover {
  transform: scale(1.5); /* agrandit l’image */
}
  </style>
</head>

<body>

<h1>Bienvenue chez Zinat AutoMarket</h1>
<h2>Nos véhicules disponibles à l'achat</h2>

<div class="cars-grid">
  <!-- Exemple voiture -->
  <!-- Répéter pour 20 voitures -->
  <div class="car-card">
    <img src="77.jpeg" alt="Voiture 1">
    <h3>Peugeot 208 - Neuve</h3>
    <p>Prix : 17 000 000 fcfa</p>
    <button onclick="acheter('Peugeot 208')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="55.jpeg" alt="Voiture 2">
    <h3>Tesla Model 3 - Électrique</h3>
    <p>Prix : 39 000 000 fcfa</p>
    <button onclick="acheter('Tesla Model 3')">Acheter</button>
  </div>

  <!-- Ajoute ici 18+ autres voitures -->
  <!-- Tu peux dupliquer ce bloc et changer modèle/prix/image -->
  <!-- Je t’ajoute quelques autres pour exemple -->
  <div class="car-card">
    <img src="4elec.jpeg" alt="BMW Série 3">
    <h3>BMW Série 3 - Occasion</h3>
    <p>Prix : 18 900 000 fcfa</p>
    <button onclick="acheter('BMW Série 3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="77.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="555.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>

  <!-- Ajoute encore d'autres ici pour atteindre 20+ voitures -->
   <div class="car-card">
    <img src="3333.jpeg" alt="BMW Série 3">
    <h3>BMW Série 3 - Occasion</h3>
    <p>Prix : 18 900 000 fcfa</p>
    <button onclick="acheter('BMW Série 3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="14elec.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="13.elec.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
  <div class="car-card">
    <img src="22.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="kiyaoccatio.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
  <div class="car-card">
    <img src="lam7.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="lam12.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
   <div class="car-card">
    <img src="oca10.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
  <div class="car-card">
    <img src="occ6.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="Sans titre.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
   <div class="car-card">
    <img src="u3.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
  <div class="car-card">
    <img src="77.jpeg" alt="Audi A3">
    <h3>Audi A3 - Neuve</h3>
    <p>Prix : 28 000000 fcfa</p>
    <button onclick="acheter('Audi A3')">Acheter</button>
  </div>

  <div class="car-card">
    <img src="9.jpeg" alt="Nissan Leaf">
    <h3>Nissan Leaf - Électrique</h3>
    <p>Prix : 25 000 000 fcfa</p>
    <button onclick="acheter('Nissan Leaf')">Acheter</button>
  </div>
</div>
<a href="demand.php">contact l'Administration</a>

<!-- Formulaire de contact -->
<div class="contact-form">
  <h2>Envoyer un message au vendeur</h2>
  <form onsubmit="envoyerMessage(event)">
    <input type="text" placeholder="Votre nom" required />
    <input type="email" placeholder="Votre email" required />
    <textarea placeholder="Votre message..." rows="5" required></textarea>
    <button type="submit">Envoyer</button>
  </form>
</div>

<script>
function acheter(modele) {
  alert("Merci pour votre intérêt ! Vous avez choisi : " + modele + "\nUn conseiller vous contactera bientôt.");
}

function envoyerMessage(e) {
  e.preventDefault();
  alert("Votre message a bien été envoyé ! Merci.");
  e.target.reset(); // Réinitialiser le formulaire
}
</script>

</body>
</html>

<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <a href="client.html">envoi</a>
    <meta charset="UTF-8">
    <title>Demande d'information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        form {
            max-width: 500px;
            margin: auto;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }

        button {
            padding: 10px 20px;
            background-color: #0b79d0;
            color: white;
            border: none;
            cursor: pointer;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
  



</body>
</html>

