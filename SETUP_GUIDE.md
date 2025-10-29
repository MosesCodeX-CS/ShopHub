# Quick Setup Guide

Follow these steps to get your e-commerce site running in 5 minutes!

## Step 1: Start XAMPP (1 minute)

1. Open **XAMPP Control Panel**
2. Click **Start** next to **Apache**
3. Click **Start** next to **MySQL**
4. Wait for both to turn green

## Step 2: Create Database (2 minutes)

1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click **"New"** on the left sidebar
3. Enter database name: `ecommerce_db`
4. Click **"Create"**
5. Click **"Import"** tab
6. Click **"Choose File"** and select `database.sql`
7. Click **"Go"** button at bottom

**Done!** Your database is ready with sample products and admin account.

## Step 3: Access Your Site (1 minute)

1. Open browser
2. Go to: `http://localhost/Ecommerce_Page`
3. You should see the homepage!

## Step 4: Login (1 minute)

Use these credentials:
- **Username**: `admin`
- **Password**: `admin123`

## That's It! 🎉

Your e-commerce site is now running!

### What You Can Do Now:

- ✅ Browse products
- ✅ Add items to cart
- ✅ Place orders
- ✅ Test payment methods
- ✅ View order history
- ✅ Update profile

### Next Steps:

1. **Add Your Products**: 
   - Go to phpMyAdmin
   - Click `ecommerce_db` → `products` table
   - Add your own products

2. **Customize**: 
   - Change site name in `config/config.php`
   - Update colors in `includes/header.php`
   - Add your logo

3. **Setup Payments** (Optional):
   - PayPal: Get credentials from [developer.paypal.com](https://developer.paypal.com)
   - M-PESA: Register at [developer.safaricom.co.ke](https://developer.safaricom.co.ke)

## Common Issues

### "Can't connect to database"
- Make sure MySQL is running in XAMPP
- Check that database name is `ecommerce_db`

### "Page not found"
- Verify folder is in `C:\xampp\htdocs\Ecommerce_Page`
- Try: `http://localhost/Ecommerce_Page/index.php`

### Cart not working
- Make sure you're logged in
- Clear browser cache and cookies

## Need Help?

Check the main `README.md` file for detailed documentation!
