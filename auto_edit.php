<?php
// Includo il file con la connessione al database
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Variabile per memorizzare eventuali messaggi di errore
// Preparo un array con i valori di default per una nuova auto
$dati = [
    'id' => 0,
    'marca' => '',
    'modello' => '',
    'anno_immatricolazione' => date('Y'), // Anno corrente come default
    'colore' => '',
    'chilometraggio' => '',
    'prezzo' => '',
    'tipo_alimentazione' => 'benzina',
    'tipo' => 'berlina',
    'stato' => 'disponibile'
];

// Se ho ricevuto un ID nell'URL, carico i dati dell'auto da modificare
if(isset($_GET['id'])){
    $obj = $db->GetAutoById($_GET['id']);
    // Se ho trovato l'auto, sovrascrivo i dati di default con quelli del database
    if($obj){
        $dati = (array)$obj;    
    }
}

// Se ho inviato il form (quando clicco su Salva)
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // Provo a salvare i dati nel database
    if($db->SalvaAuto($_POST)){
        // Se il salvataggio è andato bene, torno alla lista delle auto
        header("Location: auto_index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestione Auto</title>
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
            border-color: rgba(74, 144, 226, 0.8);
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(74, 144, 226, 0.3);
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
        
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 0.5;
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
                    ✏️ Modifica Auto
                <?php else: ?>
                    ➕ Nuova Auto
                <?php endif; ?>
            </h2>
            
            <!-- Campo nascosto per sapere se sto creando o modificando -->
            <input type="hidden" name="id" value="<?= $dati['id'] ?>">

            <div class="form-row">
                <div class="form-group">
                    <label>Marca</label>
                    <input type="text" name="marca" value="<?= htmlspecialchars($dati['marca']) ?>" placeholder="es. Fiat" required>
                </div>

                <div class="form-group">
                    <label>Modello</label>
                    <input type="text" name="modello" value="<?= htmlspecialchars($dati['modello']) ?>" placeholder="es. Punto" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Anno Immatricolazione</label>
                    <input type="text" name="anno_immatricolazione" value="<?= htmlspecialchars($dati['anno_immatricolazione']) ?>" placeholder="es. 2020" required>
                </div>

                <div class="form-group">
                    <label>Colore</label>
                    <input type="text" name="colore" value="<?= htmlspecialchars($dati['colore']) ?>" placeholder="es. Rosso">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Chilometraggio (km)</label>
                    <input type="number" step="0.1" name="chilometraggio" value="<?= $dati['chilometraggio'] ?>" placeholder="es. 50000">
                </div>

                <div class="form-group">
                    <label>Prezzo (€)</label>
                    <input type="number" step="0.01" name="prezzo" value="<?= $dati['prezzo'] ?>" placeholder="es. 15000" required>
                </div>
            </div>

            <!-- Tendina per il tipo di carburante -->
            <div class="form-group">
                <label>Alimentazione</label>
                <select name="tipo_alimentazione">
                    <option value="benzina" <?php if($dati['tipo_alimentazione']=='benzina') echo 'selected'; ?>>Benzina</option>
                    <option value="diesel" <?php if($dati['tipo_alimentazione']=='diesel') echo 'selected'; ?>>Diesel</option>
                    <option value="ibrida" <?php if($dati['tipo_alimentazione']=='ibrida') echo 'selected'; ?>>Ibrida</option>
                    <option value="elettrica" <?php if($dati['tipo_alimentazione']=='elettrica') echo 'selected'; ?>>Elettrica</option>
                </select>
            </div>

            <!-- Tendina per il tipo di carrozzeria -->
            <div class="form-group">
                <label>Carrozzeria</label>
                <select name="tipo">
                    <option value="berlina" <?php if($dati['tipo']=='berlina') echo 'selected'; ?>>Berlina</option>
                    <option value="suv" <?php if($dati['tipo']=='suv') echo 'selected'; ?>>SUV</option>
                    <option value="station wagon" <?php if($dati['tipo']=='station wagon') echo 'selected'; ?>>Station Wagon</option>
                    <option value="coupé" <?php if($dati['tipo']=='coupé') echo 'selected'; ?>>Coupé</option>
                </select>
            </div>

            <!-- Tendina per lo stato dell'auto -->
            <div class="form-group">
                <label>Stato Attuale</label>
                <select name="stato">
                    <option value="disponibile" <?php if($dati['stato']=='disponibile') echo 'selected'; ?>>Disponibile</option>
                    <option value="venduta" <?php if($dati['stato']=='venduta') echo 'selected'; ?>>Venduta</option>
                    <option value="in arrivo" <?php if($dati['stato']=='in arrivo') echo 'selected'; ?>>In arrivo</option>
                </select>
            </div>

            <button type="submit">Salva</button>
            <a href="auto_index.php" class="annulla">← Annulla</a>
        </form>
    </div>

</body>
</html>