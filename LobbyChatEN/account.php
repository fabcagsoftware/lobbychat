<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php?error=' . urlencode('Unauthorized access'));
    exit;
}

$username = $_SESSION['user'];
$message = '';

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $message = '<div class="error">All fields are required</div>';
    } elseif ($new_password !== $confirm_password) {
        $message = '<div class="error">New passwords do not match</div>';
    } elseif (strlen($new_password) < 6) {
        $message = '<div class="error">The new password must be at least 6 characters long</div>';
    } else {
        // Read users
        $users = [];
        if (file_exists('users.json')) {
            $users_data = file_get_contents('users.json');
            $users = json_decode($users_data, true) ?: [];
        }
        
        // Find the current user
        $user_index = -1;
        foreach ($users as $index => $user) {
            if ($user['username'] === $username) {
                $user_index = $index;
                break;
            }
        }
        
        if ($user_index !== -1 && password_verify($current_password, $users[$user_index]['password_hash'])) {
            // Update the password
            $users[$user_index]['password_hash'] = password_hash($new_password, PASSWORD_DEFAULT);
            
            // Save to JSON file
            if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
                $message = '<div class="success">Password changed successfully!</div>';
            } else {
                $message = '<div class="error">Error saving. Please try again.</div>';
            }
        } else {
            $message = '<div class="error">Current password is incorrect</div>';
        }
    }
}

// Handle account deletion
if (isset($_POST['delete_account'])) {
    $delete_password = $_POST['delete_password'];
    
    if (empty($delete_password)) {
        $message = '<div class="error">Enter your password to delete the account</div>';
    } else {
        // Read users
        $users = [];
        if (file_exists('users.json')) {
            $users_data = file_get_contents('users.json');
            $users = json_decode($users_data, true) ?: [];
        }
        
        // Find the current user
        $user_index = -1;
        foreach ($users as $index => $user) {
            if ($user['username'] === $username) {
                $user_index = $index;
                break;
            }
        }
        
        if ($user_index !== -1 && password_verify($delete_password, $users[$user_index]['password_hash'])) {
            // Remove the user
            array_splice($users, $user_index, 1);
            
            // Save to JSON file
            if (file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT))) {
                // Logout and redirect
                session_destroy();
                header('Location: index.php?success=' . urlencode('Account deleted successfully'));
                exit;
            } else {
                $message = '<div class="error">Error during deletion. Please try again.</div>';
            }
        } else {
            $message = '<div class="error">Incorrect password</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LobbyChat - Account Management</title>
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
            <h1>LobbyChat - Account Management</h1>
        </div>
        
        <div class="content">
            <div class="user-welcome">
                <h2>Welcome, <?php echo htmlspecialchars($username); ?></h2>
                <p>From here you can manage your account</p>
            </div>
            
            <?php echo $message; ?>
            
            <!-- Change Password -->
            <div class="form-section">
                <h3>Change Password</h3>
                <form method="post">
                    <div class="form-control">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-control">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-control">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit" name="change_password" class="btn">Change Password</button>
                </form>
            </div>
            
            <!-- Delete Account -->
            <div class="form-section">
                <h3>Delete Account</h3>
                <p style="color: #f44336; margin-bottom: 15px;">
                    Warning: this action is irreversible. All your data will be permanently deleted.
                </p>
                <form method="post" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                    <div class="form-control">
                        <label for="delete_password">Enter your password to confirm</label>
                        <input type="password" id="delete_password" name="delete_password" required>
                    </div>
                    <button type="submit" name="delete_account" class="btn btn-danger">Delete Account</button>
                </form>
            </div>
            
            <a href="chat.php" class="back-link">← Back to Chat</a>
        </div>
    </div>
</body>
</html>
