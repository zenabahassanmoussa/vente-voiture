<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Catalogue AutoMarket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f2f2f2;
    }
    header {
      background: #750e94;
      color: white;
      padding: 20px;
      text-align: center;
    }
    .filtres {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 20px;
    }
    .filtres button {
      padding: 10px 20px;
      border: none;
      background: #555;
      color: white;
      border-radius: 5px;
      cursor: pointer;
    }
    .filtres button.active {
      background: #007bff;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      overflow: hidden;
      transition: transform 0.2s;
    }
    .card:hover {
      transform: scale(1.03);
    }
    .card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
    }
    .card-content {
      padding: 10px;
    }
    .card-content h3 {
      margin: 0 0 5px;
    }
    .card-content p {
      margin: 5px 0;
    }
    
  </style>
</head>
<a href="n.html">🔙Retour</a>
<body>

<header>
  <h1>Catalogue de Voitures - AutoMarket</h1>
</header>

<div class="filtres">
  <button class="filter-btn active" data-filter="all">Tous</button>
  <button class="filter-btn" data-filter="neuf">Neuf</button>
  <button class="filter-btn" data-filter="occasion">Occasion</button>
  <button class="filter-btn" data-filter="electrique">Électrique</button>
</div>

<div class="grid" id="vehicleGrid"></div>

<script>
const vehicles = <?php echo file_get_contents('includes/vehicles.json'); ?>;

function afficherVehicules(filtre) {
  const grid = document.getElementById("vehicleGrid");
  grid.innerHTML = "";
  const liste = filtre === "all" ? vehicles : vehicles.filter(v => v.categorie === filtre);
  liste.forEach(v => {
    const card = document.createElement("div");
    card.className = "card";
    card.innerHTML = `
      <img src="${v.image}" alt="${v.marque} ${v.modele}">
      <div class="card-content">
        <h3>${v.marque} ${v.modele}</h3>
        <p>Prix : ${v.prix} fcfa</p>
        <p>Catégorie : ${v.categorie}</p>
      </div>`;
    grid.appendChild(card);
  });
}

document.addEventListener("DOMContentLoaded", () => {
  afficherVehicules("all");
  const boutons = document.querySelectorAll(".filter-btn");
  boutons.forEach(btn => {
    btn.addEventListener("click", () => {
      boutons.forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      afficherVehicules(btn.dataset.filter);
    });
  });
});
</script>

</body>
</html>
