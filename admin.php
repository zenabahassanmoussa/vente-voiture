<?php
include 'config.php';

// Suppression de véhicule si paramètre GET "supprimer" est présent
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $stmt = $pdo->prepare("DELETE FROM voitures WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

// Récupération des véhicules
$voitures = $pdo->query("SELECT * FROM voitures ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Gestion des Véhicules | Zinat AutoMarket</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary: #ca3e95ff;
      --secondary: #5c1858ff;
      --dark: #1a1a2e;
      --light: #f8f9fa;
      --danger: #9e1744ff;
      --success: #2a9d8f;
      --card-bg: #16213e;
      --text-light: #e6e6e6;
      --text-dark: #333;
    }
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    body {
      background: linear-gradient(135deg, var(--dark), #0f3460);
      color: var(--text-light);
      min-height: 100vh;
      padding: 20px;
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .admin-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .admin-header h1 {
      color: var(--text-light);
      font-size: 2rem;
      background: linear-gradient(to right, var(--primary), var(--secondary));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    
    .back-link {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 15px;
      background: rgba(255,255,255,0.1);
      color: var(--text-light);
      text-decoration: none;
      border-radius: 8px;
      transition: all 0.3s ease;
    }
    
    .back-link:hover {
      background: rgba(255,255,255,0.2);
      transform: translateX(-3px);
    }
    
    .action-buttons {
      margin-bottom: 30px;
      display: flex;
      gap: 15px;
    }
    
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 20px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--secondary));
      color: white;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
    }
    
    .btn-danger {
      background: var(--danger);
      color: white;
    }
    
    .btn-danger:hover {
      background: #d62839;
      transform: translateY(-2px);
    }
    
    .vehicles-table {
      width: 100%;
      border-collapse: collapse;
      background: var(--card-bg);
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .vehicles-table th {
      background: rgba(0, 0, 0, 0.3);
      padding: 15px;
      text-align: left;
      color: var(--text-light);
      font-weight: 600;
    }
    
    .vehicles-table td {
      padding: 12px 15px;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    
    .vehicles-table tr:last-child td {
      border-bottom: none;
    }
    
    .vehicles-table tr:hover {
      background: rgba(255,255,255,0.03);
    }
    
    .vehicle-img {
      width: 100px;
      height: 60px;
      object-fit: cover;
      border-radius: 4px;
      transition: transform 0.3s ease;
    }
    
    .vehicle-img:hover {
      transform: scale(1.5);
    }
    
    .price-tag {
      font-weight: bold;
      color: var(--success);
    }
    
    .actions-cell {
      display: flex;
      gap: 10px;
    }
    
    .empty-state {
      text-align: center;
      padding: 50px 20px;
      color: var(--text-light);
      background: var(--card-bg);
      border-radius: 10px;
    }
    
    .empty-state i {
      font-size: 50px;
      margin-bottom: 20px;
      color: rgba(255,255,255,0.2);
    }
    
    @media (max-width: 768px) {
      .vehicles-table {
        display: block;
        overflow-x: auto;
      }
      
      .admin-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }
      
      .action-buttons {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="admin-header">
      <h1><i class="fas fa-car"></i> Gestion des Véhicules</h1>
      <a href="admin.html" class="back-link">
        <i class="fas fa-arrow-left"></i> Espace Admin
      </a>
    </div>
    
    <div class="action-buttons">
      <a href="ajout_vehicules.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter un véhicule
      </a>
    </div>
    
    <?php if (empty($voitures)): ?>
      <div class="empty-state">
        <i class="fas fa-car-crash"></i>
        <h3>Aucun véhicule enregistré</h3>
        <p>Commencez par ajouter votre premier véhicule</p>
      </div>
    <?php else: ?>
      <table class="vehicles-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Modèle</th>
            <th>Prix</th>
            <th>Catégorie</th>
            <th>Image</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($voitures as $v): ?>
          <tr>
            <td><?= $v['id'] ?></td>
            <td><?= htmlspecialchars($v['modele']) ?></td>
            <td class="price-tag"><?= number_format($v['prix'], 0, ',', ' ') ?> FCFA</td>
            <td><?= $v['categorie'] ?></td>
            <td>
              <img src="<?= $v['image'] ?>" alt="<?= htmlspecialchars($v['modele']) ?>" class="vehicle-img">
            </td>
            <td class="actions-cell">
              <a href="admin.php?supprimer=<?= $v['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')">
                <i class="fas fa-trash-alt"></i> Supprimer
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <script>
    // Confirmation avant suppression
    document.querySelectorAll('.btn-danger').forEach(btn => {
      btn.addEventListener('click', (e) => {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')) {
          e.preventDefault();
        }
      });
    });
  </script>
</body>
</html>