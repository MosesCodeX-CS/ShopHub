<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Order Details';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$order_id) {
    header('Location: orders.php');
    exit;
}

$conn = getDBConnection();
$order = getOrderDetails($conn, $order_id);
$orderItems = getOrderItems($conn, $order_id);

if (!$order || $order['user_id'] != $_SESSION['user_id']) {
    header('Location: orders.php');
    exit;
}

include 'includes/header.php';
?>

<div class="mb-3">
    <a href="orders.php" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><i class="fas fa-receipt"></i> Order #<?php echo $order_id; ?></h4>
            <span><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-md-4">
                <h5>Customer Information</h5>
                <p>
                    <strong><?php echo htmlspecialchars($order['full_name']); ?></strong><br>
                    <?php echo htmlspecialchars($order['email']); ?><br>
                    <?php echo htmlspecialchars($order['phone']); ?>
                </p>
            </div>
            <div class="col-md-4">
                <h5>Delivery Address</h5>
                <p><?php echo nl2br(htmlspecialchars($order['address'])); ?></p>
            </div>
            <div class="col-md-4">
                <h5>Order Status</h5>
                <p>
                    Payment: 
                    <?php if ($order['payment_status'] === 'completed'): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php else: ?>
                        <span class="badge bg-warning">Pending</span>
                    <?php endif; ?>
                    <br>
                    Delivery: 
                    <?php 
                    $statusColors = [
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'delivered' => 'success',
                        'cancelled' => 'danger'
                    ];
                    $statusColor = $statusColors[$order['order_status']] ?? 'secondary';
                    ?>
                    <span class="badge bg-<?php echo $statusColor; ?>"><?php echo ucfirst($order['order_status']); ?></span>
                </p>
            </div>
        </div>
        
        <h5 class="mb-3">Order Items</h5>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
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
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo $item['image_url']; ?>" width="60" class="me-3 rounded">
                                    <span><?php echo htmlspecialchars($item['product_name']); ?></span>
                                </div>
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
                        <td colspan="3" class="text-end"><h5>Total:</h5></td>
                        <td><h5 class="text-primary"><?php echo formatCurrency($order['total_amount']); ?></h5></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <?php if ($order['transaction_id']): ?>
            <div class="alert alert-info mt-3">
                <i class="fas fa-info-circle"></i> <strong>Transaction ID:</strong> 
                <code><?php echo htmlspecialchars($order['transaction_id']); ?></code>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>
