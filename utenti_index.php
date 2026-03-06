<?php
// Includo il file con la connessione al database e l'autenticazione
require_once 'db.php';
require_once 'auth.php';
require_admin(); // Solo l'admin può accedere alla tabella utenti

// Recupero tutti gli utenti dal database tramite il nuovo metodo GetUtenti
global $db;
$lista_utenti = $db->GetUtenti();
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Utenti</title>
    <!-- Usa lo stesso identico CSS delle altre sezioni (vedi auto_index.php) in modo che la grafica sia uniforme -->
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%); background-attachment: fixed; color: #e8f4f8; min-height: 100vh; }
        h1 { font-size: 2em; font-weight: 300; letter-spacing: 1px; text-shadow: 2px 2px 8px rgba(0,0,0,0.3); margin-bottom: 10px; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        .btn { padding: 10px 20px; text-decoration: none; color: white; border-radius: 6px; font-size: 14px; font-weight: 600; display: inline-block; transition: all 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        .btn-back { background: rgba(255, 255, 255, 0.2); border: 2px solid rgba(255, 255, 255, 0.4); }
        .btn-back:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }
        table { width: 100%; border-collapse: collapse; background: rgba(255, 255, 255, 0.12); backdrop-filter: blur(15px); color: #e8f4f8; margin-top: 15px; border-radius: 12px; overflow: hidden; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3); }
        th, td { border: 1px solid rgba(255, 255, 255, 0.15); padding: 15px; text-align: left; }
        th { background: rgba(74, 144, 226, 0.4); color: white; text-transform: uppercase; font-size: 0.85em; font-weight: 600; letter-spacing: 0.5px; }
        tbody tr { transition: all 0.2s; }
        tbody tr:hover { background-color: rgba(255, 255, 255, 0.18); transform: scale(1.01); }
        tbody tr:nth-child(even) { background: rgba(255, 255, 255, 0.05); }
        
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; display: inline-block; }
        .btn-admin { background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%); color: white; box-shadow: 0 2px 8px rgba(217, 83, 79, 0.4); }
        .btn-normale { background: linear-gradient(135deg, #5bc0de 0%, #31b0d5 100%); color: white; box-shadow: 0 2px 8px rgba(91, 192, 222, 0.4); }
        
        .del { 
            background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%);
            padding: 6px 12px;
            font-size: 13px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s;
        }
        
        .del:hover {
            background: linear-gradient(135deg, #c9302c 0%, #ac2925 100%);
            transform: translateY(-1px);
        }
        
        .btn-action {
            padding: 6px 12px;
            font-size: 13px;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s;
            display: inline-block;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .action-promuovi { background: linear-gradient(135deg, #f0ad4e 0%, #ec971f 100%); }
        .action-promuovi:hover { background: linear-gradient(135deg, #ec971f 0%, #d58512 100%); transform: translateY(-1px); }
        
        .action-retrocedi { background: linear-gradient(135deg, #5bc0de 0%, #31b0d5 100%); }
        .action-retrocedi:hover { background: linear-gradient(135deg, #31b0d5 0%, #269abc 100%); transform: translateY(-1px); }

        .action-pwd { background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); }
        .action-pwd:hover { background: linear-gradient(135deg, #138496 0%, #117a8b 100%); transform: translateY(-1px); }

        .success-alert { background: rgba(76, 175, 80, 0.2); border: 1px solid #4CAF50; color: #C8E6C9; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: 600; font-size: 1.1em;}

        @media (max-width: 768px) {
            .top-bar { flex-direction: column; align-items: flex-start; }
            table { font-size: 0.9em; }
            th, td { padding: 10px; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <a href="index.php" class="btn btn-back">← Indietro (Dashboard)</a>
            <h1 style="display:inline-block; margin-left:15px; vertical-align:middle; margin-bottom:0;">Elenco Utenti Registrati</h1>
        </div>
        <div>
            <a href="utenti_nuovo.php" class="btn btn-action action-promuovi" style="font-size: 15px; padding: 10px 20px; margin: 0; box-shadow: 0 4px 15px rgba(240, 173, 78, 0.4);">+ Crea Nuovo Utente</a>
        </div>
    </div>

    <?php if(isset($_GET['creato']) && $_GET['creato'] == 1): ?>
        <div class="success-alert">✓ Nuovo utente creato e salvato con successo!</div>
    <?php endif; ?>
    <?php if(isset($_GET['modificato']) && $_GET['modificato'] == 1): ?>
        <div class="success-alert">✓ Password modificata con successo!</div>
    <?php endif; ?>

    <!-- Tabella con l'elenco di tutti gli utenti -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Ruolo</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($lista_utenti as $utente): ?>
            <tr>
                <td><strong># <?= htmlspecialchars($utente->id) ?></strong></td>
                <td><?= htmlspecialchars($utente->username) ?></td>
                <td><code style="background:rgba(0,0,0,0.5); padding:3px 6px; border-radius:4px; font-size:0.85em;"><?= htmlspecialchars($utente->password) ?></code></td>
                <td>
                    <?php if($utente->ruolo == 'admin'): ?>
                        <span class="badge btn-admin">Amministratore</span>
                    <?php else: ?>
                        <span class="badge btn-normale">Utente Normale</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($utente->id == 1 && $_SESSION['user_id'] != 1): ?>
                        <span style="font-size: 0.85em; color: #f0ad4e; font-weight: bold; text-transform:uppercase;"><span style="font-size:1.2em">👑</span> Super Admin (Intoccabile)</span>
                    <?php elseif($utente->id != $_SESSION['user_id']): ?>
                        <?php if($utente->ruolo == 'normale'): ?>
                            <a href="utenti_ruolo.php?id=<?= $utente->id ?>&azione=promuovi" class="btn-action action-promuovi" onclick="return confirm('Sicuro di voler rendere questo utente Amministratore?')">Rendi Admin</a>
                        <?php else: ?>
                            <a href="utenti_ruolo.php?id=<?= $utente->id ?>&azione=retrocedi" class="btn-action action-retrocedi" onclick="return confirm('Sicuro di voler revocare i privilegi a questo utente?')">Rendi Normale</a>
                        <?php endif; ?>
                        
                        <a href="utenti_cambia_password.php?id=<?= $utente->id ?>" class="btn-action action-pwd">Cambia Pwd</a>
                        <a href="utenti_delete.php?id=<?= $utente->id ?>" class="del" onclick="return confirm('Sicuro di voler eliminare questo utente? L\'azione è irreversibile e cancellerà definitivamente l\'account.')">Elimina</a>
                    <?php else: ?>
                        <span style="font-size: 0.85em; color: #aaa; font-style: italic;">(Questo sei tu)</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>
