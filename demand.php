<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" conte0000000000000000nt="width=device-width, initial-scale=1.0">
    <title>Contact - Zinat AutoMarket</title>
    <style>
        :root {
            --primary: #d10fc1ff;
            --secondary: #870099ff;
            --accent: #ff6b00;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #28a745;
            --error: #dc3545;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: var(--dark);
            background-color: #f5f7fa;
            padding: 0;
            margin: 0;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .back-link {
            display: inline-block;
            margin: 20px 0;
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: var(--secondary);
            transform: translateX(-3px);
        }
        
        .contact-container {
            display: flex;
            flex-direction: column;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .contact-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .contact-header h2 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .contact-header p {
            opacity: 0.9;
        }
        
        .contact-form {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5ee;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.2);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px 25px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        
        .alert-error {
            background-color: rgba(220, 53, 69, 0.1);
            color: var(--error);
            border-left: 4px solid var(--error);
        }
        
        @media (min-width: 768px) {
            .contact-container {
                flex-direction: row;
            }
            
            .contact-header {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            
            .contact-form {
                flex: 1.5;
            }
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .contact-container {
            animation: fadeIn 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="client.html" class="back-link">← Retour à l'espace client</a>
        
        <div class="contact-container">
            <div class="contact-header">
                <h2>Contactez-nous</h2>
                <p>Une question ? Une demande spéciale ? Notre équipe vous répond sous 24h.</p>
            </div>
            
            <div class="contact-form">
                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $nom = $_POST['nom'];
                    $email = $_POST['email'];
                    $message = $_POST['message'];

                    if ($nom && $email && $message) {
                        $stmt = $pdo->prepare("INSERT INTO messages (nom, email, message) VALUES (?, ?, ?)");
                        $stmt->execute([$nom, $email, $message]);
                        echo '<div class="alert alert-success">📩 Message envoyé avec succès ! Nous vous contacterons bientôt.</div>';
                    } else {
                        echo '<div class="alert alert-error">❌ Veuillez remplir tous les champs correctement.</div>';
                    }
                }
                ?>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="nom">Votre nom complet</label>
                        <input type="text" id="nom" name="nom" class="form-control" placeholder="Jean Dupont" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Votre email</label>
                        <input type="email" id="email" name="email" class="form-control" placeholder="jean.dupont@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Votre message</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Décrivez votre demande en détail..." required></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Envoyer la demande</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>