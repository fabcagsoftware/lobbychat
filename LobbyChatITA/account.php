<?php
session_start();

// Controlla se l'utente è loggato
if (!isset($_SESSION['user'])) {
    header('Location: index.php?error=' . urlencode('Accesso non autorizzato'));
    exit;
}

$username = $_SESSION['user'];
$message = '';

// Gestione modifica password
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = '<div class="error">Tutti i campi sono obbligatori</div>';
    } elseif ($new_password !== $confirm_password) {
        $message = '<div class="error">Le nuove password non coincidono</div>';
    } elseif (strlen($new_password) < 6) {
        $message = '<div class="error">La nuova password deve essere di almeno 6 caratteri</div>';
    } else {
        // Leggi gli utenti
        $users = [];
        if (file_exists('users.json')) {
            $users_data = file_get_contents('users.json');
            $users = json_decode($users_data, true) ?: [];
        }
        
        // Trova l'utente corrente
        $user_index = -1;
        foreach ($users as $index => $user) {
            if ($user['username'] === $username) {
                $user_index = $index;
                break;
            }
        }
        
        if ($user_index !== -1 && password_verify($current_password, $users[$user_index]['password_hash'])) {
            // Aggiorna la password
            $users[$user_index]['password_hash'] = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Salva nel file JSON
            if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
                $message = '<div class="success">Password modificata con successo!</div>';
            } else {
                $message = '<div class="error">Errore durante il salvataggio. Riprova.</div>';
            }
        } else {
            $message = '<div class="error">Password corrente errata</div>';
        }
    }
}

// Gestione eliminazione account
if (isset($_POST['delete_account'])) {
    $delete_password = $_POST['delete_password'];
    
    if (empty($delete_password)) {
        $message = '<div class="error">Inserisci la password per eliminare l\'account</div>';
    } else {
        // Leggi gli utenti
        $users = [];
        if (file_exists('users.json')) {
            $users_data = file_get_contents('users.json');
            $users = json_decode($users_data, true) ?: [];
        }
        
        // Trova l'utente corrente
        $user_index = -1;
        foreach ($users as $index => $user) {
            if ($user['username'] === $username) {
                $user_index = $index;
                break;
            }
        }
        
        if ($user_index !== -1 && password_verify($delete_password, $users[$user_index]['password_hash'])) {
            // Rimuovi l'utente
            array_splice($users, $user_index, 1);
            
            // Salva nel file JSON
            if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
                // Logout e reindirizzamento
                session_destroy();
                header('Location: index.php?success=' . urlencode('Account eliminato con successo'));
                exit;
            } else {
                $message = '<div class="error">Errore durante l\'eliminazione. Riprova.</div>';
            }
        } else {
            $message = '<div class="error">Password errata</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LobbyChat - Gestione Account</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            width: 500px;
            max-width: 100%;
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            padding: 20px 0;
            text-align: center;
        }
        
        .header h1 {
            color: white;
            font-weight: 600;
            font-size: 24px;
        }
        
        .content {
            padding: 30px;
        }
        
        .user-welcome {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .user-welcome h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .form-section {
            margin-bottom: 30px;
            padding: 20px;
            border: 1px solid #e1e5eb;
            border-radius: 8px;
        }
        
        .form-section h3 {
            margin-bottom: 15px;
            color: #6e8efb;
            padding-bottom: 10px;
            border-bottom: 1px solid #e1e5eb;
        }
        
        .form-control {
            margin-bottom: 15px;
        }
        
        .form-control label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-control input {
            border: 2px solid #f0f0f0;
            border-radius: 5px;
            display: block;
            font-size: 14px;
            padding: 10px;
            width: 100%;
        }
        
        .form-control input:focus {
            outline: none;
            border-color: #a777e3;
        }
        
        .btn {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            border: none;
            border-radius: 5px;
            color: white;
            display: block;
            font-size: 14px;
            padding: 10px 15px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-danger {
            background: linear-gradient(to right, #ff6b6b, #ee5a52);
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #6e8efb;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }
        
        .error {
            background-color: #ffebee;
            color: #f44336;
            border: 1px solid #f44336;
        }
        
        .success {
            background-color: #e8f5e9;
            color: #4caf50;
            border: 1px solid #4caf50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LobbyChat - Gestione Account</h1>
        </div>
        
        <div class="content">
            <div class="user-welcome">
                <h2>Benvenuto, <?php echo htmlspecialchars($username); ?></h2>
                <p>Da qui puoi gestire il tuo account</p>
            </div>
            
            <?php echo $message; ?>
            
            <!-- Modifica Password -->
            <div class="form-section">
                <h3>Modifica Password</h3>
                <form method="post">
                    <div class="form-control">
                        <label for="current_password">Password Attuale</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-control">
                        <label for="new_password">Nuova Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-control">
                        <label for="confirm_password">Conferma Nuova Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn">Modifica Password</button>
                </form>
            </div>
            
            <!-- Eliminazione Account -->
            <div class="form-section">
                <h3>Elimina Account</h3>
                <p style="color: #f44336; margin-bottom: 15px;">
                    Attenzione: questa azione è irreversibile. Tutti i tuoi dati verranno cancellati permanentemente.
                </p>
                <form method="post" onsubmit="return confirm('Sei sicuro di voler eliminare il tuo account? Questa azione non può essere annullata.');">
                    <div class="form-control">
                        <label for="delete_password">Inserisci la tua password per confermare</label>
                        <input type="password" id="delete_password" name="delete_password" required>
                    </div>
                    <button type="submit" name="delete_account" class="btn btn-danger">Elimina Account</button>
                </form>
            </div>
            
            <a href="chat.php" class="back-link">← Torna alla Chat</a>
        </div>
    </div>
</body>
</html>