# LobbyChat

A simple and lightweight web chat application built with PHP, HTML, CSS, and JavaScript.

## Features

- **User Registration and Login**: Simple system with JSON file storage.
- **Real-time Chat**: Messages are updated in real-time (every second).
- **Admin Panel**: For user management (suspension, deletion, messaging).
- **Account Management**: Users can change their password or delete their account.
- **Spam Protection**: Limits on messages and consecutive posts.
- **Automatic Cleanup**: Old messages are automatically deleted after 90 days.
- **Reporting System**: Users can report inappropriate messages.
- **Responsive Design**: Adapts to different screen sizes.

## Requirements

- PHP 7.0 or higher
- Web server with write permissions for the directory

## Installation

1. Upload all files to your web server.
2. Ensure the web server has write permissions for the directory (to create `users.json`, `messages.txt`, etc.).
3. Access the site through your browser.

## Default Files Created

- `users.json`: Stores user information (usernames, encrypted passwords, etc.)
- `messages.txt`: Stores chat messages
- `reports.txt`: Stores user reports
- `spam_protection.json`: Stores spam protection data
- `cleanup_log.txt`: Logs automatic cleanup operations
- `last_cleanup.txt`: Stores the timestamp of the last cleanup

## Security Note

This project was developed for **educational and testing purposes**. Before using it in a production environment:

1. Implement a more robust authentication system.
2. Replace JSON file storage with a real database.
3. Implement protection against CSRF attacks.
4. Add HTTPS support.
5. Conduct a thorough security audit.

## Configuration

Edit the `config.php` file to customize chat settings:

- Message cleanup interval
- Anti-spam settings
- Message refresh rate
- Password and username requirements

## Admin Panel

The admin panel is accessible at `/controlpanel_test.php`. In the current version, it is **not protected by authentication** (for testing purposes). Remember to implement an authentication system before using it in production.

## License

This project is open source and available under the [MIT License](LICENSE).

LobbyChat 2025

Designed by FabCag Software
Italia
