<?php
// Includi configurazione
$config = include 'config.php';

// Funzione per ottenere l'IP reale dell'utente
function getRealUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $accept_terms = isset($_POST['accept_terms']) ? true : false;
    
    // Validazione usando la configurazione
    if (empty($username) || empty($password) || empty($confirm_password)) {
        header('Location: index.php?error=' . urlencode('Tutti i campi sono obbligatori'));
        exit;
    }
    
    if (!$accept_terms) {
        header('Location: index.php?error=' . urlencode('Devi accettare i termini e condizioni per registrarti'));
        exit;
    }
    
    if ($password !== $confirm_password) {
        header('Location: index.php?error=' . urlencode('Le password non coincidono'));
        exit;
    }
    
    if (strlen($username) < $config['min_username_length']) {
        header('Location: index.php?error=' . urlencode('L\'username deve essere di almeno ' . $config['min_username_length'] . ' caratteri'));
        exit;
    }
    
    if (strlen($password) < $config['min_password_length']) {
        header('Location: index.php?error=' . urlencode('La password deve essere di almeno ' . $config['min_password_length'] . ' caratteri'));
        exit;
    }
    
    // Leggi gli utenti esistenti
    $users = [];
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
    }
    
    // Controlla se l'username esiste già
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            header('Location: index.php?error=' . urlencode('Username già esistente'));
            exit;
        }
    }
    
    // Crea hash della password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Ottieni l'IP dell'utente
    $ip_address = getRealUserIP();
    
    // Aggiungi il nuovo utente
    $new_user = [
        'username' => $username,
        'password_hash' => $password_hash,
        'ip_address' => $ip_address,
        'registration_date' => date('Y-m-d H:i:s'),
        'terms_accepted' => true,
        'terms_accepted_date' => date('Y-m-d H:i:s'),
        'is_admin' => in_array($username, $config['admin_usernames']) // Auto-admin per usernames specificati
    ];
    
    $users[] = $new_user;
    
    // Salva nel file JSON
    if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
        header('Location: index.php?success=' . urlencode('Registrazione completata! Ora puoi accedere.'));
        exit;
    } else {
        header('Location: index.php?error=' . urlencode('Errore durante la registrazione. Riprova.'));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>