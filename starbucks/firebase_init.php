<?php
// Initializes Firebase Admin SDK (kreait/firebase-php) if service account JSON is present.
// Usage: include 'firebase_init.php'; then check $use_firebase, and use $auth and $database.

require_once __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;

$firebase_credentials = __DIR__ . '/firebase_credentials.json';
$use_firebase = false;
$firebase_error = '';

// Optional per-project API key config (for REST sign-in)
$FIREBASE_API_KEY = null;
if (file_exists(__DIR__ . '/firebase_config.php')) {
    include __DIR__ . '/firebase_config.php'; // should set $FIREBASE_API_KEY
}

if (file_exists($firebase_credentials)) {
    try {
        $factory = (new Factory)->withServiceAccount($firebase_credentials);
        $auth = $factory->createAuth();
        // Realtime Database client (optional)
        try {
            $database = $factory->createDatabase();
        } catch (Throwable $e) {
            // Not fatal — database may not be used.
            $database = null;
        }

        $use_firebase = true;
    } catch (Throwable $e) {
        $use_firebase = false;
        $firebase_error = $e->getMessage();
    }
}

// Expose variables to including files: $use_firebase, $auth, $database, $FIREBASE_API_KEY, $firebase_error
