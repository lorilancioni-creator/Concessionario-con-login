<?php
// Includo il database
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Se c'è l'id nella url, elimino la vendita
// Nel file db.php la funzione si occuperà anche di liberare l'auto
if(isset($_GET['id'])) $db->EliminaVendita($_GET['id']);

// Torno alla pagina principale delle vendite
header("Location: vendite_index.php");
exit;
?>