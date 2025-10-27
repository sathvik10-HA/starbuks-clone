// Client-side Firebase helper for signup/login.
// Exposes window.firebaseSignUp(email, password, displayName) and window.firebaseSignIn(email, password)
(function () {
    if (typeof window === 'undefined') return;

    if (!window._FIREBASE_CONFIG) {
        console.warn('No Firebase config found on window._FIREBASE_CONFIG — client Firebase auth will be skipped.');
        return;
    }

    // Initialize Firebase (compat build expected to be loaded before this script)
    try {
        if (typeof firebase === 'undefined') {
            console.error('Firebase SDK not loaded. Make sure firebase-app-compat.js and firebase-auth-compat.js are included.');
            return;
        }

        const app = firebase.initializeApp(window._FIREBASE_CONFIG);
        const auth = firebase.auth();

        async function firebaseSignUp(email, password, displayName) {
            const userCredential = await auth.createUserWithEmailAndPassword(email, password);
            if (displayName) {
                await userCredential.user.updateProfile({ displayName });
            }
            // On success redirect to server homepage — server session not created here.
            window.location.href = 'index.php';
        }

        async function firebaseSignIn(email, password) {
            await auth.signInWithEmailAndPassword(email, password);
            // On success redirect to server homepage
            window.location.href = 'index.php';
        }

        window.firebaseSignUp = firebaseSignUp;
        window.firebaseSignIn = firebaseSignIn;
    } catch (e) {
        console.error('Error initializing Firebase client:', e);
    }
})();
