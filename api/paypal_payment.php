<?php
require_once '../config/database.php';
require_once '../config/config.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header('Location: ../login.php');
    exit;
}

$conn = getDBConnection();
$total = getCartTotal($conn, $_SESSION['user_id']) * 1.16; // Including tax

// Create order first
$order_id = createOrder($conn, $_SESSION['user_id'], 'paypal');

if (!$order_id) {
    $_SESSION['error'] = 'Failed to create order';
    header('Location: ../checkout.php');
    exit;
}

// In a real implementation, you would use PayPal SDK here
// For demo purposes, we'll simulate the payment

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayPal Payment - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg">
                    <div class="card-body text-center p-5">
                        <i class="fab fa-paypal fa-5x text-primary mb-4"></i>
                        <h2>PayPal Payment Gateway</h2>
                        <p class="text-muted">Order #<?php echo $order_id; ?></p>
                        <h3 class="text-primary mb-4"><?php echo formatCurrency($total); ?></h3>
                        
                        <div class="alert alert-info">
                            <strong><i class="fas fa-info-circle"></i> Demo Mode</strong><br>
                            This is a sandbox environment. No real payment will be processed.
                        </div>
                        
                        <button onclick="completePayment()" class="btn btn-primary btn-lg w-100 mb-2">
                            <i class="fas fa-check"></i> Complete Payment
                        </button>
                        
                        <button onclick="cancelPayment()" class="btn btn-outline-danger w-100">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function completePayment() {
            // Simulate payment processing
            const btn = event.target;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            setTimeout(() => {
                // Update order status
                $.post('paypal_success.php', {
                    order_id: <?php echo $order_id; ?>,
                    transaction_id: 'PAYPAL_' + Math.random().toString(36).substr(2, 9).toUpperCase()
                }, function() {
                    window.location.href = '../order_confirmation.php?order_id=<?php echo $order_id; ?>&payment=success';
                });
            }, 2000);
        }
        
        function cancelPayment() {
            if (confirm('Are you sure you want to cancel this payment?')) {
                window.location.href = '../checkout.php';
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>

<?php $conn->close(); ?>
