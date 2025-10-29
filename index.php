<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Home';
$conn = getDBConnection();

// Get featured products (latest 6)
$products = $conn->query("SELECT p.*, c.category_name FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.category_id 
                         ORDER BY p.created_at DESC LIMIT 6");

include 'includes/header.php';
?>

<!-- Hero Section -->
<div class="hero-section bg-primary text-white rounded-4 p-5 mb-5" style="background: linear-gradient(135deg, #2563eb, #1d4ed8);">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="display-4 fw-bold mb-3">Welcome to <?php echo SITE_NAME; ?></h1>
            <p class="lead mb-4">Discover amazing products at unbeatable prices. Shop with confidence and enjoy fast delivery!</p>
            <a href="products.php" class="btn btn-light btn-lg">
                <i class="fas fa-shopping-bag"></i> Shop Now
            </a>
        </div>
        <div class="col-md-6 text-center">
            <i class="fas fa-shopping-cart fa-10x opacity-50"></i>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="row mb-5">
    <div class="col-md-4 mb-3">
        <div class="card text-center p-4 h-100 border-0 shadow-sm">
            <div class="card-body">
                <i class="fas fa-shipping-fast fa-3x text-primary mb-3"></i>
                <h5>Fast Delivery</h5>
                <p class="text-muted">Get your orders delivered quickly and safely to your doorstep.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center p-4 h-100 border-0 shadow-sm">
            <div class="card-body">
                <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                <h5>Secure Payment</h5>
                <p class="text-muted">Shop with confidence using our secure payment gateway.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center p-4 h-100 border-0 shadow-sm">
            <div class="card-body">
                <i class="fas fa-headset fa-3x text-info mb-3"></i>
                <h5>24/7 Support</h5>
                <p class="text-muted">Our customer support team is always here to help you.</p>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products -->
<h2 class="mb-4"><i class="fas fa-star text-warning"></i> Featured Products</h2>
<div class="row">
    <?php while ($product = $products->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm h-100">
                <img src="<?php echo $product['image_url']; ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-primary mb-2 align-self-start"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                    <p class="card-text text-muted flex-grow-1"><?php echo substr(htmlspecialchars($product['description']), 0, 100); ?>...</p>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <h4 class="text-primary mb-0"><?php echo formatCurrency($product['price']); ?></h4>
                        <div>
                            <a href="product_detail.php?id=<?php echo $product['product_id']; ?>" class="btn btn-outline-primary btn-sm me-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if (isLoggedIn()): ?>
                                <button onclick="addToCart(<?php echo $product['product_id']; ?>)" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-sm">
                                    <i class="fas fa-cart-plus"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($product['stock_quantity'] < 10): ?>
                        <small class="text-danger mt-2">
                            <i class="fas fa-exclamation-circle"></i> Only <?php echo $product['stock_quantity']; ?> left in stock!
                        </small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<div class="text-center mt-4">
    <a href="products.php" class="btn btn-primary btn-lg">
        <i class="fas fa-th"></i> View All Products
    </a>
</div>

<script>
function addToCart(productId) {
    $.post('api/cart_actions.php', {
        action: 'add',
        product_id: productId
    }, function(response) {
        if (response.success) {
            showToast('Product added to cart!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showToast(response.message || 'Failed to add product', 'danger');
        }
    }, 'json');
}
</script>

<?php
$conn->close();
include 'includes/footer.php';
?>
