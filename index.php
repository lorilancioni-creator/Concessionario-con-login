<?php
require_once 'auth.php';
require_login();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionale Concessionaria</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            overflow-x: hidden;
            background: #001f3f;
            min-height: 100vh;
            position: relative;
            color: #fff;
        }

        .logo-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 0;
            pointer-events: none;
        }

        .logo-row {
            display: flex;
            gap: 100px;
            width: max-content; 
            animation: scrollLogos 60s linear infinite;
            opacity: 0.5; 
            align-items: center;
        }

        .logo-row:nth-child(1) { animation-duration: 80s; }
        .logo-row:nth-child(2) { animation-duration: 100s; animation-direction: reverse; }
        .logo-row:nth-child(3) { animation-duration: 120s; }
        .logo-row:nth-child(4) { animation-duration: 90s; animation-direction: reverse; }

        .logo-img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            filter: grayscale(100%) invert(1) brightness(2) contrast(1.2) drop-shadow(0 0 5px rgba(255,255,255,0.2));
            flex-shrink: 0;
        }

        @keyframes scrollLogos {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 31, 63, 0.5), rgba(0, 51, 102, 0.5));
            z-index: 1;
        }

        .container {
            position: relative;
            z-index: 2;
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            text-align: center;
            margin-bottom: 70px;
            text-shadow: 0 5px 15px rgba(0,0,0,0.8); 
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 5px;
            color: #fff;
        }

        .subtitle {
            color: #64b5f6;
            font-size: 1.2rem;
            font-weight: 600;
            letter-spacing: 4px;
            text-transform: uppercase;
            background: rgba(0,0,0,0.3);
            padding: 5px 15px;
            border-radius: 4px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            width: 100%;
        }
        
        /* Classe per centrare e rimpicciolire la card singola (per l'utente normale) */
        .menu-grid.single-card {
            display: flex;
            justify-content: center;
        }

        .menu-grid.single-card .card {
            max-width: 400px; /* Più piccola del max-width normale se fosse da sola */
            width: 100%;
        }

        .card {
            background: rgba(13, 25, 48, 0.85); 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px 30px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid rgba(100, 181, 246, 0.2);
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        }

        .card:hover {
            transform: translateY(-10px);
            border-color: #64b5f6;
            background: rgba(13, 25, 48, 0.95);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6);
        }

        .card-icon {
            font-size: 4rem;
            margin-bottom: 25px;
            display: inline-block;
            text-shadow: 0 0 20px rgba(100, 181, 246, 0.4);
        }

        .card h3 {
            font-size: 1.8rem;
            color: #fff;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .card p {
            color: #b0bec5;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 35px;
            font-weight: 400;
        }

        .card-btn {
            display: inline-block;
            padding: 15px 40px;
            background: linear-gradient(135deg, #2196F3, #1976D2);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4);
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .card-btn:hover {
            background: linear-gradient(135deg, #42A5F5, #2196F3);
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(33, 150, 243, 0.6);
        }

        .user-info {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.5);
            padding: 10px 20px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid rgba(100, 181, 246, 0.3);
            z-index: 10;
        }

        .user-info span {
            font-weight: 500;
            color: #64b5f6;
        }

        .profile-link {
            color: inherit;
            text-decoration: none;
            font-weight: inherit;
            transition: color 0.3s, text-shadow 0.3s;
        }

        .profile-link:hover {
            color: #64b5f6;
            text-shadow: 0 0 10px rgba(100, 181, 246, 0.5);
        }

        .logout-btn {
            color: #ef5350;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 700;
            transition: color 0.3s;
        }

        .logout-btn:hover {
            color: #ffcdd2;
            text-shadow: 0 0 10px rgba(239, 83, 80, 0.5);
        }

        .users-btn {
            color: #64b5f6;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 700;
            transition: color 0.3s;
            margin-right: 15px; /* Spazio dal logout */
        }

        .users-btn:hover {
            color: #bbdefb;
            text-shadow: 0 0 10px rgba(100, 181, 246, 0.5);
        }

        /* Divisore tra bottoni info utente */
        .user-info-divider {
            width: 1px;
            height: 15px;
            background-color: rgba(255,255,255,0.3);
            margin: 0 10px;
        }

        footer {
            margin-top: 50px;
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
            font-weight: 500;
            text-shadow: 0 2px 4px rgba(0,0,0,0.8);
        }

        @media (max-width: 768px) {
            h1 { font-size: 2.5rem; }
            .card { padding: 40px 20px; }
            .logo-img { width: 100px; height: 100px; }
            .logo-row { gap: 50px; }
        }
    </style>
</head>
<body>
    <!-- Sfondo animato con i loghi delle marche auto -->
    <div class="logo-background">
        <!-- Prima riga di loghi che scorre da sinistra a destra -->
        <div class="logo-row">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/ferrari.png" class="logo-img" alt="Ferrari">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/bmw.png" class="logo-img" alt="BMW">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mercedes-benz.png" class="logo-img" alt="Mercedes">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/audi.png" class="logo-img" alt="Audi">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/porsche.png" class="logo-img" alt="Porsche">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/tesla.png" class="logo-img" alt="Tesla">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/bentley.png" class="logo-img" alt="Bentley">
            <!-- Duplico i loghi per creare l'effetto loop infinito -->
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/ferrari.png" class="logo-img" alt="Ferrari">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/bmw.png" class="logo-img" alt="BMW">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mercedes-benz.png" class="logo-img" alt="Mercedes">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/audi.png" class="logo-img" alt="Audi">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/porsche.png" class="logo-img" alt="Porsche">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/tesla.png" class="logo-img" alt="Tesla">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/bentley.png" class="logo-img" alt="Bentley">
        </div>
        
        <!-- Seconda riga che scorre al contrario -->
        <div class="logo-row">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/alfa-romeo.png" class="logo-img" alt="Alfa Romeo">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/volkswagen.png" class="logo-img" alt="Volkswagen">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/ford.png" class="logo-img" alt="Ford">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/jaguar.png" class="logo-img" alt="Jaguar">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/maserati.png" class="logo-img" alt="Maserati">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/aston-martin.png" class="logo-img" alt="Aston Martin">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/land-rover.png" class="logo-img" alt="Land Rover">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/alfa-romeo.png" class="logo-img" alt="Alfa Romeo">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/volkswagen.png" class="logo-img" alt="Volkswagen">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/ford.png" class="logo-img" alt="Ford">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/jaguar.png" class="logo-img" alt="Jaguar">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/maserati.png" class="logo-img" alt="Maserati">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/aston-martin.png" class="logo-img" alt="Aston Martin">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/land-rover.png" class="logo-img" alt="Land Rover">
        </div>

        <!-- Terza riga -->
        <div class="logo-row">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/toyota.png" class="logo-img" alt="Toyota">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mazda.png" class="logo-img" alt="Mazda">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/nissan.png" class="logo-img" alt="Nissan">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/jeep.png" class="logo-img" alt="Jeep">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/volvo.png" class="logo-img" alt="Volvo">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/hyundai.png" class="logo-img" alt="Hyundai">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/lexus.png" class="logo-img" alt="Lexus">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/toyota.png" class="logo-img" alt="Toyota">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mazda.png" class="logo-img" alt="Mazda">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/nissan.png" class="logo-img" alt="Nissan">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/jeep.png" class="logo-img" alt="Jeep">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/volvo.png" class="logo-img" alt="Volvo">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/hyundai.png" class="logo-img" alt="Hyundai">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/lexus.png" class="logo-img" alt="Lexus">
        </div>

        <!-- Quarta riga -->
        <div class="logo-row">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/chevrolet.png" class="logo-img" alt="Chevrolet">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/peugeot.png" class="logo-img" alt="Peugeot">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/renault.png" class="logo-img" alt="Renault">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/honda.png" class="logo-img" alt="Honda">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/fiat.png" class="logo-img" alt="Fiat">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/kia.png" class="logo-img" alt="Kia">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mini.png" class="logo-img" alt="Mini">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/chevrolet.png" class="logo-img" alt="Chevrolet">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/peugeot.png" class="logo-img" alt="Peugeot">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/renault.png" class="logo-img" alt="Renault">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/honda.png" class="logo-img" alt="Honda">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/fiat.png" class="logo-img" alt="Fiat">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/kia.png" class="logo-img" alt="Kia">
            <img src="https://raw.githubusercontent.com/filippofilip95/car-logos-dataset/master/logos/optimized/mini.png" class="logo-img" alt="Mini">
        </div>
    </div>

    <!-- Overlay semitrasparente sopra i loghi -->
    <div class="overlay"></div>

    <!-- Contenuto principale della pagina -->
    <div class="user-info">
        <span>Benvenuto, <a href="cambia_password.php" class="profile-link" title="Clicca qui per cambiare la tua password"><?= htmlspecialchars($_SESSION['username']) ?></a>! (<?= htmlspecialchars($_SESSION['user_role']) ?>)</span>
        <?php if (is_admin()): ?>
            <div class="user-info-divider"></div>
            <a href="utenti_index.php" class="users-btn">Lista Utenti</a>
        <?php endif; ?>
        <div class="user-info-divider"></div>
        <a href="logout.php" class="logout-btn">Esci</a>
    </div>

    <div class="container">
        <header>
            <h1>CONCESSIONARIA</h1>
            <p class="subtitle">Gestionale Auto & Clienti</p>
        </header>

        <!-- Griglia con le 3 card del menu principale. Se è normale ne mostriamo una rimpicciolita -->
        <div class="menu-grid <?= is_admin() ? '' : 'single-card' ?>">
            <!-- Card per gestire le auto -->
            <div class="card">
                <span class="card-icon">🚗</span>
                <h3>Automobili</h3>
                <p>Gestione parco auto, disponibilità e caratteristiche tecniche dei veicoli in tempo reale.</p>
                <a href="auto_index.php" class="card-btn"><?= is_admin() ? 'Gestisci' : 'Scopri' ?></a>
            </div>

            <?php if (is_admin()): ?>
            <!-- Card per gestire i clienti -->
            <div class="card">
                <span class="card-icon">👥</span>
                <h3>Clienti</h3>
                <p>Anagrafica completa, storico acquisti e gestione relazioni con privati e aziende.</p>
                <a href="clienti_index.php" class="card-btn">Gestisci</a>
            </div>

            <!-- Card per gestire le vendite -->
            <div class="card">
                <span class="card-icon">📋</span>
                <h3>Vendite</h3>
                <p>Creazione contratti, preventivi finanziari e monitoraggio delle performance.</p>
                <a href="vendite_index.php" class="card-btn">Gestisci</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>