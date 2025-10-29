<?php
/**
 * M-PESA Daraja API Configuration
 * Your actual credentials from Safaricom Daraja Portal
 */

// M-PESA Consumer Key (from your Ecommerce_site app)
if (!defined('MPESA_CONSUMER_KEY')) {
    define('MPESA_CONSUMER_KEY', 'qCKlq37DZ6NjYW7XDAQavi7gDgNi4d9FarcgvJn7Ue2MvNG53');
}

// M-PESA Consumer Secret (from your Ecommerce_site app)
if (!defined('MPESA_CONSUMER_SECRET')) {
    define('MPESA_CONSUMER_SECRET', '8Yda3CW7an7EYls4Qa7AfYHfF8nGN4h19EmVshUAxqWXNO212tp8h4BQuNeDK');
}

// Lipa Na M-PESA Online Shortcode (Sandbox default)
if (!defined('MPESA_SHORTCODE')) {
    define('MPESA_SHORTCODE', '174379');
}

// Lipa Na M-PESA Online Passkey (Sandbox default)
if (!defined('MPESA_PASSKEY')) {
    define('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919');
}

// Callback URL (where M-PESA will send payment notifications)
// NGROK ACTIVE: Using live ngrok URL for callback testing
if (!defined('MPESA_CALLBACK_URL')) {
    // ACTIVE NGROK URL - Safaricom will send callbacks here
    define('MPESA_CALLBACK_URL', 'https://5a451c625328.ngrok-free.app/Ecommerce_Page/api/mpesa_callback.php');
    
    // For localhost only (when ngrok is off):
    // define('MPESA_CALLBACK_URL', 'http://localhost/Ecommerce_Page/api/mpesa_callback.php');
}

// Environment
if (!defined('MPESA_ENVIRONMENT')) {
    define('MPESA_ENVIRONMENT', 'sandbox'); // Options: 'sandbox', 'live', 'demo'
}

// Demo Mode - Allows any phone number for UI testing (no real API calls)
// Set to true to test UI with any phone number without calling Safaricom API
if (!defined('MPESA_DEMO_MODE')) {
    define('MPESA_DEMO_MODE', true); // ✅ DEMO MODE ENABLED - Test with any phone number!
}

// API URLs
if (!defined('MPESA_SANDBOX_URL')) {
    define('MPESA_SANDBOX_URL', 'https://sandbox.safaricom.co.ke');
}
if (!defined('MPESA_LIVE_URL')) {
    define('MPESA_LIVE_URL', 'https://api.safaricom.co.ke');
}

// Get base URL based on environment
function getMpesaBaseUrl() {
    return MPESA_ENVIRONMENT === 'sandbox' ? MPESA_SANDBOX_URL : MPESA_LIVE_URL;
}
?>
