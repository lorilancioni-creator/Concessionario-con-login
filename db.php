<?php
// Classe che gestisce tutte le operazioni con il database della concessionaria
class DB {
    // Variabile privata per mantenere la connessione al database
    private $db;

    // Costruttore: viene eseguito automaticamente quando creo un nuovo oggetto DB
    public function __construct(){
        // Mi collego al database MySQL locale chiamato 'concessionario'
        // localhost = server locale, root = utente, '' = password vuota
        $this->db = new mysqli('localhost', 'root', '', 'concessionario');
       
        // Se c'è un errore nella connessione, blocco tutto e mostro il messaggio di errore
        if($this->db->connect_error){
            die("Errore di connessione: " . $this->db->connect_error);
        }
    }

    // ==================== SEZIONE AUTOMOBILI ====================

    // Recupera tutte le auto dal database, con possibilità di filtrarle per marca o modello
    public function GetAuto($ricerca = ''){
        $sql = "SELECT * FROM automobili";
       
        // Se ho inserito qualcosa nella ricerca, aggiungo il filtro alla query
        if(!empty($ricerca)){
            // Pulisco la ricerca per evitare SQL injection (attacchi hacker)
            $t = $this->db->real_escape_string($ricerca);
            // Cerco sia nella marca che nel modello usando LIKE
            $sql .= " WHERE marca LIKE '%$t%' OR modello LIKE '%$t%'";
        }
       
        // Ordino le auto per marca in ordine alfabetico
        $sql .= " ORDER BY marca ASC";
        return $this->EseguiQuery($sql);
    }

    // Prendo i dati di una singola auto usando il suo ID
    public function GetAutoById($id){
        $res = $this->EseguiQuery("SELECT * FROM automobili WHERE id = " . (int)$id);
        // Restituisco la prima auto trovata, oppure null se non esiste
        return $res[0] ?? null;
    }

    // Prendo solo le auto disponibili per poterle vendere
    // Se sto modificando una vendita, mostro anche l'auto già selezionata
    public function GetAutoDisponibili($id_corrente = 0){
        $sql = "SELECT * FROM automobili WHERE stato = 'disponibile' OR id = " . (int)$id_corrente;
        return $this->EseguiQuery($sql);
    }

    // Salva un'auto nel database: se è nuova la inserisce, se esiste già la aggiorna
    public function SalvaAuto($dati){
        // Pulisco tutti i dati per evitare SQL injection
        $marca = $this->db->real_escape_string($dati['marca']);
        $modello = $this->db->real_escape_string($dati['modello']);
        $anno = $this->db->real_escape_string($dati['anno_immatricolazione']);
        $colore = $this->db->real_escape_string($dati['colore']);
        $prezzo = (float)$dati['prezzo'];
        $km = (float)$dati['chilometraggio'];
        $alim = $this->db->real_escape_string($dati['tipo_alimentazione']);
        $tipo = $this->db->real_escape_string($dati['tipo']);
        $stato = $this->db->real_escape_string($dati['stato']);

        // Se l'ID è maggiore di 0 significa che l'auto esiste già, quindi la modifico (UPDATE)
        if($dati['id'] > 0){
            $sql = "UPDATE automobili SET
                    marca='$marca', modello='$modello', anno_immatricolazione='$anno',
                    colore='$colore', chilometraggio='$km', prezzo='$prezzo',
                    tipo_alimentazione='$alim', tipo='$tipo', stato='$stato'
                    WHERE id = " . (int)$dati['id'];
        } else {
            // Altrimenti è un'auto nuova e la inserisco (INSERT)
            $sql = "INSERT INTO automobili (marca, modello, anno_immatricolazione, colore, chilometraggio, prezzo, tipo_alimentazione, tipo, stato)
                    VALUES ('$marca', '$modello', '$anno', '$colore', '$km', '$prezzo', '$alim', '$tipo', '$stato')";
        }

        return $this->db->query($sql);
    }

