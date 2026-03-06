<?php
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Controllo se c'è una ricerca in corso
if(isset($_GET['cerca'])){
    $cerca = $_GET['cerca'];
} else {
    $cerca = '';
}

// Prendo tutte le vendite dal database (filtrate se c'è una ricerca)
$vendite = $db->GetVendite($cerca);
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendite</title>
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
            color: #e8f4f8; 
            min-height: 100vh;
        }
        
        h1 {
            font-size: 2em;
            font-weight: 300;
            letter-spacing: 1px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            margin-bottom: 10px;
        }
        
        .top-bar { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .search-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        input[type="text"] {
            padding: 10px 15px;
            border-radius: 6px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            color: white;
            font-size: 14px;
            min-width: 250px;
            transition: all 0.3s;
        }
        
        input[type="text"]::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        input[type="text"]:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.2);
        }
        
        button[type="submit"] {
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 6px;
            border: none;
            background: linear-gradient(135deg, #4a90e2 0%, #357abd 100%);
            color: white;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        button[type="submit"]:hover {
            background: linear-gradient(135deg, #357abd 0%, #2563a8 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        
        .btn { 
            padding: 10px 20px;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .btn-back {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.4);
        }
        
        .btn-back:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }
        
        .btn-new {
            background: linear-gradient(135deg, #5cb85c 0%, #449d44 100%);
        }
        
        .btn-new:hover {
            background: linear-gradient(135deg, #449d44 0%, #357935 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
        }
        
        .mod { 
            background: linear-gradient(135deg, #f0ad4e 0%, #ec971f 100%);
            padding: 6px 12px;
            font-size: 13px;
        }
        
        .mod:hover {
            background: linear-gradient(135deg, #ec971f 0%, #d58512 100%);
            transform: translateY(-1px);
        }
        
        .del { 
            background: linear-gradient(135deg, #d9534f 0%, #c9302c 100%);
            padding: 6px 12px;
            font-size: 13px;
        }
        
        .del:hover {
            background: linear-gradient(135deg, #c9302c 0%, #ac2925 100%);
            transform: translateY(-1px);
        }
        
        table { 
            width: 100%; 
            border-collapse: collapse; 
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(15px);
            color: #e8f4f8; 
            margin-top: 15px; 
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        
        th, td { 
            border: 1px solid rgba(255, 255, 255, 0.15); 
            padding: 15px; 
            text-align: left; 
        }
        
        th { 
            background: rgba(220, 53, 69, 0.5);
            color: white; 
            text-transform: uppercase;
            font-size: 0.85em;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        tbody tr {
            transition: all 0.2s;
        }
        
        tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.18);
            transform: scale(1.01);
        }
        
        tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-block;
        }
        
        .firmato { 
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.4);
        }
        
        .attesa { 
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
            color: #1e3c72;
            box-shadow: 0 2px 8px rgba(255, 193, 7, 0.4);
        }
        
        .annullato { 
            background: linear-gradient(135deg, #6c757d 0%, #545b62 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(108, 117, 125, 0.4);
            text-decoration: line-through;
        }
        
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            
            input[type="text"] {
                min-width: 100%;
            }
            
            table {
                font-size: 0.9em;
            }
            
            th, td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div>
            <a href="index.php" class="btn btn-back">← Indietro</a>
            <h1>Contratti di Vendita</h1>
        </div>
        
        <!-- Form per cercare tra le vendite -->
        <form method="GET" class="search-form">
            <input type="text" name="cerca" placeholder="🔍 Cerca vendita..." value="<?= htmlspecialchars($cerca) ?>">
            <button type="submit">Cerca</button>
            <a href="vendite_edit.php" class="btn btn-new">+ Nuova Vendita</a>
        </form>
    </div>

    <!-- Tabella con tutte le vendite -->
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Auto Venduta</th>
                <th>Acquirente</th>
                <th>Prezzo Finale</th>
                <th>Metodo</th>
                <th>Venditore</th>
                <th>Stato</th>
                <th>Azioni</th>
            </tr>
        </thead>
        <tbody>
            <!-- Ciclo che stampa ogni vendita -->
            <?php foreach($vendite as $v): ?>
            <tr>
                <!-- Formatto la data in formato italiano -->
                <td><?= date('d/m/Y', strtotime($v->data_vendita)) ?></td>
                <td><?= htmlspecialchars($v->marca . " " . $v->modello) ?></td>
                <td><?= htmlspecialchars($v->nome . " " . $v->cognome) ?></td>
                <!-- Formatto il prezzo con separatori decimali -->
                <td>€ <?= number_format($v->prezzo_finale, 2, ',', '.') ?></td>
                <td><?= ucfirst($v->metodo_pagamento) ?></td>
                <td><?= htmlspecialchars($v->venditore_responsabile) ?></td>
                <td>
                    <!-- Badge colorato diverso in base allo stato -->
                    <?php if($v->stato_contratto == 'firmato'): ?>
                        <span class="badge firmato">Firmato</span>
                    <?php elseif($v->stato_contratto == 'in attesa'): ?>
                        <span class="badge attesa">In Attesa</span>
                    <?php else: ?>
                        <span class="badge annullato">Annullato</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="vendite_edit.php?id=<?= $v->id ?>" class="btn mod">Modifica</a>
                    <a href="vendite_delete.php?id=<?= $v->id ?>" class="btn del" onclick="return confirm('Eliminare?')">Elimina</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>