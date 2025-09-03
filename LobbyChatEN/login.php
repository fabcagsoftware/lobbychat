<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($username) || empty($password)) {
        header('Location: index.php?error=' . urlencode('Enter username and password'));
        exit;
    }
    
    // Read users
    $users = [];
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
    }
    
    // Find the user
    $user_found = false;
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            $user_found = true;
            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Login successful
                $_SESSION['user'] = $username;
                $_SESSION['login_time'] = time();
                
                // Redirect to chat
                header('Location: chat.php');
                exit;
            } else {
                // Wrong password
                header('Location: index.php?error=' . urlencode('Wrong password'));
                exit;
            }
        }
    }
    
    if (!$user_found) {
        header('Location: index.php?error=' . urlencode('User not found'));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>