# Starbucks Clone PHP Project

A PHP-based web application mimicking a Starbucks-style cafe ordering system, with Firebase integration for authentication.

## Features

- User registration and login (Firebase or MySQL fallback)
- Menu display with items and prices
- Shopping cart and checkout
- Admin login for order management
- Responsive design

## Prerequisites

- PHP 8.3 or higher
- Composer (for Firebase SDK)
- MySQL (optional, for fallback auth)
- Firebase project (for authentication)

## Installation

1. Clone the repository:
   ```
   git clone <repository-url>
   cd php_project-master
   ```

2. Install dependencies:
   ```
   composer install
   ```

3. Set up Firebase (optional but recommended):
   - Create a Firebase project at https://console.firebase.google.com/
   - Download the service account JSON file and place it as `starbucks/firebase_credentials.json`
   - Update `starbucks/firebase_config.php` with your Firebase config

4. Set up MySQL database (if not using Firebase):
   - Create a database named `starbucks_db`
   - Import the schema (if provided) or create tables manually

5. Start the development server:
   ```
   php -S localhost:8000 -t starbucks
   ```

6. Open http://localhost:8000 in your browser

## Project Structure

- `starbucks/` - Main application files
  - `index.php` - Home page
  - `menu.php` - Menu display
  - `login.php` - User login
  - `signup.php` - User registration
  - `checkout.php` - Order checkout
  - `admin-login.php` - Admin login
  - `firebase_init.php` - Firebase initialization
  - `firebase_config.php` - Firebase configuration
  - `db_connection.php` - Database connection
- `composer.json` - PHP dependencies
- `img/` - Images and assets

## Authentication

The app supports two authentication methods:

1. **Firebase Authentication** (preferred):
   - Uses Firebase Auth for user management
   - Stores user profiles in Firebase Realtime Database

2. **MySQL Fallback**:
   - Local MySQL database for users
   - MD5 password hashing (not recommended for production)

## Known Issues

- mysqli extension required if not using Firebase
- Firebase credentials file must be present for Firebase auth

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## License

This project is for educational purposes. Use at your own risk.
