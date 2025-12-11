<?php
/**
 * Google OAuth Configuration
 * 
 * To enable Google login:
 * 1. Go to https://console.cloud.google.com/
 * 2. Create a new project or select existing one
 * 3. Enable Google+ API
 * 4. Create OAuth 2.0 credentials
 * 5. Add authorized redirect URIs (e.g., http://localhost/login_system/google-login.php)
 * 6. Replace the placeholder values below with your actual credentials
 */

// Replace these with your actual Google OAuth credentials
define('GOOGLE_CLIENT_ID', 'YOUR_GOOGLE_CLIENT_ID_HERE');
define('GOOGLE_CLIENT_SECRET', 'YOUR_GOOGLE_CLIENT_SECRET_HERE');
define('GOOGLE_REDIRECT_URI', 'http://localhost/login_system/google-login.php');
?>
