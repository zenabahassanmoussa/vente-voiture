<?php
session_start();
if (!isset($_SESSION['client_id'])) {
    header("Location: login.php"); // redirige vers la page de connexion
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Contact AutoMarket</title>
</head>
<body>
  <h2>Contactez-nous</h2>
  <form action="envoyer_message.php" method="POST">
    <textarea name="message" rows="5" cols="50" placeholder="Votre message" required></textarea><br>
    <button type="submit">Envoyer</button>
  </form>
</body>
</html>
