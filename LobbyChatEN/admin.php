<?php
session_start();

// Warning message to remind you to implement security in the future
$security_warning = "<div style='background-color: #fff3cd; color: #856404; padding: 15px; border: 1px solid #ffeaa7; border-radius: 5px; margin-bottom: 20px;'>
<strong>SECURITY WARNING:</strong> This page is currently accessible without authentication because the site is in testing phase. Remember to implement an authentication system before final deployment.
</div>";

$message = '';
$users = [];

// Load users
if (file_exists('users.json')) {
    $users_data = file_get_contents('users.json');
    $users = json_decode($users_data, true) ?: [];
}

// Handle user deletion
if (isset($_POST['delete_user'])) {
    $user_to_delete = $_POST['user_to_delete'];
    
    $updated_users = array_filter($users, function($user) use ($user_to_delete) {
        return $user['username'] !== $user_to_delete;
    });
    
    if (file_put_contents('users.json', json_encode(array_values($updated_users), JSON_PRETTY_PRINT))) {
        $message = '<div class="success">User deleted successfully!</div>';
        $users = array_values($updated_users);
    } else {
        $message = '<div class="error">Error deleting user.</div>';
    }
}

// Handle user suspension
if (isset($_POST['suspend_user'])) {
    $user_to_suspend = $_POST['user_to_suspend'];
    $suspension_duration = (int)$_POST['suspension_duration'];
    
    $suspension_time = time() + $suspension_duration;
    
    foreach ($users as &$user) {
        if ($user['username'] === $user_to_suspend) {
            $user['suspended_until'] = $suspension_time;
            break;
        }
    }
    
    if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
        $message = '<div class="success">User suspended successfully!</div>';
    } else {
        $message = '<div class="error">Error suspending user.</div>';
    }
}

// Handle sending message
if (isset($_POST['send_message'])) {
    $user_to_message = $_POST['user_to_message'];
    $admin_message = $_POST['admin_message'];
    
    $messageData = "Admin|Administrative message for $user_to_message: $admin_message|" . date('d/m/Y') . "|" . date('H:i:s') . "\n";
    file_put_contents('messages.txt', $messageData, FILE_APPEND | LOCK_EX);
    
    $message = '<div class="success">Message sent successfully!</div>';
}

