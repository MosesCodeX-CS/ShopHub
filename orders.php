<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'My Orders';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$conn = getDBConnection();
$orders = getUserOrders($conn, $_SESSION['user_id']);

include 'includes/header.php';
?>

<h2 class="mb-4"><i class="fas fa-list"></i> My Orders</h2>

<?php if ($orders->num_rows > 0): ?>
    <div class="row">
        <?php while ($order = $orders->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span><strong>Order #<?php echo $order['order_id']; ?></strong></span>
                        <span class="badge bg-light text-dark">
                            <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Amount:</span>
                                <strong class="text-primary"><?php echo formatCurrency($order['total_amount']); ?></strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Payment Method:</span>
                                <span class="text-uppercase"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Payment Status:</span>
                                <?php if ($order['payment_status'] === 'completed'): ?>
                                    <span class="badge bg-success">Completed</span>
                                <?php elseif ($order['payment_status'] === 'pending'): ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Failed</span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Order Status:</span>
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
                            </div>
                        </div>
                        
                        <?php if ($order['transaction_id']): ?>
                            <small class="text-muted">
                                Transaction ID: <code><?php echo htmlspecialchars($order['transaction_id']); ?></code>
                            </small>
                        <?php endif; ?>
                    </div>
                    <div class="card-footer bg-light">
                        <a href="order_detail.php?id=<?php echo $order['order_id']; ?>" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info text-center">
        <i class="fas fa-inbox fa-3x mb-3"></i>
        <h4>No Orders Yet</h4>
        <p>You haven't placed any orders yet. Start shopping now!</p>
        <a href="products.php" class="btn btn-primary">
            <i class="fas fa-shopping-bag"></i> Browse Products
        </a>
    </div>
<?php endif; ?>

<?php
$conn->close();
include 'includes/footer.php';
?>
