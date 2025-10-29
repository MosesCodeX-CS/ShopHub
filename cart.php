<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Shopping Cart';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$cartItems = getCartItems($conn, $_SESSION['user_id']);
$total = getCartTotal($conn, $_SESSION['user_id']);

include 'includes/header.php';
?>

<h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>

<?php if ($cartItems->num_rows > 0): ?>
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php while ($item = $cartItems->fetch_assoc()): ?>
                        <div class="row border-bottom pb-3 mb-3 align-items-center">
                            <div class="col-md-2">
                                <img src="<?php echo $item['image_url']; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($item['product_name']); ?>">
                            </div>
                            <div class="col-md-4">
                                <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                <p class="text-muted mb-0"><?php echo formatCurrency($item['price']); ?> each</p>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <button class="btn btn-outline-secondary" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] - 1; ?>)">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" class="form-control text-center" value="<?php echo $item['quantity']; ?>" readonly>
                                    <button class="btn btn-outline-secondary" onclick="updateQuantity(<?php echo $item['cart_id']; ?>, <?php echo $item['quantity'] + 1; ?>)">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <?php if ($item['quantity'] > $item['stock_quantity']): ?>
                                    <small class="text-danger">Only <?php echo $item['stock_quantity']; ?> available</small>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-2">
                                <h5 class="text-primary"><?php echo formatCurrency($item['price'] * $item['quantity']); ?></h5>
                            </div>
                            <div class="col-md-1">
                                <button class="btn btn-danger btn-sm" onclick="removeFromCart(<?php echo $item['cart_id']; ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-4">Order Summary</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span><?php echo formatCurrency($total); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping:</span>
                        <span class="text-success">Free</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax:</span>
                        <span><?php echo formatCurrency($total * 0.16); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total:</strong>
                        <strong class="text-primary"><?php echo formatCurrency($total * 1.16); ?></strong>
                    </div>
                    
                    <a href="checkout.php" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="products.php" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
        <h4>Your cart is empty</h4>
        <p>Start adding some products to your cart!</p>
        <a href="products.php" class="btn btn-primary">
            <i class="fas fa-shopping-bag"></i> Browse Products
        </a>
    </div>
<?php endif; ?>

<script>
function updateQuantity(cartId, quantity) {
    if (quantity < 1) {
        removeFromCart(cartId);
        return;
    }
    
    $.post('api/cart_actions.php', {
        action: 'update',
        cart_id: cartId,
        quantity: quantity
    }, function(response) {
        if (response.success) {
            location.reload();
        } else {
            showToast(response.message || 'Failed to update quantity', 'danger');
        }
    }, 'json');
}

function removeFromCart(cartId) {
    if (confirm('Are you sure you want to remove this item?')) {
        $.post('api/cart_actions.php', {
            action: 'remove',
            cart_id: cartId
        }, function(response) {
            if (response.success) {
                showToast('Item removed from cart', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showToast(response.message || 'Failed to remove item', 'danger');
            }
        }, 'json');
    }
}
</script>

<?php
$conn->close();
include 'includes/footer.php';
?>
