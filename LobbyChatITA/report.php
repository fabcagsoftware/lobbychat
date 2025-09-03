<?php
session_start();

// Controlla se l'utente è loggato
if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reported_user = isset($_POST['reported_user']) ? $_POST['reported_user'] : '';
    $reported_message = isset($_POST['reported_message']) ? $_POST['reported_message'] : '';
    $reported_date = isset($_POST['reported_date']) ? $_POST['reported_date'] : '';
    $reported_time = isset($_POST['reported_time']) ? $_POST['reported_time'] : '';
    $reporter = isset($_POST['reporter']) ? $_POST['reporter'] : '';
    
    // Ottieni l'IP del segnalante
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
    
    $reporter_ip = getRealUserIP();
    $report_date = date('Y-m-d H:i:s');
    
    // Ottieni l'IP dell'utente segnalato dal database
    $reported_user_ip = "Non disponibile";
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
        
        foreach ($users as $user) {
            if ($user['username'] === $reported_user) {
                $reported_user_ip = $user['ip_address'];
                break;
            }
        }
    }
    
    // Formatta la segnalazione
    $reportData = "[" . $report_date . "] Segnalazione da: " . $reporter . " (IP: " . $reporter_ip . ")\n";
    $reportData .= "Utente segnalato: " . $reported_user . " (IP: " . $reported_user_ip . ")\n";
    $reportData .= "Messaggio segnalato: '" . $reported_message . "'\n";
    $reportData .= "Data originale: " . $reported_date . " " . $reported_time . "\n";
    $reportData .= "--------------------------------------------------\n";
    
    // Salva la segnalazione nel file
    if (file_put_contents('warnings.txt', $reportData, FILE_APPEND | LOCK_EX)) {
        echo "Segnalazione inviata con successo";
    } else {
        echo "Errore durante l'invio della segnalazione";
    }
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}
?>