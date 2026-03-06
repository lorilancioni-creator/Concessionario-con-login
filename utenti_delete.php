<?php
// Connessione al database e controllo admin
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Se l'ID è presente e valido, procediamo con l'eliminazione
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    // Prende l'ID dall'URL
    $id = (int)$_GET['id'];
    
    // Verifichiamo che l'amministratore non stia cercando di eliminare se stesso
    if($id != $_SESSION['user_id']){
        $db->EliminaUtente($id);
    }
}

// Redirect automatico alla lista utenti aggiornata
header("Location: utenti_index.php");
exit;
?>
