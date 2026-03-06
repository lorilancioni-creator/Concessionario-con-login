<?php
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Se nell'URL c'è un ID, elimino l'auto corrispondente
if(isset($_GET['id'])){
    $db->EliminaAuto($_GET['id']);
}

// Dopo aver eliminato, torno subito alla lista
header("Location: auto_index.php");
exit;
?>