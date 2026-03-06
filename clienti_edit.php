<?php
// Includo il file che gestisce la connessione al database
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Array con tutti i campi del form, li inizializzo vuoti per quando creo un nuovo cliente
$dati = [
    'id' => 0, 'nome' => '', 'cognome' => '', 'codice_fiscale' => '',
    'data_nascita' => '', 'telefono' => '', 'email' => '', 'indirizzo' => '',
    'tipo_cliente' => 'privato'
];

// Se arrivo da un link con id (significa che sto modificando), carico i dati del cliente
if(isset($_GET['id'])){
    $obj = $db->GetClienteById($_GET['id']);
    if($obj) $dati = (array)$obj;
}

// Quando l'utente clicca su "Salva" (invio del form)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Salvo i dati e se va bene torno alla lista clienti
    if($db->SalvaCliente($_POST)){
        header("Location: clienti_index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Cliente</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px; 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #7e8ba3 100%);
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .form-container {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            padding: 40px;
            width: 100%;
            max-width: 550px;
            margin: 20px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        
        h2 {
            color: #e8f4f8;
            font-size: 1.8em;
            font-weight: 300;
            letter-spacing: 1px;
            text-align: center;
            margin-bottom: 30px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label { 
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #e8f4f8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        input, select { 
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            color: white;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: rgba(40, 167, 69, 0.8);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(40, 167, 69, 0.3);
        }
        
        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='white' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            padding-right: 40px;
        }
        
        select option {
            background: #2a5298;
            color: white;
        }
        
        input[type="date"] {
            cursor: pointer;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }
        
        input[type="hidden"] {
            display: none;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        button { 
            margin-top: 30px;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #5cb85c 0%, #449d44 100%);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(92, 184, 92, 0.3);
        }
        
        button:hover {
            background: linear-gradient(135deg, #449d44 0%, #357935 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(92, 184, 92, 0.4);
        }
        
        button:active {
            transform: translateY(0);
        }
        
        .annulla { 
            display: block;
            text-align: center;
            margin-top: 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.3s;
            padding: 10px;
            border-radius: 6px;
        }
        
        .annulla:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }
        
        @media (max-width: 768px) {
            .form-container {
                padding: 30px 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            h2 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <form method="POST">
            <h2>
                <?php if($dati['id'] > 0): ?>
                    ✏️ Modifica Cliente
                <?php else: ?>
                    👤 Nuovo Cliente
                <?php endif; ?>
            </h2>
            
            <!-- Campo nascosto che serve per capire se sto modificando o creando -->
            <input type="hidden" name="id" value="<?= $dati['id'] ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Nome</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($dati['nome']) ?>" placeholder="es. Mario" required>
                </div>

                <div class="form-group">
                    <label>Cognome</label>
                    <input type="text" name="cognome" value="<?= htmlspecialchars($dati['cognome']) ?>" placeholder="es. Rossi" required>
                </div>
            </div>

            <div class="form-group">
                <label>Codice Fiscale</label>
                <input type="text" name="codice_fiscale" value="<?= htmlspecialchars($dati['codice_fiscale']) ?>" placeholder="es. RSSMRA80A01H501U">
            </div>

            <div class="form-group">
                <label>Data di Nascita</label>
                <input type="date" name="data_nascita" value="<?= $dati['data_nascita'] ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Telefono</label>
                    <input type="text" name="telefono" value="<?= htmlspecialchars($dati['telefono']) ?>" placeholder="es. 333 1234567">
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($dati['email']) ?>" placeholder="es. mario@example.com">
                </div>
            </div>

            <div class="form-group">
                <label>Indirizzo</label>
                <input type="text" name="indirizzo" value="<?= htmlspecialchars($dati['indirizzo']) ?>" placeholder="es. Via Roma 123, Milano">
            </div>

            <div class="form-group">
                <label>Tipo Cliente</label>
                <select name="tipo_cliente">
                    <option value="privato" <?= $dati['tipo_cliente']=='privato'?'selected':'' ?>>Privato</option>
                    <option value="azienda" <?= $dati['tipo_cliente']=='azienda'?'selected':'' ?>>Azienda</option>
                </select>
            </div>

            <button type="submit">Salva</button>
            <a href="clienti_index.php" class="annulla">← Annulla</a>
        </form>
    </div>

</body>
</html>