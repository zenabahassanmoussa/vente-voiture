<?php
include 'config.php';
$messages = $pdo->query("SELECT * FROM messages ORDER BY date_envoi DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages Clients - Zinat AutoMarket</title>
    <style>
        :root {
            --primary: #aa145fff;
            --secondary: #e276c2ff;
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
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-gray);
        }
        
        .header h2 {
            color: var(--primary);
            font-size: 28px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            color: var(--primary);
            font-weight: 600;
            padding: 8px 15px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            background-color: rgba(67, 97, 238, 0.1);
            transform: translateX(-3px);
        }
        
        .message-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .message-card {
            background: var(--white);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 4px solid var(--primary);
        }
        
        .message-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .message-header {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed var(--light-gray);
            align-items: center;
        }
        
        .sender-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }
        
        .message-sender {
            font-weight: 600;
            color: var(--primary);
            min-width: 120px;
        }
        
        .contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }
        
        .message-email, .message-phone {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--gray);
            font-size: 14px;
        }
        
        .message-date {
            margin-left: auto;
            color: var(--gray);
            font-size: 13px;
            min-width: 120px;
            text-align: right;
        }
        
        .message-content {
            margin-bottom: 15px;
            color: var(--dark);
            line-height: 1.7;
            white-space: pre-line;
        }
        
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            color: var(--gray);
        }
        
        .empty-state i {
            font-size: 50px;
            margin-bottom: 20px;
            color: var(--light-gray);
        }
        
        @media (max-width: 768px) {
            .message-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .sender-info, .contact-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 5px;
            }
            
            .message-date {
                margin-left: 0;
                text-align: left;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h2><i class="fas fa-envelope-open-text"></i> Messages clients</h2>
            <a href="client.html" class="back-link">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
        </div>
        
        <?php if (empty($messages)): ?>
            <div class="empty-state">
                <i class="far fa-envelope"></i>
                <h3>Aucun message pour le moment</h3>
                <p>Les messages envoyés par les clients apparaîtront ici.</p>
            </div>
        <?php else: ?>
            <div class="message-container">
                <?php foreach ($messages as $msg): 
                    // Extraire le numéro de téléphone si présent dans le message
                    $phone = '';
                    if (preg_match('/Téléphone:\s*([^\n]+)/', $msg['message'], $matches)) {
                        $phone = $matches[1];
                    }
                ?>
                    <div class="message-card">
                        <div class="message-header">
                            <div class="sender-info">
                                <div class="message-sender">
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($msg['nom']) ?>
                                </div>
                                <?php if (!empty($msg['email'])): ?>
                                <div class="message-email">
                                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($msg['email']) ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($phone)): ?>
                                <div class="message-phone">
                                    <i class="fas fa-phone"></i> <?= htmlspecialchars($phone) ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="message-date">
                                <i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($msg['date_envoi'])) ?>
                            </div>
                        </div>
                        <div class="message-content">
                            <?= htmlspecialchars($msg['message']) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>