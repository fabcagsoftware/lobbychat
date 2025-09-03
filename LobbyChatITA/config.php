<?php
// CONFIGURAZIONE LOBBYCHAT
// Questo file contiene tutte le impostazioni configurabili

// Impostazioni generali
$config = [
    // Pulizia automatica messaggi (in secondi)
    'cleanup_interval' => 90 * 24 * 60 * 60, // 90 giorni
    
    // Impostazioni anti-spam
    'anti_spam' => [
        'max_messages_per_30s' => 2,       // Massimo 2 messaggi in 30 secondi
        'max_consecutive_messages' => 5,    // Massimo 5 messaggi consecutivi
        'cooldown_period' => 30,            // Periodo di raffreddamento in secondi
    ],
    
    // Impostazioni chat
    'message_refresh_interval' => 1000,     // Aggiornamento messaggi ogni 1 secondo
    'max_message_length' => 500,            // Lunghezza massima messaggio
    
    // Impostazioni sicurezza
    'min_password_length' => 6,
    'min_username_length' => 3,
    
    // Impostazioni admin
    'admin_usernames' => ['admin', 'administrator', 'moderatore'],
];

// Non modificare oltre questa linea
return $config;
?>