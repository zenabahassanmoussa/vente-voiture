<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $modele = $_POST['modele'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    
    if (!empty($modele) && !empty($prix) && !empty($nom) && !empty($email) && !empty($telephone)) {
        try {
            // Enregistrer comme un message
            $message = "Demande d'achat pour: $modele\nPrix: $prix\nTéléphone: $telephone";
            
            $stmt = $pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $message]);
            
            echo "success";
        } catch (PDOException $e) {
            http_response_code(500);
            echo "Erreur lors de l'enregistrement: " . $e->getMessage();
        }
    } else {
        http_response_code(400);
        echo "Toutes les informations requises n'ont pas été fournies";
    }
} else {
    http_response_code(405);
    echo "Méthode non autorisée";
}
?>