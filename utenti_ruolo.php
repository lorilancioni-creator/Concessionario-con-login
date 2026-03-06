<?php
require_once 'db.php';
require_once 'auth.php';
require_admin();

if(isset($_GET['id']) && isset($_GET['azione']) && is_numeric($_GET['id'])){
    $id = (int)$_GET['id'];
    $azione = $_GET['azione'];
    
    // Un admin non può cambiare il ruolo a se stesso per evitare di rimanere bloccato fuori
    if($id != $_SESSION['user_id']){
        global $db;
        if($azione === 'promuovi') {
            $db->CambiaRuolo($id, 'admin');
        } elseif($azione === 'retrocedi') {
            $db->CambiaRuolo($id, 'normale');
        }
    }
}

header("Location: utenti_index.php");
exit;
?>
