<?php
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Inizializzo i dati del form vuoti (per una nuova vendita)
$dati = [
    'id' => 0, 'id_automobile' => '', 'id_cliente' => '', 'data_vendita' => date('Y-m-d'),
    'prezzo_finale' => '', 'metodo_pagamento' => 'contanti', 
    'venditore_responsabile' => '', 'stato_contratto' => 'in attesa'
];

// Se sto modificando una vendita esistente, carico i suoi dati
if(isset($_GET['id'])){
    $obj = $db->GetVenditaById($_GET['id']);
    if($obj) $dati = (array)$obj;
}

// Carico le liste per le tendine (select)
// Per le auto prendo solo quelle disponibili + quella già selezionata nel contratto
$lista_auto = $db->GetAutoDisponibili($dati['id_automobile']);
$lista_clienti = $db->GetClienti();

// Quando l'utente salva il form
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if($db->SalvaVendita($_POST)){
        header("Location: vendite_index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratto Vendita</title>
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
            border-color: rgba(220, 53, 69, 0.8);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(220, 53, 69, 0.3);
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
            background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        
        button:hover {
            background: linear-gradient(135deg, #c9302c 0%, #ac2925 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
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
                    ✏️ Modifica Contratto
                <?php else: ?>
                    📋 Nuova Vendita
                <?php endif; ?>
            </h2>
            
            <!-- Campo nascosto per sapere se sto creando o modificando -->
            <input type="hidden" name="id" value="<?= $dati['id'] ?>">

            <!-- Tendina per scegliere l'auto -->
            <div class="form-group">
                <label>🚗 Automobile</label>
                <select name="id_automobile" required>
                    <option value="">-- Seleziona Auto Disponibile --</option>
                    <?php foreach($lista_auto as $a): ?>
                        <option value="<?= $a->id ?>" <?= $dati['id_automobile']==$a->id ? 'selected' : '' ?>>
                            <?= $a->marca . " " . $a->modello . " (€" . number_format($a->prezzo, 0, ',', '.') . ")" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tendina per scegliere il cliente -->
            <div class="form-group">
                <label>👤 Cliente Acquirente</label>
                <select name="id_cliente" required>
                    <option value="">-- Seleziona Cliente --</option>
                    <?php foreach($lista_clienti as $c): ?>
                        <option value="<?= $c->id ?>" <?= $dati['id_cliente']==$c->id ? 'selected' : '' ?>>
                            <?= $c->cognome . " " . $c->nome ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>📅 Data Vendita</label>
                    <input type="date" name="data_vendita" value="<?= $dati['data_vendita'] ?>" required>
                </div>

                <div class="form-group">
                    <label>💰 Prezzo Finale (€)</label>
                    <input type="number" step="0.01" name="prezzo_finale" value="<?= $dati['prezzo_finale'] ?>" placeholder="es. 15000" required>
                </div>
            </div>

            <!-- Metodo di pagamento -->
            <div class="form-group">
                <label>💳 Metodo Pagamento</label>
                <select name="metodo_pagamento">
                    <option value="contanti" <?= $dati['metodo_pagamento']=='contanti'?'selected':'' ?>>Contanti</option>
                    <option value="finanziamento" <?= $dati['metodo_pagamento']=='finanziamento'?'selected':'' ?>>Finanziamento</option>
                    <option value="permuta" <?= $dati['metodo_pagamento']=='permuta'?'selected':'' ?>>Permuta</option>
                </select>
            </div>

            <div class="form-group">
                <label>👔 Venditore Responsabile</label>
                <input type="text" name="venditore_responsabile" value="<?= htmlspecialchars($dati['venditore_responsabile']) ?>" placeholder="Nome del venditore">
            </div>

            <!-- Stato del contratto (importante perché decide se l'auto viene venduta o no) -->
            <div class="form-group">
                <label>📝 Stato Contratto</label>
                <select name="stato_contratto">
                    <option value="in attesa" <?= $dati['stato_contratto']=='in attesa'?'selected':'' ?>>In Attesa</option>
                    <option value="firmato" <?= $dati['stato_contratto']=='firmato'?'selected':'' ?>>Firmato (Vende l'auto)</option>
                    <option value="annullato" <?= $dati['stato_contratto']=='annullato'?'selected':'' ?>>Annullato (Libera l'auto)</option>
                </select>
            </div>

            <button type="submit">Salva Contratto</button>
            <a href="vendite_index.php" class="annulla">← Annulla</a>
        </form>
    </div>

</body>
</html>