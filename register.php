<?php
require_once 'db.php';
require_once 'auth.php';

// Se l'utente è già loggato, va alla dashboard
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$errore = "";
$successo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    if (!empty($username) && !empty($password) && !empty($password_confirm)) {
        if ($password !== $password_confirm) {
            $errore = "Le password non coincidono.";
        } else {
            $val_result = valida_password($password);
            if ($val_result !== true) {
                $errore = $val_result;
            } else {
                global $db;
                if ($db->RegistraUtente($username, $password)) {
                    header("Location: login.php?registered=1");
                    exit;
                } else {
                    $errore = "Username già in uso o errore del sistema.";
                }
            }
        }
    } else {
        $errore = "Compila tutti i campi.";
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione - Concessionaria</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; overflow-x: hidden; background: #001f3f; min-height: 100vh; position: relative; color: #fff; }
        
        .logo-background { position: fixed; top: 0; left: 0; width: 100%; height: 100%; overflow: hidden; z-index: 0; display: flex; flex-direction: column; justify-content: space-between; padding: 10px 0; pointer-events: none; }
        .logo-row { display: flex; gap: 100px; width: max-content; animation: scrollLogos 60s linear infinite; opacity: 0.5; align-items: center; }
        .logo-row:nth-child(1) { animation-duration: 80s; }
        .logo-row:nth-child(2) { animation-duration: 100s; animation-direction: reverse; }
        .logo-img { width: 150px; height: 150px; object-fit: contain; filter: grayscale(100%) invert(1) brightness(2) contrast(1.2) drop-shadow(0 0 5px rgba(255,255,255,0.2)); flex-shrink: 0; }
        @keyframes scrollLogos { 0% { transform: translateX(0); } 100% { transform: translateX(-50%); } }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(0, 31, 63, 0.5), rgba(0, 51, 102, 0.5)); z-index: 1; }
        
        .container { position: relative; z-index: 2; max-width: 500px; margin: 0 auto; padding: 80px 20px; display: flex; flex-direction: column; align-items: center; }
        header { text-align: center; margin-bottom: 40px; text-shadow: 0 5px 15px rgba(0,0,0,0.8); }
        h1 { font-size: 2.5rem; font-weight: 800; letter-spacing: 2px; margin-bottom: 5px; color: #fff; }
        .subtitle { color: #64b5f6; font-size: 1rem; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; background: rgba(0,0,0,0.3); padding: 5px 15px; border-radius: 4px; }
        
        .card { background: rgba(13, 25, 48, 0.85); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 20px; padding: 40px 30px; border: 1px solid rgba(100, 181, 246, 0.2); width: 100%; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4); }
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; color: #b0bec5; font-weight: 600; }
        .form-group input { width: 100%; padding: 12px 15px; padding-right: 45px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.3); color: #fff; font-size: 1rem; font-family: 'Montserrat', sans-serif; transition: all 0.3s; }
        .form-group input:focus { outline: none; border-color: #64b5f6; background: rgba(0,0,0,0.5); }
        
        .toggle-pwd { position: absolute; right: 15px; top: 40px; cursor: pointer; color: #64b5f6; font-size: 1.2rem; user-select: none; }
        
        .card-btn { display: block; width: 100%; text-align: center; padding: 15px; margin-top: 30px; background: linear-gradient(135deg, #2196F3, #1976D2); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4); letter-spacing: 1px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'Montserrat', sans-serif;}
        .card-btn:hover { background: linear-gradient(135deg, #42A5F5, #2196F3); transform: scale(1.02); box-shadow: 0 6px 20px rgba(33, 150, 243, 0.6); }
        
        .error { background: rgba(244, 67, 54, 0.2); border: 1px solid #f44336; color: #ffcdd2; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600;}
        .success { background: rgba(76, 175, 80, 0.2); border: 1px solid #4CAF50; color: #C8E6C9; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600;}
        .links { margin-top: 20px; text-align: center; font-size: 0.9rem; }
        .links a { color: #64b5f6; text-decoration: none; transition: color 0.3s; }
        .links a:hover { color: #bbdefb; }

        /* Password Validation Menu */
        .pwd-validation { background: rgba(0,0,0,0.4); border-radius: 8px; padding: 15px; margin-top: -10px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.1); display: none; }
        .pwd-validation p { margin-bottom: 10px; font-weight: 600; color: #b0bec5; font-size: 0.9rem; }
        .pwd-validation ul { list-style: none; padding-left: 0; }
        .pwd-validation li { margin-bottom: 5px; font-size: 0.85rem; color: #ffcdd2; display: flex; align-items: center; }
        .pwd-validation li::before { content: '❌'; margin-right: 8px; font-size: 0.9rem; }
        .pwd-validation li.valid { color: #C8E6C9; transition: color 0.3s; }
        .pwd-validation li.valid::before { content: '✅'; }
    </style>
</head>
<body>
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
    <div class="overlay"></div>

    <div class="container">
        <header>
            <h1>REGISTRATI</h1>
            <p class="subtitle">Crea Nuovo Account</p>
        </header>

        <div class="card">
            <?php if(!empty($errore)): ?>
                <div class="error"><?= htmlspecialchars($errore) ?></div>
            <?php endif; ?>
            <?php if(!empty($successo)): ?>
                <div class="success"><?= htmlspecialchars($successo) ?></div>
            <?php endif; ?>
            <form method="POST" action="register.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="new-password">
                    <span class="toggle-pwd" onclick="togglePassword('password', this)">👁️</span>
                </div>
                
                <!-- Validation Menu -->
                <div id="pwd-menu" class="pwd-validation">
                    <p>Requisiti password:</p>
                    <ul>
                        <li id="req-len">Almeno 8 caratteri</li>
                        <li id="req-upper">Almeno una lettera maiuscola</li>
                        <li id="req-lower">Almeno una lettera minuscola</li>
                        <li id="req-num">Almeno un numero</li>
                        <li id="req-spec">Almeno un carattere speciale</li>
                    </ul>
                </div>
                <div class="form-group">
                    <label for="password_confirm">Conferma Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password">
                    <span class="toggle-pwd" onclick="togglePassword('password_confirm', this)">👁️</span>
                </div>
                <!-- Il ruolo è forzato a 'normale' da db.php, quindi non lo chiediamo all'utente -->
                <button type="submit" class="card-btn">Registrati</button>
            </form>
            <div class="links">
                <p>Hai già un account? <a href="login.php">Accedi</a></p>
                <p style="margin-top:10px;"><a href="index.php">&larr; Torna alla Home</a></p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = '🙈';
            } else {
                input.type = 'password';
                icon.textContent = '👁️';
            }
        }

        const pwdInput = document.getElementById('password');
        const pwdMenu = document.getElementById('pwd-menu');
        const reqLen = document.getElementById('req-len');
        const reqUpper = document.getElementById('req-upper');
        const reqLower = document.getElementById('req-lower');
        const reqNum = document.getElementById('req-num');
        const reqSpec = document.getElementById('req-spec');

        if(pwdInput) {
            pwdInput.addEventListener('focus', () => {
                pwdMenu.style.display = 'block';
            });

            pwdInput.addEventListener('keyup', () => {
                const val = pwdInput.value;
                
                // Lunghezza
                if(val.length >= 8) { reqLen.classList.add('valid'); } else { reqLen.classList.remove('valid'); }
                
                // Maiuscola
                if(/[A-Z]/.test(val)) { reqUpper.classList.add('valid'); } else { reqUpper.classList.remove('valid'); }
                
                // Minuscola
                if(/[a-z]/.test(val)) { reqLower.classList.add('valid'); } else { reqLower.classList.remove('valid'); }
                
                // Numero
                if(/[0-9]/.test(val)) { reqNum.classList.add('valid'); } else { reqNum.classList.remove('valid'); }
                
                // Speciale
                if(/[\W_]/.test(val)) { reqSpec.classList.add('valid'); } else { reqSpec.classList.remove('valid'); }
            });
        }
    </script>
</body>
</html>
