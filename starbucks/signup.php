<?php
// Support Firebase (optional) or fallback to local MySQL DB.
require_once __DIR__ . '/firebase_init.php';

// Only initialize mysqli if Firebase is not used
$conn = null;
if (!$use_firebase) {
    if (extension_loaded('mysqli')) {
        $conn = new mysqli('localhost', 'root', '', 'starbucks_db');
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
    } else {
        $errors = "MySQLi extension not loaded. Please install it or use Firebase.";
    }
}

$errors = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $plainPassword = $_POST['password']; // keep plain for Firebase admin create

    // If Firebase is configured, create the user there and optionally store profile in RTDB
    if (!empty($use_firebase) && $use_firebase === true) {
        try {
            $createdUser = $auth->createUser([
                'email' => $email,
                'password' => $plainPassword,
                'displayName' => $username,
            ]);

            // store minimal profile in Realtime Database if available
            if (!empty($database)) {
                $database->getReference('users/' . $createdUser->uid)->set([
                    'username' => $username,
                    'email' => $email,
                ]);
            }

            header('Location: login.php');
            exit();
        } catch (Exception $e) {
            $errors = 'Firebase: ' . $e->getMessage();
        }
    } else {
        // Fallback: local MySQL
        if ($conn) {
            $password = md5($plainPassword); // Hash for local DB

            $check_email = $conn->query("SELECT * FROM users WHERE email = '$email'");
            if ($check_email->num_rows > 0) {
                $errors = "Email already registered.";
            } else {
                $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
                if ($conn->query($sql) === TRUE) {
                    header('Location: login.php');
                    exit();
                } else {
                    $errors = "Error: " . $conn->error;
                }
            }
        } else {
            $errors = "Database connection not available.";
        }
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('/img/hp.jpg');
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form {
            width: 400px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #808080;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #333;
        }
        a {
            color: #2E8B57;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        p {
            text-align: center;
            margin-top: 10px;
        }
        .error-message {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="signup.php" method="POST">
        <h2>Signup</h2>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Signup</button>
        <?php if ($errors) echo "<p class='error-message'>$errors</p>"; ?>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </form>
    <?php
    // Inject client-side Firebase config and include firebase client helpers.
    if (file_exists(__DIR__ . '/firebase_config.php')) {
        include __DIR__ . '/firebase_config.php';
        // Expose the config to JS
        echo "<script>window._FIREBASE_CONFIG = " . json_encode($FIREBASE_CONFIG ?? null) . ";</script>\n";
    }
    ?>

    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-auth-compat.js"></script>
    <script src="firebase.js"></script>

    <script>
        // If firebase client is available, hijack form submit to use client auth (falls back to server POST if not configured)
        (function(){
            const form = document.querySelector('form');
            if (!form) return;
            if (!window._FIREBASE_CONFIG || typeof window.firebaseSignUp !== 'function') return; // keep default server flow

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const username = form.username.value;
                const email = form.email.value;
                const password = form.password.value;
                const errEl = document.querySelector('.error-message') || (function(){const p=document.createElement('p'); p.className='error-message'; form.appendChild(p); return p; })();
                try {
                    await window.firebaseSignUp(email, password, username);
                } catch (err) {
                    errEl.textContent = err.message || err;
                }
            });
        })();
    </script>
</body>
</html>
