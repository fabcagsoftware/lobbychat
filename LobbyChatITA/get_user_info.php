<?php
header('Content-Type: application/json');

$users = [];
if (file_exists('users.json')) {
    $users_data = file_get_contents('users.json');
    $users = json_decode($users_data, true) ?: [];
}

$username = isset($_GET['username']) ? $_GET['username'] : '';

$user_info = null;
foreach ($users as $user) {
    if ($user['username'] === $username) {
        $user_info = $user;
        break;
    }
}

if ($user_info) {
    echo json_encode(['success' => true, 'user' => $user_info]);
} else {
    echo json_encode(['success' => false, 'message' => 'Utente non trovato']);
}
?>