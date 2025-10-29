<?php
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$conn = getDBConnection();
$payment_method = $_GET['payment_method'] ?? 'cod';

// Create order
$order_id = createOrder($conn, $_SESSION['user_id'], $payment_method);

if ($order_id) {
    // Update payment status based on method
    if ($payment_method === 'cod') {
        updateOrderPaymentStatus($conn, $order_id, 'pending');
        $_SESSION['order_success'] = true;
        header('Location: ../order_confirmation.php?order_id=' . $order_id);
    } else {
        // For other payment methods, status is updated after payment confirmation
        header('Location: ../order_confirmation.php?order_id=' . $order_id);
    }
} else {
    $_SESSION['error'] = 'Failed to create order';
    header('Location: ../checkout.php');
}

$conn->close();
?>
