<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validazione
    if (empty($username) || empty($password)) {
        header('Location: index.php?error=' . urlencode('Inserisci username e password'));
        exit;
    }
    
    // Leggi gli utenti
    $users = [];
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
    }
    
    // Cerca l'utente
    $user_found = false;
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            $user_found = true;
            // Verifica la password
            if (password_verify($password, $user['password_hash'])) {
                // Login riuscito
                $_SESSION['user'] = $username;
                $_SESSION['login_time'] = time();
                
                // Reindirizza alla chat
                header('Location: chat.php');
                exit;
            } else {
                // Password errata
                header('Location: index.php?error=' . urlencode('Password errata'));
                exit;
            }
        }
    }
    
    if (!$user_found) {
        header('Location: index.php?error=' . urlencode('Utente non trovato'));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>