    // Cancella un'auto dal database usando il suo ID
    public function EliminaAuto($id){
        return $this->db->query("DELETE FROM automobili WHERE id = " . (int)$id);
    }

    // ==================== SEZIONE CLIENTI ====================

    // Recupera tutti i clienti, con possibilità di cercarli per nome o cognome
    public function GetClienti($ricerca = ''){
        $sql = "SELECT * FROM clienti";
        
        // Se ho inserito una ricerca, filtro per cognome o nome
        if(!empty($ricerca)){
            $t = $this->db->real_escape_string($ricerca);
            $sql .= " WHERE cognome LIKE '%$t%' OR nome LIKE '%$t%'";
        }
        
        // Ordino i clienti per cognome
        $sql .= " ORDER BY cognome ASC";
        return $this->EseguiQuery($sql);
    }

    // Prendo i dati di un singolo cliente usando il suo ID
    public function GetClienteById($id){
        $res = $this->EseguiQuery("SELECT * FROM clienti WHERE id = " . (int)$id);
        return $res[0] ?? null;
    }

    // Salva un cliente: se è nuovo lo inserisce, se esiste già lo aggiorna
    public function SalvaCliente($dati){
        // Pulisco tutti i campi per sicurezza
        $nome = $this->db->real_escape_string($dati['nome']);
        $cognome = $this->db->real_escape_string($dati['cognome']);
        $cf = $this->db->real_escape_string($dati['codice_fiscale']);
        $data = $this->db->real_escape_string($dati['data_nascita']);
        $tel = $this->db->real_escape_string($dati['telefono']);
        $email = $this->db->real_escape_string($dati['email']);
        $ind = $this->db->real_escape_string($dati['indirizzo']);
        $tipo = $this->db->real_escape_string($dati['tipo_cliente']);

        // Se l'ID esiste modifico il cliente (UPDATE)
        if($dati['id'] > 0){
            $sql = "UPDATE clienti SET nome='$nome', cognome='$cognome', codice_fiscale='$cf',
                    data_nascita='$data', telefono='$tel', email='$email', indirizzo='$ind', tipo_cliente='$tipo'
                    WHERE id=" . (int)$dati['id'];
        } else {
            // Altrimenti inserisco un nuovo cliente (INSERT)
            $sql = "INSERT INTO clienti (nome, cognome, codice_fiscale, data_nascita, telefono, email, indirizzo, tipo_cliente)
                    VALUES ('$nome', '$cognome', '$cf', '$data', '$tel', '$email', '$ind', '$tipo')";
        }
        return $this->db->query($sql);
    }

    // Cancella un cliente dal database
    public function EliminaCliente($id){
        return $this->db->query("DELETE FROM clienti WHERE id = " . (int)$id);
    }

    // ==================== SEZIONE VENDITE ====================

    // Recupera tutte le vendite con le informazioni complete di auto e cliente
    public function GetVendite($ricerca = ''){
        // Uso JOIN per collegare le tabelle vendite, automobili e clienti
        $sql = "SELECT v.*, a.marca, a.modello, c.nome, c.cognome
                FROM vendite v
                LEFT JOIN automobili a ON v.id_automobile = a.id
                LEFT JOIN clienti c ON v.id_cliente = c.id";
        
        // Se c'è una ricerca, filtro per marca/modello auto o nome/cognome cliente
        if(!empty($ricerca)){
            $t = $this->db->real_escape_string($ricerca);
            $sql .= " WHERE a.marca LIKE '%$t%' OR a.modello LIKE '%$t%' OR c.nome LIKE '%$t%' OR c.cognome LIKE '%$t%'";
        }
        
        // Ordino per data di vendita, dalla più recente
        $sql .= " ORDER BY v.data_vendita DESC";
        return $this->EseguiQuery($sql);
    }

