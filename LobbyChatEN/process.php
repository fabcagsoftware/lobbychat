<?php
session_start();

// Include configuration
$config = include 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

// Function for automatic message cleanup
function cleanOldMessages($cleanup_interval) {
    $messagesFile = 'messages.txt';
    $cleanupFile = 'last_cleanup.txt';
    
    // Check if cleanup is needed
    $lastCleanup = file_exists($cleanupFile) ? (int)file_get_contents($cleanupFile) : 0;
    $currentTime = time();
    
    if (($currentTime - $lastCleanup) >= $cleanup_interval) {
        // Read all messages
        $allMessages = file_exists($messagesFile) ? file($messagesFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
        
        if (count($allMessages) > 1) {
            // Keep the first message
            $firstMessage = array_shift($allMessages);
            
            // Empty the file and rewrite only the first message
            file_put_contents($messagesFile, $firstMessage . PHP_EOL);
            
            // Update the last cleanup timestamp
            file_put_contents($cleanupFile, $currentTime);
            
            // Log the cleanup event
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Automatic cleanup performed. Kept 1 message out of " . (count($allMessages) + 1) . PHP_EOL;
            file_put_contents('cleanup_log.txt', $logMessage, FILE_APPEND | LOCK_EX);
        }
    }
}

// Function to check for spam
function checkSpam($username, $anti_spam_config) {
    $spamFile = 'spam_protection.json';
    $currentTime = time();
    
    // Load spam protection data
    $spamData = [];
    if (file_exists($spamFile)) {
        $spamData = json_decode(file_get_contents($spamFile), true) ?: [];
    }
    
    // Initialize user data if it doesn't exist
    if (!isset($spamData[$username])) {
        $spamData[$username] = [
            'last_messages' => [],
            'consecutive_count' => 0,
            'last_message_time' => 0
        ];
    }
    
    $userData = &$spamData[$username];
    
    // 1. Check messages in the last 30 seconds
    $recentMessages = array_filter($userData['last_messages'], function($time) use ($currentTime, $anti_spam_config) {
        return ($currentTime - $time) <= $anti_spam_config['cooldown_period'];
    });
    
    if (count($recentMessages) >= $anti_spam_config['max_messages_per_30s']) {
        return "Too many messages sent recently. Wait " . $anti_spam_config['cooldown_period'] . " seconds.";
    }
    
    // 2. Check consecutive messages
    if ($currentTime - $userData['last_message_time'] < 5) { // If the last message was sent less than 5 seconds ago
        $userData['consecutive_count']++;
    } else {
        $userData['consecutive_count'] = 1;
    }
    
    if ($userData['consecutive_count'] > $anti_spam_config['max_consecutive_messages']) {
        return "You have sent too many consecutive messages. Wait for someone to respond.";
    }
    
    // Update user data
    $userData['last_messages'][] = $currentTime;
    $userData['last_message_time'] = $currentTime;
    
    // Keep only the last 10 messages for efficiency
    if (count($userData['last_messages']) > 10) {
        $userData['last_messages'] = array_slice($userData['last_messages'], -10);
    }
    
    // Save updated spam data
    file_put_contents($spamFile, json_encode($spamData, JSON_PRETTY_PRINT));
    
    return null;
}

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_SESSION['user'];
    $message = trim($_POST['message']);
    
    // Message validation
    if (empty($message)) {
        header('HTTP/1.1 400 Bad Request');
        echo 'Message cannot be empty';
        exit;
    }
    
    if (strlen($message) > $config['max_message_length']) {
        header('HTTP/1.1 400 Bad Request');
        echo 'Message is too long. Maximum ' . $config['max_message_length'] . ' characters allowed.';
        exit;
    }
    
    // Check for spam
    $spamCheck = checkSpam($username, $config['anti_spam']);
    if ($spamCheck !== null) {
        header('HTTP/1.1 429 Too Many Requests');
        echo $spamCheck;
        exit;
    }
    
    // Check if the user is suspended
    $users = [];
    if (file_exists('users.json')) {
        $users_data = file_get_contents('users.json');
        $users = json_decode($users_data, true) ?: [];
    }
    
    foreach ($users as $user) {
        if ($user['username'] === $username && isset($user['suspended_until']) && $user['suspended_until'] > time()) {
            $suspensionTime = date('d/m/Y H:i:s', $user['suspended_until']);
            header('HTTP/1.1 403 Forbidden');
            echo "Your account is suspended until $suspensionTime";
            exit;
        }
    }
    
    // Sanitize the message (prevent XSS)
    $message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    
    // Format the message: username|message|date|time
    $formattedMessage = $username . '|' . $message . '|' . date('d/m/Y') . '|' . date('H:i:s');
    
    // Save the message to the file
    if (file_put_contents('messages.txt', $formattedMessage . PHP_EOL, FILE_APPEND | LOCK_EX)) {
        // Perform automatic cleanup if necessary
        cleanOldMessages($config['cleanup_interval']);
        
        header('HTTP/1.1 200 OK');
        echo 'Message sent successfully';
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo 'Error saving the message';
    }
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    echo 'Method not allowed';
}
?>