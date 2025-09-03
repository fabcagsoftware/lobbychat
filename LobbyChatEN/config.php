<?php
// LOBBYCHAT CONFIGURATION
// This file contains all configurable settings

// General settings
$config = [
    // Automatic message cleanup (in seconds)
    'cleanup_interval' => 90 * 24 * 60 * 60, // 90 days
    
    // Anti-spam settings
    'anti_spam' => [
        'max_messages_per_30s' => 2,       // Maximum 2 messages in 30 seconds
        'max_consecutive_messages' => 5,    // Maximum 5 consecutive messages
        'cooldown_period' => 30,            // Cooldown period in seconds
    ],
    
    // Chat settings
    'message_refresh_interval' => 1000,     // Refresh messages every 1 second
    'max_message_length' => 500,            // Maximum message length
    
    // Security settings
    'min_password_length' => 6,
    'min_username_length' => 3,
    
    // Admin settings
    'admin_usernames' => ['admin', 'administrator', 'moderator'],
];

// Do not modify beyond this line
return $config;
?>