<?php
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    exit('Unauthorized');
}

$conn = getDBConnection();
$order_id = intval($_POST['order_id']);
$transaction_id = sanitizeInput($_POST['transaction_id']);

// Update order payment status
updateOrderPaymentStatus($conn, $order_id, 'completed', $transaction_id);

$conn->close();
echo json_encode(['success' => true]);
?>
