<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/config.php';

// Get all products
function getAllProducts($conn, $category_id = null, $search = null) {
    $sql = "SELECT p.*, c.category_name FROM products p 
            LEFT JOIN categories c ON p.category_id = c.category_id 
            WHERE 1=1";
    
    $params = [];
    $types = "";
    
    if ($category_id) {
        $sql .= " AND p.category_id = ?";
        $params[] = $category_id;
        $types .= "i";
    }
    
    if ($search) {
        $sql .= " AND (p.product_name LIKE ? OR p.description LIKE ?)";
        $searchTerm = "%$search%";
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $types .= "ss";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result();
}

// Get single product
function getProduct($conn, $product_id) {
    $stmt = $conn->prepare("SELECT p.*, c.category_name FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.category_id 
                            WHERE p.product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get all categories
function getAllCategories($conn) {
    $result = $conn->query("SELECT * FROM categories ORDER BY category_name");
    return $result;
}

// Add to cart
function addToCart($conn, $user_id, $product_id, $quantity = 1) {
    // Check if product already in cart
    $stmt = $conn->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Update quantity
        $row = $result->fetch_assoc();
        $newQuantity = $row['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
        $stmt->bind_param("ii", $newQuantity, $row['cart_id']);
        return $stmt->execute();
    } else {
        // Insert new item
        $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
        return $stmt->execute();
    }
}

// Get cart items
function getCartItems($conn, $user_id) {
    $stmt = $conn->prepare("SELECT c.*, p.product_name, p.price, p.image_url, p.stock_quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id = p.product_id 
                            WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Get cart total
function getCartTotal($conn, $user_id) {
    $stmt = $conn->prepare("SELECT SUM(c.quantity * p.price) as total 
                            FROM cart c 
                            JOIN products p ON c.product_id = p.product_id 
                            WHERE c.user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] ?? 0;
}

// Update cart item quantity
function updateCartQuantity($conn, $cart_id, $quantity) {
    if ($quantity <= 0) {
        return removeFromCart($conn, $cart_id);
    }
    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
    $stmt->bind_param("ii", $quantity, $cart_id);
    return $stmt->execute();
}

// Remove from cart
function removeFromCart($conn, $cart_id) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
    $stmt->bind_param("i", $cart_id);
    return $stmt->execute();
}

// Clear cart
function clearCart($conn, $user_id) {
    $stmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}

// Create order
function createOrder($conn, $user_id, $payment_method, $transaction_id = null) {
    $conn->begin_transaction();
    
    try {
        // Get cart items
        $cartItems = getCartItems($conn, $user_id);
        $total = getCartTotal($conn, $user_id);
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, payment_method, transaction_id, payment_status) 
                               VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("idss", $user_id, $total, $payment_method, $transaction_id);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Add order items
        $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        while ($item = $cartItems->fetch_assoc()) {
            $stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
            $stmt->execute();
            
            // Update stock
            $updateStock = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
            $updateStock->bind_param("ii", $item['quantity'], $item['product_id']);
            $updateStock->execute();
        }
        
        // Clear cart
        clearCart($conn, $user_id);
        
        $conn->commit();
        return $order_id;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

// Update order payment status
function updateOrderPaymentStatus($conn, $order_id, $status, $transaction_id = null) {
    if ($transaction_id) {
        $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, transaction_id = ? WHERE order_id = ?");
        $stmt->bind_param("ssi", $status, $transaction_id, $order_id);
    } else {
        $stmt = $conn->prepare("UPDATE orders SET payment_status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $status, $order_id);
    }
    return $stmt->execute();
}

// Register user
function registerUser($conn, $username, $email, $password, $full_name, $phone = null, $address = null) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, phone, address) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $email, $hashedPassword, $full_name, $phone, $address);
    return $stmt->execute();
}

// Login user
function loginUser($conn, $username, $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $username, $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            return $user;
        }
    }
    return false;
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Get user orders
function getUserOrders($conn, $user_id) {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Get order details
function getOrderDetails($conn, $order_id) {
    $stmt = $conn->prepare("SELECT o.*, u.full_name, u.email, u.phone, u.address 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.user_id 
                            WHERE o.order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Get order items
function getOrderItems($conn, $order_id) {
    $stmt = $conn->prepare("SELECT oi.*, p.product_name, p.image_url 
                            FROM order_items oi 
                            JOIN products p ON oi.product_id = p.product_id 
                            WHERE oi.order_id = ?");
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Format currency
function formatCurrency($amount) {
    return CURRENCY_SYMBOL . ' ' . number_format($amount, 2);
}

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>
