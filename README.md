# ShopHub E-Commerce System

A complete e-commerce platform built with PHP, MySQL, and Bootstrap. Features modern UI, shopping cart, multiple payment gateways, and order management.

## 🚀 Features

- **User Authentication**: Register, Login, Logout with secure password hashing
- **Product Management**: Browse products by category, search functionality
- **Shopping Cart**: Add, update, remove items with real-time calculations
- **Checkout System**: Complete order processing with multiple payment options
- **Payment Integration**:
  - PayPal Sandbox (ready for production)
  - M-PESA Daraja API (ready for integration)
  - Cash on Delivery
- **Order Management**: Track orders with status updates
- **User Profile**: Manage personal information and view order history
- **Responsive Design**: Modern UI with Bootstrap 5
- **Security**: SQL injection protection, XSS prevention, password hashing

## 📋 Requirements

- **PHP** 7.4 or higher
- **MySQL** 5.7 or higher
- **XAMPP** (or any LAMP/WAMP/MAMP stack)
- **Web Browser** (Chrome, Firefox, Edge, Safari)

## 🛠️ Installation

### Step 1: Setup XAMPP

1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Database Setup

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create a new database or import the SQL file:
   - Click "New" to create database
   - Import `database.sql` file
   - Or manually run the SQL commands from `database.sql`

### Step 3: Configuration

1. Edit `config/config.php` if needed:
   ```php
   // Update if you changed database credentials
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'ecommerce_db');
   ```

