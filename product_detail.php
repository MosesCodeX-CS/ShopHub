<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$product_id) {
    header('Location: products.php');
    exit;
}

$conn = getDBConnection();
$product = getProduct($conn, $product_id);

if (!$product) {
    header('Location: products.php');
    exit;
}

$page_title = $product['product_name'];

include 'includes/header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item"><a href="products.php">Products</a></li>
        <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['product_name']); ?></li>
    </ol>
</nav>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm">
            <img src="<?php echo $product['image_url']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['product_name']); ?>" style="height: 500px; object-fit: cover;">
        </div>
    </div>
    
    <div class="col-md-6">
        <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
        <h1 class="mb-3"><?php echo htmlspecialchars($product['product_name']); ?></h1>
        
        <div class="mb-4">
            <h2 class="text-primary"><?php echo formatCurrency($product['price']); ?></h2>
        </div>
        
        <div class="mb-4">
            <h5>Description</h5>
            <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
        
        <div class="mb-4">
            <h5>Availability</h5>
            <?php if ($product['stock_quantity'] > 0): ?>
                <p class="text-success">
                    <i class="fas fa-check-circle"></i> In Stock (<?php echo $product['stock_quantity']; ?> available)
                </p>
            <?php else: ?>
                <p class="text-danger">
                    <i class="fas fa-times-circle"></i> Out of Stock
                </p>
            <?php endif; ?>
        </div>
        
        <?php if ($product['stock_quantity'] > 0): ?>
            <div class="mb-4">
                <label class="form-label"><strong>Quantity:</strong></label>
                <div class="input-group" style="max-width: 150px;">
                    <button class="btn btn-outline-secondary" onclick="changeQuantity(-1)">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" id="quantity" class="form-control text-center" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" readonly>
                    <button class="btn btn-outline-secondary" onclick="changeQuantity(1)">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </div>
            
            <?php if (isLoggedIn()): ?>
                <button onclick="addToCartWithQuantity()" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-cart-plus"></i> Add to Cart
                </button>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-sign-in-alt"></i> Login to Purchase
                </a>
            <?php endif; ?>
            
            <a href="products.php" class="btn btn-outline-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Back to Products
            </a>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> This product is currently out of stock.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Related Products Section -->
<div class="mt-5">
    <h3 class="mb-4">Related Products</h3>
    <div class="row">
        <?php
        $stmt = $conn->prepare("SELECT p.*, c.category_name FROM products p 
                               LEFT JOIN categories c ON p.category_id = c.category_id 
                               WHERE p.category_id = ? AND p.product_id != ? 
                               LIMIT 3");
        $stmt->bind_param("ii", $product['category_id'], $product_id);
        $stmt->execute();
        $relatedProducts = $stmt->get_result();
        
        while ($related = $relatedProducts->fetch_assoc()):
        ?>
            <div class="col-md-4 mb-4">
                <div class="card product-card shadow-sm h-100">
                    <img src="<?php echo $related['image_url']; ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($related['product_name']); ?>">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($related['category_name']); ?></span>
                        <h5 class="card-title"><?php echo htmlspecialchars($related['product_name']); ?></h5>
                        <h4 class="text-primary"><?php echo formatCurrency($related['price']); ?></h4>
                        <a href="product_detail.php?id=<?php echo $related['product_id']; ?>" class="btn btn-primary w-100">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script>
function changeQuantity(change) {
    const quantityInput = document.getElementById('quantity');
    let newValue = parseInt(quantityInput.value) + change;
    const max = parseInt(quantityInput.max);
    
    if (newValue < 1) newValue = 1;
    if (newValue > max) newValue = max;
    
    quantityInput.value = newValue;
}

function addToCartWithQuantity() {
    const quantity = document.getElementById('quantity').value;
    
    $.post('api/cart_actions.php', {
        action: 'add',
        product_id: <?php echo $product_id; ?>,
        quantity: quantity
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
