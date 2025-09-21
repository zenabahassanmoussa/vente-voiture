<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=ZINAT_automarket;charset=utf8', 'zeynab', 'zenaba2004');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP,
        type VARCHAR(20) DEFAULT 'message'
    )");
    
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>