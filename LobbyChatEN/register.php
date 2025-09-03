<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        header('Location: index.php?error=' . urlencode('All fields are required'));
        exit;
    }
    
    if ($password !== $confirm_password) {
        header('Location: index.php?error=' . urlencode('Passwords do not match'));
        exit;
    }
    
    // Check if the user accepted the terms
    if (!isset($_POST['accept_terms'])) {
        header('Location: index.php?error=' . urlencode('You must accept the terms and conditions'));
        exit;
    }
    
    // Include configuration
    $config = include 'config.php';
    
    if (strlen($username) < $config['min_username_length']) {
        header('Location: index.php?error=' . urlencode('Username must be at least ' . $config['min_username_length'] . ' characters long'));
        exit;
    }
    
    if (strlen($password) < $config['min_password_length']) {
        header('Location: index.php?error=' . urlencode('Password must be at least ' . $config['min_password_length'] . ' characters long'));
        exit;
    }
    
    // Check if the username contains only allowed characters
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        header('Location: index.php?error=' . urlencode('Username can only contain letters, numbers, and underscores'));
        exit;
    }
    
    // Read existing users
    $users = [];
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
    }
    
    // Check if the username already exists
    foreach ($users as $user) {
        if ($user['username'] === $username) {
            header('Location: index.php?error=' . urlencode('Username already exists'));
            exit;
        }
    }
    
    // Get the user's IP address
    $ip_address = $_SERVER['REMOTE_ADDR'];
    
    // Create the new user
    $new_user = [
        'username' => $username,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'ip_address' => $ip_address,
        'registration_date' => date('d/m/Y H:i:s')
    ];
    
    // Add the new user to the list
    $users[] = $new_user;
    
    // Save to JSON file
    if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
        // Registration successful
        $_SESSION['user'] = $username;
        $_SESSION['login_time'] = time();
        
        // Redirect to chat
        header('Location: chat.php');
        exit;
    } else {
        header('Location: index.php?error=' . urlencode('Error during registration. Please try again.'));
        exit;
    }
} else {
    header('Location: index.php');
    exit;
}
?>