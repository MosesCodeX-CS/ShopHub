<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Order Confirmation';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
$payment_status = isset($_GET['payment']) ? $_GET['payment'] : '';

if (!$order_id) {
    header('Location: index.php');
    exit;
}

$conn = getDBConnection();
$order = getOrderDetails($conn, $order_id);
$orderItems = getOrderItems($conn, $order_id);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: index.php');
    exit;
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5 text-center">
                <?php if ($payment_status === 'success'): ?>
                    <div class="success-animation mb-4">
                        <i class="fas fa-check-circle fa-5x text-success"></i>
                    </div>
                    <h2 class="text-success mb-3">Order Placed Successfully!</h2>
                    <p class="lead text-muted">Thank you for your purchase</p>
                <?php else: ?>
                    <i class="fas fa-receipt fa-5x text-primary mb-4"></i>
                    <h2 class="mb-3">Order Confirmed</h2>
                <?php endif; ?>
                
                <div class="alert alert-info">
                    <strong>Order Number:</strong> #<?php echo $order_id; ?><br>
                    <strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?>
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-box"></i> Order Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Delivery Address:</h6>
                        <p class="text-muted">
                            <?php echo htmlspecialchars($order['full_name']); ?><br>
                            <?php echo nl2br(htmlspecialchars($order['address'])); ?><br>
                            <?php echo htmlspecialchars($order['phone']); ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h6>Payment Information:</h6>
                        <p class="text-muted">
                            Method: <strong><?php echo strtoupper($order['payment_method']); ?></strong><br>
                            Status: 
                            <?php if ($order['payment_status'] === 'completed'): ?>
                                <span class="badge bg-success">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Pending</span>
                            <?php endif; ?>
                            <?php if ($order['transaction_id']): ?>
                                <br>Transaction ID: <code><?php echo htmlspecialchars($order['transaction_id']); ?></code>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
                
                <h6>Order Items:</h6>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $subtotal = 0;
                            while ($item = $orderItems->fetch_assoc()): 
                                $itemTotal = $item['price'] * $item['quantity'];
                                $subtotal += $itemTotal;
                            ?>
                                <tr>
                                    <td>
                                        <img src="<?php echo $item['image_url']; ?>" width="50" class="me-2">
                                        <?php echo htmlspecialchars($item['product_name']); ?>
                                    </td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo formatCurrency($item['price']); ?></td>
                                    <td><?php echo formatCurrency($itemTotal); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td><strong><?php echo formatCurrency($subtotal); ?></strong></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Tax (16%):</td>
                                <td><?php echo formatCurrency($subtotal * 0.16); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Shipping:</td>
                                <td class="text-success">Free</td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong><?php echo formatCurrency($order['total_amount']); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="orders.php" class="btn btn-primary btn-lg me-2">
                <i class="fas fa-list"></i> View All Orders
            </a>
            <a href="products.php" class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
        
        <div class="alert alert-success mt-4">
            <i class="fas fa-envelope"></i> A confirmation email has been sent to <strong><?php echo htmlspecialchars($order['email']); ?></strong>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>
