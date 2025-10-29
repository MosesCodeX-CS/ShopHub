<?php
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../config/mpesa_config.php';
require_once '../includes/functions.php';

/**
 * M-PESA Daraja API Integration - LIVE VERSION
 * Using real credentials from Safaricom Daraja Portal
 */

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

function getMPESAAccessToken() {
    $url = getMpesaBaseUrl() . '/oauth/v1/generate?grant_type=client_credentials';
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_USERPWD, MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET);
    
    $result = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    
    if ($error) {
        error_log("M-PESA Token Error: " . $error);
        return null;
    }
    
    $result = json_decode($result);
    return $result->access_token ?? null;
}

function initiateMPESAPayment($phone, $amount, $order_id) {
    $accessToken = getMPESAAccessToken();
    
    if (!$accessToken) {
        return ['success' => false, 'message' => 'Failed to get access token', 'ResponseCode' => '1'];
    }
    
    $url = getMpesaBaseUrl() . '/mpesa/stkpush/v1/processrequest';
    $timestamp = date('YmdHis');
    $password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);
    
    // Ensure phone is in correct format (254...)
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (substr($phone, 0, 1) === '0') {
        $phone = '254' . substr($phone, 1);
    }
    if (substr($phone, 0, 3) !== '254') {
        $phone = '254' . $phone;
    }
    
    $curl_post_data = [
        'BusinessShortCode' => MPESA_SHORTCODE,
        'Password' => $password,
        'Timestamp' => $timestamp,
        'TransactionType' => 'CustomerPayBillOnline',
        'Amount' => (int)round($amount),
        'PartyA' => $phone,
        'PartyB' => MPESA_SHORTCODE,
        'PhoneNumber' => $phone,
        'CallBackURL' => MPESA_CALLBACK_URL,
        'AccountReference' => 'Order' . $order_id,
        'TransactionDesc' => 'Payment for Order #' . $order_id
    ];
    
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_HTTPHEADER, [
        'Content-Type:application/json',
        'Authorization:Bearer ' . $accessToken
    ]);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_POST, true);
    curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    
    $result = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    
    if ($error) {
        error_log("M-PESA STK Push Error: " . $error);
        return ['success' => false, 'message' => $error, 'ResponseCode' => '1'];
    }
    
    return json_decode($result, true);
}

// Process M-PESA payment
$conn = getDBConnection();
$phone = $_GET['phone'] ?? '';

// Get cart total before creating order
$cartTotal = getCartTotal($conn, $_SESSION['user_id']);

if ($cartTotal <= 0) {
    $_SESSION['error'] = 'Your cart is empty';
    header('Location: ../cart.php');
    exit;
}

$total = $cartTotal * 1.16; // Add 16% tax

// Create order
$order_id = createOrder($conn, $_SESSION['user_id'], 'mpesa');

if (!$order_id) {
    $_SESSION['error'] = 'Failed to create order';
    header('Location: ../checkout.php');
    exit;
}

// Check if demo mode is enabled
if (MPESA_DEMO_MODE) {
    // DEMO MODE - Simulate successful payment for any phone number
    $result = [
        'ResponseCode' => '0',
        'ResponseDescription' => 'Demo mode - simulated success',
        'MerchantRequestID' => 'DEMO_' . time(),
        'CheckoutRequestID' => 'ws_CO_DMZ_' . time() . '_' . rand(100000, 999999),
        'CustomerMessage' => 'Success. Request accepted for processing',
        'demo_mode' => true,
        'demo_phone' => $phone
    ];
    $apiSuccess = true;
    $errorMessage = '';
} else {
    // **LIVE M-PESA API CALL** - This will trigger STK Push to your phone
    $result = initiateMPESAPayment($phone, $total, $order_id);

    // Check if API call was successful
    $apiSuccess = isset($result['ResponseCode']) && $result['ResponseCode'] == '0';
    $errorMessage = '';

    if (!$apiSuccess) {
        // Log error for debugging
        error_log("M-PESA STK Push Failed: " . json_encode($result));
        $errorMessage = $result['errorMessage'] ?? $result['message'] ?? 'Failed to initiate payment';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-PESA Payment - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body text-center p-5">
                        <?php if ($apiSuccess): ?>
                            <i class="fas fa-mobile-alt fa-5x text-success mb-4"></i>
                            <h2>M-PESA Payment</h2>
                            <p class="text-muted">Order #<?php echo $order_id; ?></p>
                            <h3 class="text-success mb-4"><?php echo formatCurrency($total); ?></h3>
                            
                            <?php if (MPESA_DEMO_MODE): ?>
                                <div class="alert alert-warning">
                                    <strong><i class="fas fa-info-circle"></i> DEMO MODE ACTIVE</strong><br>
                                    This is a simulated payment. Phone number <?php echo $phone; ?> accepted for testing.
                                    <br><small>No real STK Push sent. Click "I've Completed Payment" to continue.</small>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success">
                                    <strong><i class="fas fa-check-circle"></i> STK Push Sent!</strong><br>
                                    Check your phone (<?php echo $phone; ?>) and enter your M-PESA PIN to complete the payment.
                                </div>
                            <?php endif; ?>
                            
                            <div class="spinner-border text-success mb-3" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            
                            <p class="text-muted">Waiting for payment confirmation...</p>
                            <small class="text-muted d-block mb-3">
                                CheckoutRequestID: <?php echo $result['CheckoutRequestID'] ?? 'N/A'; ?>
                            </small>
                            
                            <button onclick="confirmPayment()" class="btn btn-success btn-lg w-100 mb-2">
                                <i class="fas fa-check"></i> I've Completed Payment
                            </button>
                            
                            <button onclick="cancelPayment()" class="btn btn-outline-danger w-100">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                        <?php else: ?>
                            <i class="fas fa-exclamation-triangle fa-5x text-danger mb-4"></i>
                            <h2>Payment Failed</h2>
                            <p class="text-muted">Order #<?php echo $order_id; ?></p>
                            
                            <div class="alert alert-danger">
                                <strong><i class="fas fa-times-circle"></i> Error</strong><br>
                                <?php echo htmlspecialchars($errorMessage); ?>
                            </div>
                            
                            <div class="alert alert-info">
                                <strong>Debug Info:</strong><br>
                                <small>
                                    Phone: <?php echo $phone; ?><br>
                                    Amount: <?php echo $total; ?><br>
                                    <?php if (isset($result['errorCode'])): ?>
                                        Error Code: <?php echo $result['errorCode']; ?><br>
                                    <?php endif; ?>
                                </small>
                            </div>
                            
                            <a href="../checkout.php" class="btn btn-primary w-100">
                                <i class="fas fa-arrow-left"></i> Back to Checkout
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function confirmPayment() {
            $.post('paypal_success.php', {
                order_id: <?php echo $order_id; ?>,
                transaction_id: '<?php echo $result['CheckoutRequestID'] ?? 'MPESA_' . time(); ?>'
            }, function() {
                window.location.href = '../order_confirmation.php?order_id=<?php echo $order_id; ?>&payment=success';
            });
        }
        
        function cancelPayment() {
            if (confirm('Are you sure you want to cancel this payment?')) {
                window.location.href = '../checkout.php';
            }
        }
    </script>
</body>
</html>

<?php $conn->close(); ?>
