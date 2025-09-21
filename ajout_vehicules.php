<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout de véhicule</title>
    <style>
        :root {
            --primary: #cf20b2ff;
            --primary-dark: #3a0ca3;
            --secondary: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --white: #ffffff;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .form-container {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(119, 9, 82, 0.1);
            padding: 30px;
            width: 100%;
            max-width: 600px;
        }
        
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: var(--primary);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        input:focus,
        select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(125, 10, 129, 0.2);
        }
        
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(105, 7, 105, 0.3);
        }
        
        .back-link {
            display: inline-block;
            text-align: center;
            margin-top: 20px;
            padding: 10px 15px;
            background: var(--light-gray);
            color: var(--dark);
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .back-link:hover {
            background: #e2e6ea;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            text-align: center;
            display: none; /* Sera affiché via PHP si nécessaire */
        }
        
        @media (max-width: 480px) {
            body {
                padding: 15px;
            }
            
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1><i class="fas fa-car"></i> Ajouter un véhicule</h1>
        
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $modele = $_POST['modele'];
            $prix = $_POST['prix'];
            $categorie = $_POST['categorie'];
            $image_name = $_FILES['image']['name'];
            $target = 'images/' . $image_name;

            move_uploaded_file($_FILES['image']['tmp_name'], $target);

            $stmt = $pdo->prepare("INSERT INTO voitures (modele, prix, image, categorie) VALUES (?, ?, ?, ?)");
            $stmt->execute([$modele, $prix, $target, $categorie]);

            echo '<div class="success-message" style="display:block;">✅ Véhicule ajouté avec succès.</div>';
        }
        ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="modele">Modèle du véhicule</label>
                <input type="text" id="modele" name="modele" placeholder="Ex: Peugeot 208" required>
            </div>
            
            <div class="form-group">
                <label for="prix">Prix (FCFA)</label>
                <input type="number" id="prix" name="prix" placeholder="Ex: 12000000" required>
            </div>
            
            <div class="form-group">
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Neuf">Neuf</option>
                    <option value="Occasion">Occasion</option>
                    <option value="Électrique">Électrique</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="image">Image du véhicule</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>
            
            <button type="submit" class="btn-submit">Ajouter le véhicule</button>
            <a href="admin.php" class="back-link">Retour à la gestion</a>
        </form>
    </div>
    
    <!-- Ajout de Font Awesome pour les icônes -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>