<?php
/**
 * System Test & Diagnostics
 * Run this file to verify your installation is complete and working
 * Access: http://localhost/Ecommerce_Page/test_connection.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$tests = [];
$allPassed = true;

// Test 1: PHP Version
$tests['PHP Version'] = [
    'status' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'message' => 'PHP ' . PHP_VERSION . (version_compare(PHP_VERSION, '7.4.0', '>=') ? ' ✓' : ' ✗ (Need 7.4+)')
];

// Test 2: Required PHP Extensions
$requiredExtensions = ['mysqli', 'pdo', 'pdo_mysql', 'json', 'session'];
foreach ($requiredExtensions as $ext) {
    $loaded = extension_loaded($ext);
    $tests["PHP Extension: $ext"] = [
        'status' => $loaded,
        'message' => $loaded ? 'Loaded ✓' : 'Missing ✗'
    ];
    if (!$loaded) $allPassed = false;
}

// Test 3: Config Files Exist
$configFiles = [
    'config/database.php' => 'Database Config',
    'config/config.php' => 'General Config',
    'includes/functions.php' => 'Functions Library',
    'database.sql' => 'SQL Schema'
];

foreach ($configFiles as $file => $name) {
    $exists = file_exists($file);
    $tests[$name] = [
        'status' => $exists,
        'message' => $exists ? 'Found ✓' : 'Missing ✗'
    ];
    if (!$exists) $allPassed = false;
}

// Test 4: Database Connection
try {
    require_once 'config/database.php';
    $conn = getDBConnection();
    
    $tests['Database Connection'] = [
        'status' => true,
        'message' => 'Connected successfully ✓'
    ];
    
    // Test 5: Check Tables Exist
    $requiredTables = ['users', 'products', 'categories', 'orders', 'order_items', 'cart'];
    $result = $conn->query("SHOW TABLES");
    $existingTables = [];
    while ($row = $result->fetch_array()) {
        $existingTables[] = $row[0];
    }
    
    foreach ($requiredTables as $table) {
        $exists = in_array($table, $existingTables);
        $tests["Table: $table"] = [
            'status' => $exists,
            'message' => $exists ? 'Exists ✓' : 'Missing ✗'
        ];
        if (!$exists) $allPassed = false;
    }
    
    // Test 6: Check Sample Data
    $productCount = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
    $tests['Sample Products'] = [
        'status' => $productCount > 0,
        'message' => "$productCount products found " . ($productCount > 0 ? '✓' : '✗')
    ];
    
    $userCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
    $tests['Sample Users'] = [
        'status' => $userCount > 0,
        'message' => "$userCount users found " . ($userCount > 0 ? '✓' : '✗')
    ];
    
    $conn->close();
    
} catch (Exception $e) {
    $tests['Database Connection'] = [
        'status' => false,
        'message' => 'Failed: ' . $e->getMessage() . ' ✗'
    ];
    $allPassed = false;
}

// Test 7: Directory Permissions
$writableDirs = ['logs'];
foreach ($writableDirs as $dir) {
    $writable = is_writable($dir);
    $tests["Directory: $dir"] = [
        'status' => $writable,
        'message' => $writable ? 'Writable ✓' : 'Not writable ✗'
    ];
    if (!$writable) $allPassed = false;
}

// Test 8: Session Support
session_start();
$_SESSION['test'] = 'working';
$sessionWorks = isset($_SESSION['test']);
$tests['PHP Sessions'] = [
    'status' => $sessionWorks,
    'message' => $sessionWorks ? 'Working ✓' : 'Not working ✗'
];
session_destroy();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Diagnostics - ShopHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        .test-container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .test-item {
            padding: 15px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #ccc;
        }
        .test-pass {
            background: #d4edda;
            border-left-color: #28a745;
        }
        .test-fail {
            background: #f8d7da;
            border-left-color: #dc3545;
        }
        .status-icon {
            font-size: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="test-container">
            <div class="text-center mb-4">
                <?php if ($allPassed): ?>
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h1 class="mt-3 text-success">All Systems Ready! ✓</h1>
                    <p class="lead">Your e-commerce platform is 100% configured and ready to use.</p>
                <?php else: ?>
                    <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                    <h1 class="mt-3 text-warning">Configuration Issues Detected</h1>
                    <p class="lead">Please fix the issues below before using the system.</p>
                <?php endif; ?>
            </div>
            
            <h3 class="mb-3"><i class="fas fa-clipboard-check"></i> System Diagnostics</h3>
            
            <?php foreach ($tests as $name => $test): ?>
                <div class="test-item <?php echo $test['status'] ? 'test-pass' : 'test-fail'; ?>">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?php echo $name; ?></strong>
                            <p class="mb-0 text-muted"><?php echo $test['message']; ?></p>
                        </div>
                        <div class="status-icon">
                            <?php if ($test['status']): ?>
                                <i class="fas fa-check-circle text-success"></i>
                            <?php else: ?>
                                <i class="fas fa-times-circle text-danger"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <?php if ($allPassed): ?>
                <div class="alert alert-success mt-4">
                    <h5><i class="fas fa-rocket"></i> Ready to Launch!</h5>
                    <p class="mb-2">Your installation is complete. Here's what you can do:</p>
                    <ul>
                        <li><a href="index.php" class="alert-link">Visit Homepage</a></li>
                        <li><a href="login.php" class="alert-link">Login</a> with username: <code>admin</code> and password: <code>admin123</code></li>
                        <li><a href="products.php" class="alert-link">Browse Products</a></li>
                        <li><a href="register.php" class="alert-link">Create New Account</a></li>
                    </ul>
                </div>
                
                <div class="text-center mt-4">
                    <a href="index.php" class="btn btn-success btn-lg">
                        <i class="fas fa-home"></i> Go to Website
                    </a>
                    <a href="login.php" class="btn btn-primary btn-lg ms-2">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            <?php else: ?>
                <div class="alert alert-danger mt-4">
                    <h5><i class="fas fa-tools"></i> Action Required</h5>
                    <p>Please fix the failed tests above. Common solutions:</p>
                    <ul>
                        <li><strong>Database errors:</strong> Import <code>database.sql</code> in phpMyAdmin</li>
                        <li><strong>Missing files:</strong> Ensure all files are uploaded correctly</li>
                        <li><strong>Permission errors:</strong> Check folder permissions (logs directory)</li>
                        <li><strong>PHP extensions:</strong> Enable required extensions in php.ini</li>
                    </ul>
                    <p class="mb-0">After fixing issues, <a href="test_connection.php" class="alert-link">refresh this page</a>.</p>
                </div>
            <?php endif; ?>
            
            <div class="mt-4 text-center text-muted">
                <small>
                    <i class="fas fa-info-circle"></i> 
                    Delete this file (<code>test_connection.php</code>) after successful setup for security.
                </small>
            </div>
        </div>
    </div>
</body>
</html>
