<?php
session_start();

// Includi configurazione
$config = include 'config.php';

// Controlla se l'utente è loggato
if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

// Funzione per la pulizia automatica dei messaggi
function cleanOldMessages($cleanup_interval) {
    $messagesFile = 'messages.txt';
    $cleanupFile = 'last_cleanup.txt';
    
    // Verifica se è necessario eseguire la pulizia
    $lastCleanup = file_exists($cleanupFile) ? (int)file_get_contents($cleanupFile) : 0;
    $currentTime = time();
    
    if (($currentTime - $lastCleanup) >= $cleanup_interval) {
        // Leggi tutti i messaggi
        $allMessages = file_exists($messagesFile) ? file($messagesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
        
        if (count($allMessages) > 1) {
            // Conserva il primo messaggio
            $firstMessage = array_shift($allMessages);
            
            // Svuota il file e riscrivi solo il primo messaggio
            file_put_contents($messagesFile, $firstMessage . PHP_EOL);
            
            // Aggiorna il timestamp dell'ultima pulizia
            file_put_contents($cleanupFile, $currentTime);
            
            // Registra l'evento di pulizia
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Pulizia automatica eseguita. Conservati 1 messaggio su " . (count($allMessages) + 1) . PHP_EOL;
            file_put_contents('cleanup_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
        }
    }
}

// Funzione per controllare lo spam
function checkSpam($username, $anti_spam_config) {
    $spamFile = 'spam_protection.json';
    $currentTime = time();
    
    // Carica dati protezione spam
    $spamData = [];
    if (file_exists($spamFile)) {
        $spamData = json_decode(file_get_contents($spamFile), true) ?: [];
    }
    
    // Inizializza dati utente se non esistono
    if (!isset($spamData[$username])) {
        $spamData[$username] = [
            'last_messages' => [],
            'consecutive_count' => 0,
            'last_message_time' => 0
        ];
    }
    
    $userData = &$spamData[$username];
    
    // 1. Controlla messaggi negli ultimi 30 secondi
    $recentMessages = array_filter($userData['last_messages'], function($time) use ($currentTime, $anti_spam_config) {
        return ($currentTime - $time) <= $anti_spam_config['cooldown_period'];
    });
    
    if (count($recentMessages) >= $anti_spam_config['max_messages_per_30s']) {
        return "Troppi messaggi inviati di recente. Attendi " . $anti_spam_config['cooldown_period'] . " secondi.";
    }
    
    // 2. Controlla messaggi consecutivi
    if ($currentTime - $userData['last_message_time'] < 5) { // Se l'ultimo messaggio è stato inviato meno di 5 secondi fa
        $userData['consecutive_count']++;
    } else {
        $userData['consecutive_count'] = 1;
    }
    
    if ($userData['consecutive_count'] > $anti_spam_config['max_consecutive_messages']) {
        return "Hai inviato troppi messaggi consecutivi. Attendi che qualcuno risponda.";
    }
    
    // Aggiorna dati utente
    $userData['last_messages'][] = $currentTime;
    $userData['last_message_time'] = $currentTime;
    
    // Mantieni solo gli ultimi 10 messaggi per efficienza
    if (count($userData['last_messages']) > 10) {
        $userData['last_messages'] = array_slice($userData['last_messages'], -10);
    }
    
    // Salva dati aggiornati
    file_put_contents($spamFile, json_encode($spamData, JSON_PRETTY_PRINT));
    
    return null; // Nessun errore spam
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? $_POST['username'] : 'Anonimo';
    $message = isset($_POST['message']) ? $_POST['message'] : '';
    
    // Verifica che l'utente che invia il messaggio corrisponda alla sessione
    if ($username !== $_SESSION['user']) {
        header('HTTP/1.1 403 Forbidden');
        exit;
    }
    
    // Controlla spam
    $spamError = checkSpam($username, $config['anti_spam']);
    if ($spamError) {
        header('HTTP/1.1 429 Too Many Requests');
        echo $spamError;
        exit;
    }
    
    // Esegui la pulizia se necessaria
    cleanOldMessages($config['cleanup_interval']);
    
    // Pulizia degli input per sicurezza
    $username = htmlspecialchars($username);
    $message = htmlspecialchars($message);
    
    // Controlla lunghezza messaggio
    if (strlen($message) > $config['max_message_length']) {
        header('HTTP/1.1 400 Bad Request');
        echo "Il messaggio è troppo lungo. Massimo " . $config['max_message_length'] . " caratteri consentiti.";
        exit;
    }
    
    if (!empty($message)) {
        // Data e ora corrente
        $date = date('d/m/Y');
        $time = date('H:i:s');
        
        // Formatta il messaggio
        $messageData = "$username|$message|$date|$time\n";
        
        // Salva il messaggio nel file
        file_put_contents('messages.txt', $messageData, FILE_APPEND | LOCK_EX);
        
        echo "Messaggio inviato con successo";
    } else {
        echo "Errore: messaggio vuoto";
    }
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}
?>