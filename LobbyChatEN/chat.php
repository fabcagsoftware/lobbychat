<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user'])) {
    header('Location: index.php?error=' . urlencode('Unauthorized access'));
    exit;
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LobbyChat - Chat Room</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .header {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-info span {
            margin-right: 15px;
        }
        
        .user-info a {
            color: white;
            margin-right: 15px;
            text-decoration: none;
        }
        
        .user-info a:hover {
            text-decoration: underline;
        }
        
        .logout-btn {
            background-color: rgba(255, 255, 255, 0.2);
            border: none;
            border-radius: 5px;
            color: white;
            padding: 8px 15px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .logout-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }
        
        .chat-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            padding: 20px;
        }
        
        .messages-container {
            flex: 1;
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            overflow-y: auto;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .message {
            margin-bottom: 15px;
            padding: 10px 15px;
            border-radius: 10px;

            background-color: #f5f7fb;
            transition: border 0.3s;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 12px;
            color: #6c757d;
        }
        
        .message-content {
            color: #343a40;
        }
        
        .input-container {
            display: flex;
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .message-input {
            flex: 1;
            border: 1px solid #e1e5eb;
            border-radius: 5px;
            padding: 12px 15px;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .send-btn {
            background: linear-gradient(to right, #6e8efb, #a777e3);
            border: none;
            border-radius: 5px;
            color: white;
            padding: 12px 20px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .send-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
        
        .system-message {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            margin: 10px 0;
        }
        
        .report-btn {
            background: none;
            border: none;
            color: #ff6b6b;
            cursor: pointer;
            font-size: 12px;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        
        .report-btn:hover {
            opacity: 1;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LobbyChat</h1>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($username); ?></strong></span>
            <a href="account.php">Account</a>
            <button class="logout-btn" onclick="location.href='logout.php'">Logout</button>
        </div>
    </div>
    
    <div class="chat-container">
        <div class="messages-container" id="messages-container">
            <!-- Messages will be loaded here via JavaScript -->
        </div>
        
        <div class="input-container">
            <input type="text" class="message-input" id="message-input" placeholder="Write a message...">
            <button class="send-btn" id="send-btn">Send</button>
        </div>
    </div>

    <script>
        const username = "<?php echo $username; ?>";
        const messageInput = document.getElementById('message-input');
        const sendBtn = document.getElementById('send-btn');
        const messagesContainer = document.getElementById('messages-container');
        
        // Function to send a message
        function sendMessage() {
            const message = messageInput.value.trim();
            if (message === '') return;
            
            // Send the message to the server
            const formData = new FormData();
            formData.append('username', username);
            formData.append('message', message);
            
            fetch('process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                // Message sent successfully
                messageInput.value = '';
                loadMessages(); // Reload messages
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
        
        // Function to report a message
        function reportMessage(messageElement, messageUser, messageText, messageDate, messageTime) {
            if (!confirm('Are you sure you want to report this message?')) {
                return;
            }
            
            const formData = new FormData();
            formData.append('reported_user', messageUser);
            formData.append('reported_message', messageText);
            formData.append('reported_date', messageDate);
            formData.append('reported_time', messageTime);
            formData.append('reporter', username);
            
            fetch('report.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert('Message reported successfully. The administrators will review the report.');
                // Highlight the reported message
                messageElement.style.border = '2px solid #ff6b6b';
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred during reporting.');
            });
        }
        
        // Function to load messages
        function loadMessages() {
            fetch('messages.txt?' + new Date().getTime()) // Add a timestamp to avoid cache
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(data => {
                if (data.trim() === '') {
                    messagesContainer.innerHTML = '<div class="system-message">No messages yet. Start the conversation!</div>';
                    return;
                }
                
                const messages = data.split('\n').filter(line => line.trim() !== '');
                let messagesHTML = '';
                
                if (messages.length === 0) {
                    messagesHTML = '<div class="system-message">No messages yet. Start the conversation!</div>';
                } else {
                    messages.forEach((msg, index) => {
                        try {
                            const parts = msg.split('|');
                            if (parts.length >= 4) {
                                const messageUser = parts[0].replace(/'/g, "\\'").replace(/"/g, '&quot;');
                                const messageText = parts[1].replace(/'/g, "\\'").replace(/"/g, '&quot;');
                                const messageDate = parts[2].replace(/'/g, "\\'").replace(/"/g, '&quot;');
                                const messageTime = parts[3].replace(/'/g, "\\'").replace(/"/g, '&quot;');
                                
                                messagesHTML += `
                                    <div class="message" id="message-${index}">
                                        <div class="message-header">
                                            <span class="message-user">${parts[0]}</span>
                                            <span class="message-time">${parts[2]} ${parts[3]}</span>
                                            <button class="report-btn" onclick="reportMessage(this.parentElement.parentElement, '${messageUser}', '${messageText}', '${messageDate}', '${messageTime}')">Report</button>
                                        </div>
                                        <div class="message-content">${parts[1]}</div>
                                    </div>
                                `;
                            }
                        } catch (e) {
                            console.error('Error parsing message:', e);
                        }
                    });
                }
                
                messagesContainer.innerHTML = messagesHTML;
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            })
            .catch(error => {
                console.error('Error loading messages:', error);
                messagesContainer.innerHTML = '<div class="system-message">Error loading messages.</div>';
            });
        }
        
        // Send message when button is clicked
        sendBtn.addEventListener('click', sendMessage);
        
        // Send message when Enter is pressed
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
        
        // Load messages on startup and every second
        loadMessages();
        setInterval(loadMessages, <?php echo $config['message_refresh_interval']; ?>);
    </script>
</body>
</html>
