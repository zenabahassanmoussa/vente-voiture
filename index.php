<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZINA AutoMarket - Accueil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #47006b;
            --primary-light: #5a1a8a;
            --secondary: #e9adea;
            --dark: #222;
            --light: #f8f9fa;
            --white: #ffffff;
            --gray: #aaa;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            margin: 0;
            background: url('ingmar-E_PKxMtARbw-unsplash.jpg') center/cover fixed;
            color: #333;
            line-height: 1.6;
        }
        
        header {
            background: var(--primary);
            color: var(--white);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--white);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .logo i {
            color: var(--secondary);
        }
        
        nav ul {
            list-style: none;
            display: flex;
            gap: 1.5rem;
        }
        
        nav ul li a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
            padding: 0.5rem 0;
            position: relative;
        }
        
        nav ul li a:hover {
            color: var(--secondary);
        }
        
        nav ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: width 0.3s;
        }
        
        nav ul li a:hover::after {
            width: 100%;
        }
        
        .hero {
            position: relative;
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--white);
            text-align: center;
            padding: 0 20px;
            background-color: rgba(0,0,0,0.5);
            background-blend-mode: overlay;
        }
        
        .hero-content {
            max-width: 800px;
            animation: fadeIn 1s ease-out;
        }
        
        .hero h2 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.8);
        }
        
        .hero p {
            font-size: clamp(1rem, 2vw, 1.3rem);
            margin-bottom: 2rem;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.8);
        }
        
        .btn {
            padding: 0.8rem 2rem;
            border: none;
            background: var(--primary);
            color: var(--white);
            font-weight: bold;
            font-size: 1rem;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn:hover {
            background: var(--primary-light);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .featured {
            padding: 4rem 2rem;
            background-color: rgba(255,255,255,0.9);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            font-size: 2rem;
            color: var(--primary);
        }
        
        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .vehicle-card {
            background: var(--white);
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .vehicle-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        }
        
        .vehicle-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .vehicle-info {
            padding: 1.5rem;
        }
        
        .vehicle-make {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }
        
        .vehicle-model {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .vehicle-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 1rem;
        }
        
        .vehicle-features {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 1.5rem;
        }
        
        .feature {
            background: var(--light);
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        
        .vehicle-actions {
            display: flex;
            gap: 10px;
        }
        
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }
        
        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }
        
        footer {
            background: var(--dark);
            color: var(--gray);
            text-align: center;
            padding: 2rem;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            text-align: left;
        }
        
        .footer-column h3 {
            color: var(--white);
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }
        
        .footer-column ul {
            list-style: none;
        }
        
        .footer-column ul li {
            margin-bottom: 0.5rem;
        }
        
        .footer-column ul li a {
            color: var(--gray);
            text-decoration: none;
            transition: 0.3s;
        }
        
        .footer-column ul li a:hover {
            color: var(--secondary);
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .social-links a {
            color: var(--white);
            font-size: 1.5rem;
            transition: 0.3s;
        }
        
        .social-links a:hover {
            color: var(--secondary);
        }
        
        .copyright {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 1rem;
            }
            
            nav ul {
                margin-top: 1rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero {
                height: auto;
                padding: 5rem 1rem;
            }
            
            .vehicles-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <i class="fas fa-car"></i>
            <span>ZINA AutoMarket</span>
        </div>
        <nav>
            <ul>
                <?php if (isset($_SESSION['client_id'])): ?>
                    <li><a href="catalogue.php">Catalogue</a></li>
                    <li><a href="client.html">Espace client</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="logout.php">Déconnexion</a></li>
                <?php else: ?>
                    <li><a href="#" onclick="alert('Vous devez vous connecter d'abord.'); return false;">Catalogue</a></li>
                    <li><a href="#" onclick="alert('Vous devez vous connecter d'abord.'); return false;">Espace client</a></li>
                    <li><a href="#" onclick="alert('Vous devez vous connecter d'abord.'); return false;">Admin</a></li>
                    <li><a href="#" onclick="alert('Vous devez vous connecter d'abord.'); return false;">Contact</a></li>
                    <li><a href="inscription.php">Inscription</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>Bienvenue chez ZINA AutoMarket</h2>
                <p>Découvrez nos véhicules neufs et d'occasion à prix imbattables et bénéficiez d'une expérience d'achat exceptionnelle.</p>
                <button class="btn" onclick="retourHandler()">Explorer notre catalogue</button>
            </div>
        </section>
        
        <section class="featured">
            <h2 class="section-title">Véhicules en vedette</h2>
            <div class="vehicles-grid">

            <div class="vehicle-card">
                    <img src="kiyaocca.jpeg" alt="Peugeot 208" class="vehicle-image">
                    <div class="vehicle-info">
                        <div class="vehicle-make">Peugeot</div>
                        <div class="vehicle-model">208 GT Line</div>
                        <div class="vehicle-price">12 500 000 FCFA</div>
                        <div class="vehicle-features">
                            <span class="feature">Neuf</span>
                            <span class="feature">Essence</span>
                            <span class="feature">5 portes</span>
                        </div>
                        <div class="vehicle-actions">
                            <a href="#" class="btn btn-small" onclick="retourHandler()">Voir détails</a>
                            <a href="#" class="btn btn-small btn-outline">Contacter</a>
                        </div>
                    </div>
                </div>
                
                <div class="vehicle-card">
                    <img src="kiyaoccatio.jpeg" alt="Toyota RAV4" class="vehicle-image">
                    <div class="vehicle-info">
                        <div class="vehicle-make">Toyota</div>
                        <div class="vehicle-model">RAV4 Hybrid</div>
                        <div class="vehicle-price">25 900 000 FCFA</div>
                        <div class="vehicle-features">
                            <span class="feature">Neuf</span>
                            <span class="feature">Hybride</span>
                            <span class="feature">SUV</span>
                        </div>
                        <div class="vehicle-actions">
                            <a href="#" class="btn btn-small" onclick="retourHandler()">Voir détails</a>
                            <a href="#" class="btn btn-small btn-outline">Contacter</a>
                        </div>
                    </div>
                </div>
                
                <div class="vehicle-card">
                    <img src="2.jpeg" alt="BMW Série 3" class="vehicle-image">
                    <div class="vehicle-info">
                        <div class="vehicle-make">BMW</div>
                        <div class="vehicle-model">Série 3 2019</div>
                        <div class="vehicle-price">18 750 000 FCFA</div>
                        <div class="vehicle-features">
                            <span class="feature">Occasion</span>
                            <span class="feature">Diesel</span>
                            <span class="feature">35 000 km</span>
                        </div>
                        <div class="vehicle-actions">
                            <a href="#" class="btn btn-small" onclick="retourHandler()">Voir détails</a>
                            <a href="#" class="btn btn-small btn-outline">Contacter</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>ZINA AutoMarket</h3>
                <p>Votre concessionnaire automobile de confiance pour des véhicules neufs et d'occasion.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-column">
                
                
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <ul>
                    <li><i class="fas fa-map-marker-alt"></i> Ndjamena, Tchad</li>
                    <li><i class="fas fa-phone"></i> +235 90002000</li>
                    <li><i class="fas fa-envelope"></i> contact@zinaautomarket.com</li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            <p>&copy; <?= date("Y") ?> ZINA AutoMarket. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        function retourHandler() {
            const isLoggedIn = <?= isset($_SESSION['client_id']) ? 'true' : 'false' ?>;
            if (!isLoggedIn) {
                alert("Inscrivez-vous ou connectez-vous d'abord !");
                window.location.href = 'inscription.php';
            } else {
                window.location.href = 'catalogue.php';
            }
        }
    </script>
</body>
</html>