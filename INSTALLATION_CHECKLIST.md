# Installation Checklist ✓

Use this checklist to ensure your e-commerce system is 100% ready.

## Prerequisites ✓
- [ ] XAMPP installed
- [ ] Apache running
- [ ] MySQL running
- [ ] Web browser ready

## Database Setup ✓
- [ ] phpMyAdmin accessible at `http://localhost/phpmyadmin`
- [ ] Database `ecommerce_db` created
- [ ] `database.sql` imported successfully
- [ ] All tables created (users, products, categories, orders, order_items, cart)
- [ ] Sample data inserted (7 products, 1 admin user, 4 categories)

## File Structure ✓
- [ ] All PHP files present in root directory
- [ ] `config/` folder with database.php and config.php
- [ ] `includes/` folder with functions.php, header.php, footer.php
- [ ] `api/` folder with all API endpoints
- [ ] `logs/` folder created with security files

## Configuration ✓
- [ ] Database credentials correct in `config/database.php`
- [ ] Site configuration set in `config/config.php`
- [ ] `.htaccess` file present for security
- [ ] `.gitignore` file configured

## Core Pages ✓
- [ ] `index.php` - Homepage
- [ ] `products.php` - Product listing
- [ ] `product_detail.php` - Product details
- [ ] `cart.php` - Shopping cart
- [ ] `checkout.php` - Checkout page
- [ ] `login.php` - Login page
- [ ] `register.php` - Registration page
- [ ] `logout.php` - Logout handler
- [ ] `profile.php` - User profile
- [ ] `orders.php` - Order history
- [ ] `order_detail.php` - Order details
- [ ] `order_confirmation.php` - Order confirmation

## API Endpoints ✓
- [ ] `api/cart_actions.php` - Cart operations
- [ ] `api/process_order.php` - Order processing
- [ ] `api/paypal_payment.php` - PayPal integration
- [ ] `api/paypal_success.php` - PayPal callback
- [ ] `api/mpesa_payment.php` - M-PESA integration
- [ ] `api/mpesa_callback.php` - M-PESA callback

## Security ✓
- [ ] Password hashing enabled
- [ ] SQL injection protection (prepared statements)
- [ ] XSS protection (input sanitization)
- [ ] Session management working
- [ ] Config files protected
- [ ] Directory listing disabled
- [ ] Log files protected

## Testing ✓
- [ ] Run `test_connection.php` and verify all tests pass
- [ ] Homepage loads: `http://localhost/Ecommerce_Page`
- [ ] Can register new user
- [ ] Can login (admin/admin123)
- [ ] Products display correctly
- [ ] Can add products to cart
- [ ] Cart calculations correct
- [ ] Can proceed to checkout
- [ ] Payment options visible
- [ ] Orders are created successfully
- [ ] Order history displays

## Optional Features (Production) ⚠️
- [ ] PayPal credentials configured
- [ ] M-PESA credentials configured
- [ ] SMTP email settings configured
- [ ] Custom product images uploaded
- [ ] Site name customized
- [ ] Colors/branding customized

## Post-Installation ✓
- [ ] Delete `test_connection.php` (after testing)
- [ ] Change default admin password
- [ ] Add real products
- [ ] Test all payment methods
- [ ] Set up backups
- [ ] Configure SSL (for production)

## Verification Steps

### 1. Run System Test
```
http://localhost/Ecommerce_Page/test_connection.php
```
All tests should show green checkmarks ✓

### 2. Test User Flow
1. Visit homepage
2. Browse products
3. Register new account
4. Add items to cart
5. Complete checkout
6. View order confirmation

### 3. Test Admin Account
1. Login with admin/admin123
2. View profile
3. Check order history
4. Update profile information

## Success Criteria ✓

Your installation is 100% complete when:
- ✅ All database tables created
- ✅ All files present and configured
- ✅ Test page shows all green
- ✅ Can complete a full purchase flow
- ✅ No PHP errors displayed
- ✅ Cart functions correctly
- ✅ Orders are created and stored
- ✅ Payment methods accessible

## Troubleshooting

### If test_connection.php shows red X:
1. **Database issues**: Re-import database.sql
2. **File missing**: Re-upload missing files
3. **Permissions**: Check logs/ folder is writable
4. **PHP version**: Upgrade to PHP 7.4+
5. **Extensions**: Enable mysqli, pdo_mysql in php.ini

### If page shows blank:
1. Check Apache is running
2. Enable error display in php.ini
3. Check PHP error logs
4. Verify file paths are correct

### If login fails:
1. Check database has admin user
2. Verify password is hashed correctly
3. Clear browser cookies
4. Check session_start() is working

## Support Resources

- Main Documentation: `README.md`
- Quick Setup: `SETUP_GUIDE.md`
- Function Reference: `includes/functions.php`

---

**When all items are checked, your system is 100% ready! 🎉**
