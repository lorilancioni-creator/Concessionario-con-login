<?php
session_start();

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if (!is_admin()) {
        // Se non è admin (quindi è normale e cerca di accedere a una pagina vietata)
        header("Location: index.php");
        exit;
    }
}

// Funzione per validare la robustezza della password
function valida_password($password) {
    if (strlen($password) < 8) return "La password deve contenere almeno 8 caratteri.";
    if (!preg_match('/[A-Z]/', $password)) return "La password deve contenere almeno una lettera maiuscola.";
    if (!preg_match('/[a-z]/', $password)) return "La password deve contenere almeno una lettera minuscola.";
    if (!preg_match('/[0-9]/', $password)) return "La password deve contenere almeno un numero.";
    if (!preg_match('/[\W_]/', $password)) return "La password deve contenere almeno un carattere speciale.";
    return true;
}
?>
