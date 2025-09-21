<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: client.html");
    exit();
}

$stmt = $pdo->query("
    SELECT a.id, a.date_achat, c.nom AS client, v.marque, v.modele
    FROM achats a
    JOIN clients c ON a.client_id = c.id
    JOIN voitures v ON a.voiture_id = v.id
    ORDER BY a.date_achat DESC
");
$achats = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Achats reçus</title>
</head>
<body>
    <h2>Commandes reçues</h2>
    <table border="1">
        <tr>
            <th>Date</th>
            <th>Client</th>
            <th>Voiture</th>
        </tr>
        <?php foreach ($achats as $achat): ?>
        <tr>
            <td><?= $achat['date_achat'] ?></td>
            <td><?= htmlspecialchars($achat['client']) ?></td>
            <td><?= htmlspecialchars($achat['marque']) . " " . htmlspecialchars($achat['modele']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
