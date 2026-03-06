<?php
require_once 'db.php';
require_once 'auth.php';

// Solo l'admin può creare utenti da qui
require_admin();

$errore = "";
$successo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $ruolo = $_POST['ruolo'] ?? 'normale'; // Default
    
    // Controlliamo che il ruolo sia valido
    if($ruolo !== 'admin' && $ruolo !== 'normale'){
        $ruolo = 'normale';
    }
    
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
                // RegistraUtente crea sempre un utente 'normale'.
                // Se l'admin voleva creare un admin, cambiamo subito il ruolo (prendiamo l'ID appena creato)
                if ($ruolo === 'admin') {
                    // Troviamo l'ID del nuovo utente
                    $nuovo_id = $db->GetIdByUsername($username);
                    if($nuovo_id) {
                        $db->CambiaRuolo($nuovo_id, 'admin');
                    }
                }
                
                // Tutto andato a buon fine, reindirizza
                header("Location: utenti_index.php?creato=1");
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
    <title>Crea Nuovo Utente - Concessionaria</title>
    <!-- Stessa grafica di utenti_index.php combinata con i form di login per uniformità -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; padding: 30px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%); background-attachment: fixed; color: #e8f4f8; min-height: 100vh; }
        
        .container { max-width: 500px; margin: 40px auto; }
        
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .btn { padding: 10px 20px; text-decoration: none; color: white; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-block; transition: all 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .btn-back { background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.4); }
        .btn-back:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }
        
        /* Stile Card in Glassmorphism (copiato da login.php ma senza lo sfondo animato) */
        .card { background: rgba(13, 25, 48, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-radius: 20px; padding: 40px 30px; border: 1px solid rgba(100, 181, 246, 0.2); width: 100%; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4); }
        
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; color: #b0bec5; font-weight: 600; }
        .form-group input, .form-group select { width: 100%; padding: 12px 15px; padding-right: 45px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.3); color: #fff; font-size: 1rem; font-family: 'Montserrat', sans-serif; transition: all 0.3s; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #64b5f6; background: rgba(0,0,0,0.5); }
        .form-group select option { color: #000; }
        
        .toggle-pwd { position: absolute; right: 15px; top: 40px; cursor: pointer; color: #64b5f6; font-size: 1.2rem; user-select: none; }
        
        .card-btn { display: block; width: 100%; text-align: center; padding: 15px; margin-top: 30px; background: linear-gradient(135deg, #f0ad4e 0%, #ec971f 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(240, 173, 78, 0.4); letter-spacing: 1px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'Montserrat', sans-serif;}
        .card-btn:hover { background: linear-gradient(135deg, #ec971f 0%, #d58512 100%); transform: scale(1.02); box-shadow: 0 6px 20px rgba(240, 173, 78, 0.6); }
        
        .error { background: rgba(244, 67, 54, 0.2); border: 1px solid #f44336; color: #ffcdd2; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600;}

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

    <div class="top-bar">
        <div>
            <a href="utenti_index.php" class="btn btn-back">← Torna alla Lista</a>
        </div>
    </div>

    <div class="container">
        <h1 style="text-align:center; font-size:2rem; font-weight:800; margin-bottom:10px; letter-spacing:1px; text-shadow:0 3px 10px rgba(0,0,0,0.5);">Crea Utente</h1>
        <p style="text-align:center; margin-bottom:30px; color:#64b5f6; font-weight:600; text-transform:uppercase; letter-spacing:2px; font-size:0.9rem;">Pannello SuperUser</p>

        <div class="card">
            <?php if(!empty($errore)): ?>
                <div class="error"><?= htmlspecialchars($errore) ?></div>
            <?php endif; ?>
            <form method="POST" action="utenti_nuovo.php">
                <div class="form-group">
                    <label for="username">Nome Utente</label>
                    <input type="text" id="username" name="username" required autocomplete="off">
                </div>
                <div class="form-group">
                    <label for="password">Password (Provvisoria)</label>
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
                <div class="form-group">
                    <label for="ruolo">Ruolo di Partenza</label>
                    <select id="ruolo" name="ruolo">
                        <option value="normale">Utente Normale (Limitato)</option>
                        <option value="admin">Amministratore (Accesso Totale)</option>
                    </select>
                </div>
                <button type="submit" class="card-btn">Crea e Assegna</button>
            </form>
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