    // Prendo i dati di una singola vendita usando il suo ID
    public function GetVenditaById($id){
        $res = $this->EseguiQuery("SELECT * FROM vendite WHERE id = " . (int)$id);
        return $res[0] ?? null;
    }

    // Salva una vendita e aggiorna automaticamente lo stato dell'auto
    public function SalvaVendita($dati){
        // Preparo tutti i dati della vendita
        $id_auto = (int)$dati['id_automobile'];
        $id_clie = (int)$dati['id_cliente'];
        $data = $this->db->real_escape_string($dati['data_vendita']);
        $prezzo = (float)$dati['prezzo_finale'];
        $metodo = $this->db->real_escape_string($dati['metodo_pagamento']);
        $venditore = $this->db->real_escape_string($dati['venditore_responsabile']);
        $stato = $this->db->real_escape_string($dati['stato_contratto']);

        // Se l'ID esiste aggiorno la vendita esistente
        if($dati['id'] > 0){
            $sql = "UPDATE vendite SET id_automobile='$id_auto', id_cliente='$id_clie', data_vendita='$data',
                    prezzo_finale='$prezzo', metodo_pagamento='$metodo', venditore_responsabile='$venditore', stato_contratto='$stato'
                    WHERE id=" . (int)$dati['id'];
        } else {
            // Altrimenti inserisco una nuova vendita
            $sql = "INSERT INTO vendite (id_automobile, id_cliente, data_vendita, prezzo_finale, metodo_pagamento, venditore_responsabile, stato_contratto)
                    VALUES ('$id_auto', '$id_clie', '$data', '$prezzo', '$metodo', '$venditore', '$stato')";
        }

        // Se il salvataggio va a buon fine, aggiorno anche lo stato dell'auto
        if($this->db->query($sql)){
            // Se il contratto è annullato l'auto torna disponibile, altrimenti diventa venduta
            if($stato == 'annullato'){
                $stato_auto = 'disponibile';
            } else {
                $stato_auto = 'venduta';
            }
            $this->db->query("UPDATE automobili SET stato = '$stato_auto' WHERE id = $id_auto");
            return true;
        }
        return false;
    }

    // Cancella una vendita e rimette automaticamente l'auto come disponibile
    public function EliminaVendita($id){
        // Prima di cancellare, recupero i dati della vendita
        $v = $this->GetVenditaById($id);
        // Se la vendita esiste, rimetto l'auto come disponibile
        if($v){
            $this->db->query("UPDATE automobili SET stato = 'disponibile' WHERE id = " . $v->id_automobile);
        }
        // Poi cancello la vendita
        return $this->db->query("DELETE FROM vendite WHERE id = " . (int)$id);
    }

    // ==================== FUNZIONE DI SUPPORTO ====================

    // Esegue una query SQL e trasforma i risultati in un array di oggetti
    // Così è più facile usare i dati nelle altre pagine
    private function EseguiQuery($sql){
        $res = $this->db->query($sql);
        $lista = [];
        // Se la query ha funzionato, prendo tutti i risultati uno per uno
        if($res){
            while($riga = $res->fetch_object()){
                $lista[] = $riga;
            }
        }
        return $lista;
    }
    // ==================== SEZIONE UTENTI ====================

    // Metodo per il login di un utente
    public function LoginUtente($username, $password) {
        $username_clean = $this->db->real_escape_string($username);
        $res = $this->EseguiQuery("SELECT * FROM utenti WHERE username = '$username_clean'");
        
        if (count($res) > 0) {
            $user = $res[0];
            // Controllo prima se è un hash valido, altrimenti controllo se la password corrisponde in chiaro (per i vecchi utenti)
            if (password_verify($password, $user->password) || $password === $user->password) {
                // Se la password era corretta ma salvata in chiaro, la aggiorno generando l'hash sicuro
                if ($password === $user->password && !password_verify($password, $user->password)) {
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $this->db->query("UPDATE utenti SET password = '$new_hash' WHERE id = " . $user->id);
                    $user->password = $new_hash;
                }
                return $user;
            }
        }
        return null;
    }

