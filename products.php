<?php
require_once 'config/database.php';
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Products';
$conn = getDBConnection();

// Get filter parameters
$category_id = isset($_GET['category']) ? intval($_GET['category']) : null;
$search = isset($_GET['search']) ? sanitizeInput($_GET['search']) : null;

// Get products
$products = getAllProducts($conn, $category_id, $search);
$categories = getAllCategories($conn);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="fas fa-box"></i> Our Products</h2>
    </div>
    <div class="col-md-4">
        <form method="GET" class="d-flex">
            <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
            <button type="submit" class="btn btn-primary ms-2">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</div>

<div class="row">
    <!-- Sidebar -->
    <div class="col-md-3 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Categories</h5>
            </div>
            <div class="list-group list-group-flush">
                <a href="products.php" class="list-group-item list-group-item-action <?php echo !$category_id ? 'active' : ''; ?>">
                    All Products
                </a>
                <?php while ($category = $categories->fetch_assoc()): ?>
                    <a href="products.php?category=<?php echo $category['category_id']; ?>" 
                       class="list-group-item list-group-item-action <?php echo $category_id == $category['category_id'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($category['category_name']); ?>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="col-md-9">
        <?php if ($products->num_rows > 0): ?>
            <div class="row">
                <?php while ($product = $products->fetch_assoc()): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card product-card shadow-sm h-100">
                            <img src="<?php echo $product['image_url']; ?>" class="card-img-top product-image" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            <div class="card-body d-flex flex-column">
                                <span class="badge bg-primary mb-2 align-self-start"><?php echo htmlspecialchars($product['category_name']); ?></span>
                                <h5 class="card-title"><?php echo htmlspecialchars($product['product_name']); ?></h5>
                                <p class="card-text text-muted flex-grow-1"><?php echo substr(htmlspecialchars($product['description']), 0, 80); ?>...</p>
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
                                        <i class="fas fa-exclamation-circle"></i> Only <?php echo $product['stock_quantity']; ?> left!
                                    </small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No products found. Try adjusting your filters.
            </div>
        <?php endif; ?>
    </div>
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
