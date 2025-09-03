<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LobbyChat - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            width: 400px;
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
        
        .form-container {
            padding: 30px 40px;
        }
        
        .form-control {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-control label {
            display: inline-block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-control input {
            border: 2px solid #f0f0f0;
            border-radius: 5px;
            display: block;
            font-size: 14px;
            padding: 12px;
            width: 100%;
        }
        
        .form-control input:focus {
            outline: none;
            border-color: #a777e3;
        }
        
        .form-container button {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            border: none;
            border-radius: 5px;
            color: white;
            display: block;
            font-size: 16px;
            padding: 12px;
            margin-top: 20px;
            width: 100%;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .form-container button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .switch-form {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
        }
        
        .switch-form a {
            color: #6e8efb;
            text-decoration: none;
            cursor: pointer;
        }
        
        .message {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        
        .error {
            background-color: #ffebee;
            color: #f44336;
        }
        
        .success {
            background-color: #e8f5e9;
            color: #4caf50;
        }

        /* Initially hidden registration form */
        #register-form {
            display: none;
        }
        
        /* Terms and Condition style */
        .terms {
            margin-top: 15px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
        
        .terms a {
            color: #6e8efb;
            text-decoration: none;
        }
        
        .terms a:hover {
            text-decoration: underline;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 15px;
        }
        
        .checkbox-container input {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LobbyChat</h1>
        </div>
        <div class="form-container">
            <!-- Login Form -->
            <form id="login-form" action="login.php" method="post">
                <h2 style="margin-bottom: 20px; text-align: center;">Login to Chat</h2>
                <div class="form-control">
                    <label for="login-username">Username</label>
                    <input type="text" id="login-username" name="username" required>
                </div>
                <div class="form-control">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
            
            <!-- Registration Form -->
            <form id="register-form" action="register.php" method="post">
                <h2 style="margin-bottom: 20px; text-align: center;">Create an Account</h2>
                <div class="form-control">
                    <label for="register-username">Username</label>
                    <input type="text" id="register-username" name="username" required>
                </div>
                <div class="form-control">
                    <label for="register-password">Password</label>
                    <input type="password" id="register-password" name="password" required>
                </div>
                <div class="form-control">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm_password" required>
                </div>
                
                <!-- Checkbox for terms acceptance -->
                <div class="checkbox-container">
                    <input type="checkbox" id="accept-terms" name="accept_terms" required>
                    <label for="accept-terms">I accept the <a href="/documents/document_1.html" target="_blank">terms and conditions</a></label>
                </div>
                
                <button type="submit">Register</button>
                
                <div class="terms">
                    Creating and using an account implies automatic acceptance of the <a href="/documents/document_1.html" target="_blank">terms and conditions</a>
                </div>
            </form>
            
            <div class="switch-form">
                <span id="switch-text">Don't have an account?</span> 
                <a id="switch-button">Register</a>
            </div>
            
            <!-- Error/success messages -->
            <div id="message" class="message"></div>
        </div>
    </div>

    <script>
        // Handle switch between login and registration
        const loginForm = document.getElementById('login-form');
        const registerForm = document.getElementById('register-form');
        const switchText = document.getElementById('switch-text');
        const switchButton = document.getElementById('switch-button');
        let isLogin = true;
        
        switchButton.addEventListener('click', function() {
            if (isLogin) {
                // Show registration, hide login
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                switchText.textContent = 'Already have an account?';
                switchButton.textContent = 'Login';
                isLogin = false;
            } else {
                // Show login, hide registration
                registerForm.style.display = 'none';
                loginForm.style.display = 'block';
                switchText.textContent = 'Don't have an account?';
                switchButton.textContent = 'Register';
                isLogin = true;
            }
        });
        
        // Handle messages from URL (errors, successes)
        const urlParams = new URLSearchParams(window.location.search);
        const error = urlParams.get('error');
        const success = urlParams.get('success');
        const messageDiv = document.getElementById('message');
        
        if (error) {
            messageDiv.textContent = decodeURIComponent(error);
            messageDiv.className = 'message error';
            messageDiv.style.display = 'block';
        }
        
        if (success) {
            messageDiv.textContent = decodeURIComponent(success);
            messageDiv.className = 'message success';
            messageDiv.style.display = 'block';
        }
    </script>
</body>
</html>
