# TODO: Debug and Run PHP Project

## Step 1: Install Dependencies

- [x] Install PHP (8.4.14 installed via Chocolatey)
- [x] Install MySQL (9.2.0 installed via Chocolatey)
- [x] Install XAMPP (includes Apache, MySQL, PHP)
- [ ] Install Composer dependencies (run `php composer.phar install`)

## Step 2: Check Syntax Errors

- [ ] Check PHP syntax in key files: index.php, menu.php, login.php, db_connection.php, firebase_init.php

## Step 3: Set Up Database

- [ ] Create MySQL database 'starbucks_db'
- [ ] Create 'users' table with columns: id (auto), username, email, password (md5 hashed)
- [ ] Insert sample user data for testing

## Step 4: Configure Firebase (Optional)

- [ ] Download Firebase service account JSON and place as starbucks/firebase_credentials.json

## Step 5: Run the Application

- [ ] Start XAMPP Apache and MySQL services
- [ ] Run PHP built-in server: `php -S localhost:8000 -t starbucks`
- [ ] Open browser to http://localhost:8000

## Step 6: Test Functionality

- [ ] Test home page (index.php)
- [ ] Test login (login.php) with sample user
- [ ] Test menu (menu.php) and add to cart
- [ ] Test checkout (checkout.php)

## Step 7: Debug Issues

- [ ] Fix any syntax errors found
- [ ] Resolve database connection issues
- [ ] Handle missing images or assets
- [ ] Debug Firebase authentication if used
