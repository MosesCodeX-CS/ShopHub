<?php
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

/**
 * M-PESA Callback Handler
 * This endpoint receives payment confirmation from Safaricom
 */

// Get callback data
$callbackData = file_get_contents('php://input');
$data = json_decode($callbackData, true);

// Log the callback for debugging
file_put_contents('../logs/mpesa_callback.log', date('Y-m-d H:i:s') . ' - ' . $callbackData . "\n", FILE_APPEND);

// Process the callback
if (isset($data['Body']['stkCallback']['ResultCode'])) {
    $resultCode = $data['Body']['stkCallback']['ResultCode'];
    
    if ($resultCode == 0) {
        // Payment successful
        $items = $data['Body']['stkCallback']['CallbackMetadata']['Item'];
        $transactionId = '';
        $phone = '';
        
        foreach ($items as $item) {
            if ($item['Name'] == 'MpesaReceiptNumber') {
                $transactionId = $item['Value'];
            }
            if ($item['Name'] == 'PhoneNumber') {
                $phone = $item['Value'];
            }
        }
        
        // Update order in database
        $conn = getDBConnection();
        // You would extract order_id from AccountReference and update it
        // updateOrderPaymentStatus($conn, $order_id, 'completed', $transactionId);
        $conn->close();
    }
}

// Respond to Safaricom
header('Content-Type: application/json');
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Success']);
?>
