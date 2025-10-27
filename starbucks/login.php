<?php
session_start();
require_once __DIR__ . '/firebase_init.php';

// Only initialize mysqli if Firebase is not used
$conn = null;
if (!$use_firebase) {
    if (extension_loaded('mysqli')) {
        $conn = new mysqli('localhost', 'root', '', 'starbucks_db');
    } else {
        $errors = "MySQLi extension not loaded. Please install it or use Firebase.";
    }
}
$errors = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $plainPassword = $_POST['password'];

    // If Firebase is configured and we have an API key, use REST sign-in against Identity Toolkit
    if (!empty($use_firebase) && $use_firebase === true && !empty($FIREBASE_API_KEY)) {
        $url = 'https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=' . $FIREBASE_API_KEY;
        $payload = json_encode([
            'email' => $email,
            'password' => $plainPassword,
            'returnSecureToken' => true,
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        $result = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            $errors = 'Firebase sign-in error: ' . $err;
        } else {
            $resp = json_decode($result, true);
            if (!empty($resp['idToken'])) {
                // Successful sign-in
                try {
                    $userRecord = $auth->getUserByEmail($email);
                    $_SESSION['username'] = $userRecord->displayName ?? $email;
                    $_SESSION['logged_in'] = true;
                    header('Location: index.php');
                    exit();
                } catch (Exception $e) {
                    // If admin SDK cannot find user info, still mark logged in using email
                    $_SESSION['username'] = $email;
                    $_SESSION['logged_in'] = true;
                    header('Location: index.php');
                    exit();
                }
            } else {
                $errors = "Invalid login credentials.";
            }
        }
    } else {
        // Fallback to local MySQL authentication
        if ($conn) {
            $password = md5($plainPassword);
            $result = $conn->query("SELECT * FROM users WHERE email = '$email' AND password = '$password'");
            if ($result && $result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;
                header('Location: index.php'); // Redirect to home page after login
                exit();
            } else {
                $errors = "Invalid login credentials.";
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
    <title>Login</title>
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

        input[type="email"], input[type="password"] {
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

        p {
            text-align: center;
            margin-top: 10px;
        }

        a {
            color: #2E8B57;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .error-message {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <form action="login.php" method="POST">
        <h2>Login</h2>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        <?php if ($errors) echo "<p class='error-message'>$errors</p>"; ?>
        <p>Don't have an account? <a href="signup.php">Signup here</a></p>
    </form>

    <?php
    // Inject client-side Firebase config and include firebase client helpers if config exists
    if (file_exists(__DIR__ . '/firebase_config.php')) {
        include __DIR__ . '/firebase_config.php';
        echo "<script>window._FIREBASE_CONFIG = " . json_encode($FIREBASE_CONFIG ?? null) . ";</script>\n";
    }
    ?>

    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-auth-compat.js"></script>
    <script src="firebase.js"></script>

    <script>
        (function(){
            const form = document.querySelector('form');
            if (!form) return;
            if (!window._FIREBASE_CONFIG || typeof window.firebaseSignIn !== 'function') return; // fallback to server

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const email = form.email.value;
                const password = form.password.value;
                const errEl = document.querySelector('.error-message') || (function(){const p=document.createElement('p'); p.className='error-message'; form.appendChild(p); return p; })();
                try {
                    await window.firebaseSignIn(email, password);
                } catch (err) {
                    errEl.textContent = err.message || err;
                }
            });
        })();
    </script>
</body>
</html>