    // Metodo per registrare un nuovo utente (ruolo di default 'normale')
    public function RegistraUtente($username, $password) {
        $username_clean = $this->db->real_escape_string($username);
        
        // Verifica se l'utente esiste già
        $check = $this->EseguiQuery("SELECT id FROM utenti WHERE username = '$username_clean'");
        if (count($check) > 0) {
            return false; // Utente già esistente
        }
        
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepared statement per sicurezza (anche se per username abbiamo fatto escape)
        $stmt = $this->db->prepare("INSERT INTO utenti (username, password, ruolo) VALUES (?, ?, 'normale')");
        if ($stmt) {
            $stmt->bind_param("ss", $username_clean, $password_hash);
            $success = $stmt->execute();
            $stmt->close();
            return $success;
        }
        return false;
    }

    // Metodo per recuperare tutti gli utenti (usato dalla lista admin)
    public function GetUtenti() {
        return $this->EseguiQuery("SELECT id, username, password, ruolo FROM utenti ORDER BY id ASC");
    }

    // Metodo per eliminare un utente (modificato per eliminare chiunque tranne l'admin stesso che esegue l'azione e per proteggere il Super Admin ID 1)
    public function EliminaUtente($id) {
        if ($id == 1) return false; // Il Super Admin è intoccabile
        return $this->db->query("DELETE FROM utenti WHERE id = " . (int)$id);
    }

    // Metodo per cambiare il ruolo di un utente
    public function CambiaRuolo($id, $nuovo_ruolo) {
        if ($id == 1) return false; // Il Super Admin è intoccabile
        if ($nuovo_ruolo === 'admin' || $nuovo_ruolo === 'normale') {
            $stmt = $this->db->prepare("UPDATE utenti SET ruolo = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("si", $nuovo_ruolo, $id);
                $success = $stmt->execute();
                $stmt->close();
                return $success;
            }
        }
        return false;
    }

    // Ricava l'ID di un utente partendo dal suo username
    public function GetIdByUsername($username) {
        $stmt = $this->db->prepare("SELECT id FROM utenti WHERE username = ?");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $stmt->close();
                return $row['id'];
            }
            $stmt->close();
        }
        return null;
    }

    // Metodo per permettere a un utente loggato di cambiare la propria password
    public function CambiaPassword($id_utente, $vecchia_password, $nuova_password) {
        $res = $this->EseguiQuery("SELECT password FROM utenti WHERE id = " . (int)$id_utente);
        if (count($res) > 0) {
            $user_pass = $res[0]->password;
            // Controlliamo se la vecchia password è corretta (supportiamo sia l'hash sicuro sia quella in chiaro)
            if (password_verify($vecchia_password, $user_pass) || $vecchia_password === $user_pass) {
                $new_hash = password_hash($nuova_password, PASSWORD_DEFAULT);
                $stmt = $this->db->prepare("UPDATE utenti SET password = ? WHERE id = ?");
                if ($stmt) {
                    $stmt->bind_param("si", $new_hash, $id_utente);
                    $success = $stmt->execute();
                    $stmt->close();
                    return $success;
                }
            }
        }
        return false;
    }

    // Metodo per permettere a un amministratore di cambiare la password di qualsiasi utente
    public function CambiaPasswordAdmin($id_utente, $nuova_password) {
        if ($id_utente == 1 && (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1)) {
            return false; // Solo il Super Admin può cambiare la propria password da queste funzioni
        }
        
        $new_hash = password_hash($nuova_password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE utenti SET password = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $new_hash, $id_utente);
            $success = $stmt->execute();
            $stmt->close();
            return $success;
        }
        return false;
    }

}

// Creo subito un'istanza della classe DB così posso usarla in tutti i file
$db = new DB();
?>