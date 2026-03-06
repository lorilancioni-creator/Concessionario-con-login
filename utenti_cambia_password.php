<?php
require_once 'db.php';
require_once 'auth.php';

// Solo l'admin può modificare le password degli altri
require_admin();

$errore = "";
$successo = "";

$id_utente = $_GET['id'] ?? 0;
global $db;
$utente_target = null;

if ($id_utente > 0) {
    // Ci serve un modo per prendere l'utente by id per mostrare lo username. Ma db non ha un GetUtenteById.
    // Usiamo una query diretta se serve o passiamo lo username via GET
    $utenti = $db->GetUtenti();
    foreach($utenti as $u) {
        if ($u->id == $id_utente) {
            $utente_target = $u;
            break;
        }
    }
}

if (!$utente_target) {
    header("Location: utenti_index.php");
    exit;
}

// Protezione Super Admin
if ($utente_target->id == 1 && $_SESSION['user_id'] != 1) {
    header("Location: utenti_index.php?errore=permessi");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuova = $_POST['nuova_password'] ?? '';
    $conferma = $_POST['conferma_password'] ?? '';
    
    if (!empty($nuova) && !empty($conferma)) {
        if ($nuova !== $conferma) {
            $errore = "Le nuove password non coincidono.";
        } else {
            $val_result = valida_password($nuova);
            if ($val_result !== true) {
                $errore = $val_result;
            } else {
                if ($db->CambiaPasswordAdmin($utente_target->id, $nuova)) {
                    header("Location: utenti_index.php?modificato=1");
                    exit;
                } else {
                    $errore = "Errore durante l'aggiornamento della password.";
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
    <title>Imposta Password Utente - Concessionaria</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Montserrat', sans-serif; padding: 30px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%); background-attachment: fixed; color: #e8f4f8; min-height: 100vh; }
        
        .container { max-width: 500px; margin: 40px auto; }
        
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .btn { padding: 10px 20px; text-decoration: none; color: white; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-block; transition: all 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .btn-back { background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.4); }
        .btn-back:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }
        
        .card { background: rgba(13, 25, 48, 0.65); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-radius: 20px; padding: 40px 30px; border: 1px solid rgba(100, 181, 246, 0.2); width: 100%; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4); }
        
        .form-group { margin-bottom: 20px; position: relative; }
        .form-group label { display: block; margin-bottom: 8px; color: #b0bec5; font-weight: 600; }
        .form-group input { width: 100%; padding: 12px 15px; padding-right: 45px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.3); color: #fff; font-size: 1rem; font-family: 'Montserrat', sans-serif; transition: all 0.3s; }
        .form-group input:focus { outline: none; border-color: #64b5f6; background: rgba(0,0,0,0.5); }
        
        .toggle-pwd { position: absolute; right: 15px; top: 40px; cursor: pointer; color: #64b5f6; font-size: 1.2rem; user-select: none; }
        
        .card-btn { display: block; width: 100%; text-align: center; padding: 15px; margin-top: 30px; background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%); color: white; text-decoration: none; border-radius: 50px; font-weight: 600; font-size: 1rem; transition: all 0.3s; box-shadow: 0 4px 15px rgba(217, 83, 79, 0.4); letter-spacing: 1px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'Montserrat', sans-serif;}
        .card-btn:hover { background: linear-gradient(135deg, #c9302c 0%, #ac2925 100%); transform: scale(1.02); box-shadow: 0 6px 20px rgba(217, 83, 79, 0.6); }
        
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
        <h1 style="text-align:center; font-size:2rem; font-weight:800; margin-bottom:10px; letter-spacing:1px; text-shadow:0 3px 10px rgba(0,0,0,0.5);">Modifica Password</h1>
        <p style="text-align:center; margin-bottom:30px; color:#64b5f6; font-weight:600; text-transform:uppercase; letter-spacing:2px; font-size:0.9rem;">Utente: <?= htmlspecialchars($utente_target->username) ?></p>

        <div class="card">
            <?php if(!empty($errore)): ?>
                <div class="error"><?= htmlspecialchars($errore) ?></div>
            <?php endif; ?>
            <form method="POST" action="utenti_cambia_password.php?id=<?= $utente_target->id ?>">
                <div class="form-group">
                    <label for="nuova_password">Nuova Password</label>
                    <input type="password" id="nuova_password" name="nuova_password" required autocomplete="new-password">
                    <span class="toggle-pwd" onclick="togglePassword('nuova_password', this)">👁️</span>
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
                    <label for="conferma_password">Conferma Nuova Password</label>
                    <input type="password" id="conferma_password" name="conferma_password" required autocomplete="new-password">
                    <span class="toggle-pwd" onclick="togglePassword('conferma_password', this)">👁️</span>
                </div>
                <button type="submit" class="card-btn">Forza Cambio Password</button>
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

        const pwdInput = document.getElementById('nuova_password');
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
                
                if(val.length >= 8) { reqLen.classList.add('valid'); } else { reqLen.classList.remove('valid'); }
                if(/[A-Z]/.test(val)) { reqUpper.classList.add('valid'); } else { reqUpper.classList.remove('valid'); }
                if(/[a-z]/.test(val)) { reqLower.classList.add('valid'); } else { reqLower.classList.remove('valid'); }
                if(/[0-9]/.test(val)) { reqNum.classList.add('valid'); } else { reqNum.classList.remove('valid'); }
                if(/[\W_]/.test(val)) { reqSpec.classList.add('valid'); } else { reqSpec.classList.remove('valid'); }
            });
        }
    </script>
</body>
</html>