2. For PayPal integration (optional):
   - Sign up at [PayPal Developer](https://developer.paypal.com/)
   - Get your Client ID and Secret
   - Update in `config/config.php`:
   ```php
   define('PAYPAL_CLIENT_ID', 'your_client_id');
   define('PAYPAL_SECRET', 'your_secret');
   ```

3. For M-PESA integration (optional):
   - Register at [Safaricom Developer Portal](https://developer.safaricom.co.ke/)
   - Get your credentials
   - Update in `config/config.php`:
   ```php
   define('MPESA_CONSUMER_KEY', 'your_key');
   define('MPESA_CONSUMER_SECRET', 'your_secret');
   define('MPESA_SHORTCODE', 'your_shortcode');
   define('MPESA_PASSKEY', 'your_passkey');
   ```

### Step 4: Access the Application

1. Open your browser
2. Navigate to: `http://localhost/Ecommerce_Page`
3. Use demo credentials to login:
   - **Username**: `admin`
   - **Password**: `admin123`

## 📁 Project Structure

```
Ecommerce_Page/
├── api/                        # API endpoints
│   ├── cart_actions.php       # Cart operations
│   ├── process_order.php      # Order processing
│   ├── paypal_payment.php     # PayPal integration
│   ├── paypal_success.php     # PayPal callback
│   ├── mpesa_payment.php      # M-PESA integration
│   └── mpesa_callback.php     # M-PESA callback
├── config/                     # Configuration files
│   ├── config.php             # General config
│   └── database.php           # Database connection
├── includes/                   # Reusable components
│   ├── functions.php          # Core functions
│   ├── header.php             # Header template
│   └── footer.php             # Footer template
├── index.php                   # Homepage
├── products.php                # Products listing
├── product_detail.php          # Single product view
├── cart.php                    # Shopping cart
├── checkout.php                # Checkout page
├── orders.php                  # Order history
├── order_detail.php            # Single order view
├── order_confirmation.php      # Order confirmation
├── login.php                   # Login page
├── register.php                # Registration page
├── profile.php                 # User profile
├── logout.php                  # Logout handler
├── database.sql                # Database schema
└── README.md                   # Documentation
```

## 🎯 Usage Guide

### For Customers

1. **Register/Login**: Create an account or login with existing credentials
2. **Browse Products**: View all products or filter by category
3. **Add to Cart**: Click "Add to Cart" button on product cards
4. **Checkout**: Review cart and proceed to checkout
5. **Payment**: Choose payment method (PayPal, M-PESA, or Cash on Delivery)
6. **Track Orders**: View order status in "My Orders" section

### Key Functions

#### Product Functions
- `getAllProducts($conn, $category_id, $search)` - Get products with filters
- `getProduct($conn, $product_id)` - Get single product details
- `getAllCategories($conn)` - Get all product categories

#### Cart Functions
- `addToCart($conn, $user_id, $product_id, $quantity)` - Add item to cart
- `getCartItems($conn, $user_id)` - Get user's cart items
- `getCartTotal($conn, $user_id)` - Calculate cart total
- `updateCartQuantity($conn, $cart_id, $quantity)` - Update item quantity
- `removeFromCart($conn, $cart_id)` - Remove item from cart
- `clearCart($conn, $user_id)` - Clear entire cart

#### Order Functions
- `createOrder($conn, $user_id, $payment_method, $transaction_id)` - Create new order
- `getUserOrders($conn, $user_id)` - Get user's order history
- `getOrderDetails($conn, $order_id)` - Get order details
- `updateOrderPaymentStatus($conn, $order_id, $status, $transaction_id)` - Update payment status

#### User Functions
- `registerUser($conn, $username, $email, $password, $full_name, $phone, $address)` - Register new user
- `loginUser($conn, $username, $password)` - Authenticate user
- `isLoggedIn()` - Check if user is logged in

## 🔒 Security Features

- **Password Hashing**: Using PHP's `password_hash()` and `password_verify()`
- **SQL Injection Prevention**: Prepared statements with parameterized queries
- **XSS Protection**: Input sanitization with `htmlspecialchars()`
- **Session Management**: Secure session handling
- **CSRF Protection**: Form validation and session verification

## 💳 Payment Integration

### PayPal Sandbox

1. Create sandbox account at [PayPal Developer](https://developer.paypal.com/)
2. Get test credentials
3. Update `config/config.php` with your credentials
4. Test with sandbox accounts

### M-PESA Integration

1. Register at [Safaricom Developer Portal](https://developer.safaricom.co.ke/)
2. Create an app and get credentials
3. Use STK Push for payment requests
4. Handle callbacks at `api/mpesa_callback.php`

### Cash on Delivery

- No additional setup required
- Orders are marked as "pending" payment
- Payment collected upon delivery

## 🎨 Customization

### Changing Colors

Edit CSS variables in `includes/header.php`:
```css
:root {
    --primary-color: #2563eb;
    --secondary-color: #64748b;
    --success-color: #10b981;
    --danger-color: #ef4444;
}
```

### Adding Products

Use phpMyAdmin or create an admin panel:
```sql
INSERT INTO products (category_id, product_name, description, price, stock_quantity, image_url) 
VALUES (1, 'Product Name', 'Description', 99.99, 50, 'image_url');
```

### Email Configuration

Update SMTP settings in `config/config.php`:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

## 🐛 Troubleshooting

### Database Connection Error
- Check MySQL is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure database `ecommerce_db` exists

### Cart Not Working
- Check if sessions are enabled in PHP
- Clear browser cookies and cache
- Verify user is logged in

### Payment Gateway Issues
- For PayPal: Check credentials and sandbox mode
- For M-PESA: Verify callback URL is accessible
- Check error logs in browser console

### Images Not Loading
- Verify image URLs in database
- Check file permissions
- Use placeholder images or update URLs

## 📝 Database Schema

### Users Table
- `user_id` (Primary Key)
- `username`, `email`, `password`
- `full_name`, `phone`, `address`
- `created_at`

### Products Table
- `product_id` (Primary Key)
- `category_id` (Foreign Key)
- `product_name`, `description`
- `price`, `stock_quantity`, `image_url`
- `created_at`

### Orders Table
- `order_id` (Primary Key)
- `user_id` (Foreign Key)
- `total_amount`, `payment_method`
- `payment_status`, `order_status`
- `transaction_id`, `created_at`

### Cart Table
- `cart_id` (Primary Key)
- `user_id`, `product_id` (Foreign Keys)
- `quantity`, `added_at`

## 🚀 Deployment

### For Production

1. **Change Database Credentials**: Update production database details
2. **Update Site URL**: Change `SITE_URL` in `config/config.php`
3. **Enable HTTPS**: Use SSL certificate
4. **Switch Payment to Live**: Change PayPal/M-PESA to production mode
5. **Remove Debug Info**: Disable error display in PHP
6. **Backup Database**: Regular automated backups
7. **Security**: Update `.htaccess` for security headers

## 📞 Support

For issues or questions:
- Check the troubleshooting section
- Review PHP error logs
- Verify database connections
- Check browser console for JavaScript errors

## 📄 License

This project is for educational purposes. Free to use and modify.

## 👨‍💻 Developer Notes

- Built with PHP 8.x compatibility
- Uses Bootstrap 5.3 for responsive design
- Font Awesome 6.4 for icons
- jQuery 3.6 for AJAX operations
- PDO/MySQLi for database operations

## 🎓 Learning Resources

- [PHP Documentation](https://www.php.net/docs.php)
- [MySQL Documentation](https://dev.mysql.com/doc/)
- [Bootstrap Documentation](https://getbootstrap.com/docs/)
- [PayPal Developer Guide](https://developer.paypal.com/docs/)
- [M-PESA Daraja API](https://developer.safaricom.co.ke/docs)

---

**Version**: 1.0.0  
**Last Updated**: 2025  
**Status**: Production Ready

