<?php
// Connessione al database
require_once 'db.php';
require_once 'auth.php';
require_admin();

// Se c'è l'ID nell'URL, elimino il cliente
if(isset($_GET['id'])) $db->EliminaCliente($_GET['id']);

// Ritorno alla pagina con la lista dei clienti
header("Location: clienti_index.php");
exit;
?>