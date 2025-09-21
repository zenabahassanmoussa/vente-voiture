<?php
session_start();
require_once 'config.php'; // connexion à MySQL

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
        $_SESSION['admin_id'] = $admin['id'];
        header("Location: admin.php");
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion Admin</title>
</head>
<body>
  <h2>Connexion Administrateur</h2>
  <?php if (!empty($erreur)) echo "<p style='color:red;'>$erreur</p>"; ?>
  <form method="POST">
      <input type="email" name="email" placeholder="Email" required><br>
      <input type="password" name="mot_de_passe" placeholder="Mot de passe" required><br>
      <button type="submit">Se connecter</button>
  </form>
</body>
</html>