// Filter and sort users
$search = isset($_GET['search']) ? strtolower($_GET['search']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'username';

$filtered_users = array_filter($users, function($user) use ($search) {
    return empty($search) || strpos(strtolower($user['username']), $search) !== false;
});

usort($filtered_users, function($a, $b) use ($sort) {
    if ($sort === 'registration_date') {
        return strtotime($a[$sort]) - strtotime($b[$sort]);
    }
    return strcmp($a[$sort], $b[$sort]);
});

// Suspension options
$suspension_options = [
    3600 => '1 hour',
    10800 => '3 hours',
    21600 => '6 hours',
    43200 => '12 hours',
    86400 => '24 hours',
    259200 => '3 days',
    604800 => '7 days',
    1209600 => '14 days',
    2592000 => '30 days',
    5184000 => '60 days'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LobbyChat - Admin Panel (TEST)</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 28px;
            font-weight: 600;
        }
        
        .admin-actions {
            display: flex;
            justify-content: space-between;
            padding: 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #e1e5eb;
        }
        
        .search-box {
            display: flex;
            align-items: center;
        }
        
        .search-box input {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-right: 10px;
        }
        
        .search-box button {
            background: #6e8efb;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;

        }
        
        .sort-options select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .content {
            padding: 20px;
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
        
        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .users-table th, .users-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .users-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .users-table tr:hover {
            background-color: #f5f7fb;
        }
        
        .action-btn {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .view-password {
            background: #17a2b8;
            color: white;
        }
        
        .delete-user {
            background: #dc3545;
            color: white;
        }
        
        .suspend-user {
            background: #ffc107;
            color: black;
        }
        
        .message-user {
            background: #28a745;
            color: white;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 80%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: black;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .submit-btn {
            background: #6e8efb;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #6e8efb;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .suspended {
            color: #dc3545;
            font-weight: bold;
        }
        
        .test-warning {
            background-color: #fff3cd;
            color: #856404;
            padding: 15px;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LobbyChat - Admin Panel (TEST)</h1>
            <p>Test mode - Free access</p>
        </div>
        
        <div class="test-warning">
            <strong>TEST MODE:</strong> This page is accessible without authentication. Remember to implement security in production.
        </div>
        
        <?php echo $security_warning; ?>
        
        <div class="admin-actions">
            <div class="search-box">
                <form method="GET" action="admin.php">
                    <input type="text" name="search" placeholder="Search user..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit">Search</button>
                </form>
            </div>
            
            <div class="sort-options">
                <form method="GET" action="admin.php">
                    <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                    <select name="sort" onchange="this.form.submit()">
                        <option value="username" <?php echo $sort === 'username' ? 'selected' : ''; ?>>Sort by Username</option>
                        <option value="registration_date" <?php echo $sort === 'registration_date' ? 'selected' : ''; ?>>Sort by Registration Date</option>
                    </select>
                </form>
            </div>
        </div>
        
        <div class="content">
            <?php echo $message; ?>
            
            <h2>Registered Users (<?php echo count($filtered_users); ?>)</h2>
            
            <?php if (count($filtered_users) > 0): ?>
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Registration IP</th>
                            <th>Registration Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($filtered_users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><?php echo htmlspecialchars($user['ip_address']); ?></td>
                                <td><?php echo htmlspecialchars($user['registration_date']); ?></td>
                                <td>
                                    <?php if (isset($user['suspended_until']) && $user['suspended_until'] > time()): ?>
                                        <span class="suspended">Suspended until <?php echo date('d/m/Y H:i:s', $user['suspended_until']); ?></span>
                                    <?php else: ?>
                                        Active
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="action-btn view-password" onclick="viewPassword('<?php echo $user['username']; ?>')">View Password</button>
                                    <button class="action-btn suspend-user" onclick="openSuspendModal('<?php echo $user['username']; ?>')">Suspend</button>
                                    <button class="action-btn message-user" onclick="openMessageModal('<?php echo $user['username']; ?>')">Message</button>
                                    <button class="action-btn delete-user" onclick="deleteUser('<?php echo $user['username']; ?>')">Delete</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
            
            <a href="chat.php" class="back-link">← Back to Chat</a>
        </div>
    </div>
    
    <!-- Modal for user suspension -->
    <div id="suspendModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('suspendModal')">&times;</span>
            <h2>Suspend User</h2>
            <form method="POST" action="admin.php">
                <input type="hidden" id="suspendUser" name="user_to_suspend" value="">
                <div class="form-group">
                    <label for="suspension_duration">Suspension duration:</label>
                    <select id="suspension_duration" name="suspension_duration" required>
                        <?php foreach ($suspension_options as $value => $label): ?>
                            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="suspend_user" class="submit-btn">Confirm Suspension</button>
            </form>
        </div>
    </div>
    
    <!-- Modal for sending message -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('messageModal')">&times;</span>
            <h2>Send Message to User</h2>
            <form method="POST" action="admin.php">
                <input type="hidden" id="messageUser" name="user_to_message" value="">
                <div class="form-group">
                    <label for="admin_message">Message:</label>
                    <textarea id="admin_message" name="admin_message" required placeholder="Enter message for the user..."></textarea>
                </div>
                <button type="submit" name="send_message" class="submit-btn">Send Message</button>
            </form>
        </div>
    </div>
    
    <script>
        function viewPassword(username) {
            if (confirm('Are you sure you want to view the password of ' + username + '?')) {
                // Send a request to get user info
                fetch('get_user_info.php?username=' + encodeURIComponent(username))
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Username: ' + data.user.username + '\nPassword Hash: ' + data.user.password_hash + '\n\nNote: Passwords are encrypted and cannot be viewed in plain text.');
                        } else {
                            alert('Error retrieving user information.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('An error occurred while retrieving the information.');
                    });
            }
        }
        
        function deleteUser(username) {
            if (confirm('Are you sure you want to delete the user ' + username + '? This action is irreversible.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'admin.php';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'user_to_delete';
                input.value = username;
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function openSuspendModal(username) {
            document.getElementById('suspendUser').value = username;
            document.getElementById('suspendModal').style.display = 'block';
        }
        
        function openMessageModal(username) {
            document.getElementById('messageUser').value = username;
            document.getElementById('messageModal').style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close the modal if clicked outside of it
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
