<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header('HTTP/1.1 401 Unauthorized');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reported_user = $_POST['reported_user'];
    $reported_message = $_POST['reported_message'];
    $reported_date = $_POST['reported_date'];
    $reported_time = $_POST['reported_time'];
    $reporter = $_SESSION['user'];
    
    // Create the report entry
    $report = [
        'reported_user' => $reported_user,
        'reported_message' => $reported_message,
        'reported_date' => $reported_date,
        'reported_time' => $reported_time,
        'reporter' => $reporter,
        'report_time' => date('d/m/Y H:i:s')
    ];
    
    // Save the report to a file
    $report_data = json_encode($report) . PHP_EOL;
    
    if (file_put_contents('reports.txt', $report_data, FILE_APPEND | LOCK_EX)) {
        header('HTTP/1.1 200 OK');
        echo 'Report sent successfully';
    } else {
        header('HTTP/1.1 500 Internal Server Error');
        echo 'Error saving the report';
    }
} else {
    header('HTTP/1.1 405 Method Not Allowed');
    echo 'Method not allowed';
}
?>