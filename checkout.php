<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Checkout';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$cartItems = getCartItems($conn, $_SESSION['user_id']);
$total = getCartTotal($conn, $_SESSION['user_id']);

if ($cartItems->num_rows == 0) {
    header('Location: cart.php');
    exit;
}

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

include 'includes/header.php';
?>

<h2 class="mb-4"><i class="fas fa-credit-card"></i> Checkout</h2>

<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user"></i> Billing Information</h5>
            </div>
            <div class="card-body">
                <form id="checkoutForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['full_name']); ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" id="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Delivery Address</label>
                        <textarea id="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> Payment Method</h5>
            </div>
            <div class="card-body">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="paypal" value="paypal" checked>
                    <label class="form-check-label" for="paypal">
                        <i class="fab fa-paypal fa-2x text-primary"></i> PayPal
                    </label>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="mpesa" value="mpesa">
                    <label class="form-check-label" for="mpesa">
                        <i class="fas fa-mobile-alt fa-2x text-success"></i> M-PESA
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="paymentMethod" id="cod" value="cod">
                    <label class="form-check-label" for="cod">
                        <i class="fas fa-money-bill-wave fa-2x text-warning"></i> Cash on Delivery
                    </label>
                </div>
                
                <div id="mpesaPhone" class="mt-3" style="display:none;">
                    <label class="form-label">M-PESA Phone Number</label>
                    <input type="text" id="mpesaPhoneNumber" class="form-control" placeholder="254712345678" required>
                    <small class="text-muted">Enter phone number without + or spaces</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-shopping-bag"></i> Order Summary</h5>
            </div>
            <div class="card-body">
                <?php 
                $cartItems = getCartItems($conn, $_SESSION['user_id']); // Reset pointer
                while ($item = $cartItems->fetch_assoc()): 
                ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span><?php echo htmlspecialchars($item['product_name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                        <span><?php echo formatCurrency($item['price'] * $item['quantity']); ?></span>
                    </div>
                <?php endwhile; ?>
                
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span><?php echo formatCurrency($total); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Tax (16%):</span>
                    <span><?php echo formatCurrency($total * 0.16); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping:</span>
                    <span class="text-success">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-4">
                    <strong>Total:</strong>
                    <strong class="text-primary h4"><?php echo formatCurrency($total * 1.16); ?></strong>
                </div>
                
                <button onclick="processPayment()" class="btn btn-success w-100 btn-lg">
                    <i class="fas fa-lock"></i> Place Order
                </button>
                <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                    <i class="fas fa-arrow-left"></i> Back to Cart
                </a>
            </div>
        </div>
        
        <div class="alert alert-info">
            <i class="fas fa-shield-alt"></i> <strong>Secure Checkout</strong><br>
            Your payment information is encrypted and secure.
        </div>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>

<script>
// Show M-PESA phone field when selected
$(document).ready(function() {
    console.log('Checkout script loaded');
    
    // Check on page load
    if ($('input[name="paymentMethod"]:checked').val() === 'mpesa') {
        $('#mpesaPhone').show();
    }
    
    // Handle change event
    $('input[name="paymentMethod"]').on('change', function() {
        console.log('Payment method changed to: ' + $(this).val());
        if ($(this).val() === 'mpesa') {
            $('#mpesaPhone').slideDown(300);
        } else {
            $('#mpesaPhone').slideUp(300);
        }
    });
});

function processPayment() {
    const paymentMethod = $('input[name="paymentMethod"]:checked').val();
    const phone = $('#phone').val();
    const address = $('#address').val();
    
    if (!phone || !address) {
        showToast('Please fill in all required fields', 'danger');
        return;
    }
    
    if (paymentMethod === 'paypal') {
        // Redirect to PayPal payment page
        window.location.href = 'api/paypal_payment.php';
    } else if (paymentMethod === 'mpesa') {
        // Process M-PESA payment
        const mpesaPhone = $('#mpesaPhoneNumber').val();
        if (!mpesaPhone || mpesaPhone.trim() === '') {
            showToast('Please enter M-PESA phone number', 'danger');
            return;
        }
        showToast('Processing M-PESA payment...', 'info');
        // In real implementation, call M-PESA API
        setTimeout(() => {
            window.location.href = 'api/mpesa_payment.php?phone=' + mpesaPhone;
        }, 2000);
    } else {
        // Cash on delivery
        window.location.href = 'api/process_order.php?payment_method=cod';
    }
}
</script>
