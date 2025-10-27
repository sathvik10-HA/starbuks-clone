Firebase integration (optional)
===============================

This project can optionally use Firebase for user authentication and to store simple user profiles.

What I added
- `firebase_init.php` — initializes Firebase Admin SDK (kreait/firebase-php) if a service account JSON is present at `starbucks/firebase_credentials.json`. Sets `$use_firebase`, `$auth`, `$database`, and exposes `$FIREBASE_API_KEY` when available.
- `firebase_config.php` — sample config file to store your Firebase Web API Key.
- Updated `signup.php` and `login.php` to use Firebase when available and fall back to the existing MySQL logic when not.

Setup steps
1. Install dependencies via Composer in the project root (run from `e:\sathvikproject\php_project-master`):

   ```powershell
   composer require kreait/firebase-php kreait/firebase-tokens
   ```

2. Create a Firebase project in the Firebase Console.
3. Generate a Service Account JSON (Project settings → Service accounts → Generate new private key) and save the file as:

   `e:\sathvikproject\php_project-master\starbucks\firebase_credentials.json`

4. Copy `firebase_config.php` to the same folder (if you haven't) and set `$FIREBASE_API_KEY` to your Web API key (found in Project settings → General → Web API Key).

Security notes
- Keep `firebase_credentials.json` and `firebase_config.php` out of source control. They contain secrets.
- The server uses the REST API for sign-in (`signInWithPassword`) which requires the Web API key.
- For production consider using HTTPS and secure environment storage for keys.

How it works
- If `firebase_credentials.json` exists, `firebase_init.php` will initialize the Admin SDK and set `$use_firebase = true`.
- On signup: the code will create a Firebase Auth user (and store a small profile in Realtime Database if available).
- On login: the code calls Identity Toolkit REST API with the Web API key to sign in; on success it uses Admin SDK to fetch display name and sets PHP session values.

If you want, I can:
- Run `composer require` for you (I can't run network installs automatically without your permission).
- Switch user data storage to Firestore instead of Realtime Database.
- Replace REST sign-in with a client-side Firebase SDK flow (recommended for single-page apps).
