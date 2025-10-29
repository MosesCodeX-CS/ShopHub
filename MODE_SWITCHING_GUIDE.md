# 🎛️ M-PESA Mode Switching Guide

Your system now supports **3 different modes** for M-PESA payment testing and production use.

---

## 🎮 Mode 1: DEMO MODE (Any Phone Number)

### ✅ When to Use:
- UI/UX testing with any phone number
- Demonstrating the system to clients
- Testing without making API calls
- Learning/competition purposes
- No Safaricom credentials needed

### 📱 Features:
- ✅ Accept **ANY phone number** (yours, test numbers, anyone's)
- ✅ Simulates successful STK Push
- ✅ No real API calls to Safaricom
- ✅ No actual money involved
- ✅ Perfect for presentations

### 🔧 How to Enable:

**Edit `config/mpesa_config.php`:**
```php
// Change line 45 from false to true
define('MPESA_DEMO_MODE', true);
```

### 🎯 What Happens:
1. User enters any phone number (e.g., 0742784172, 0712345678)
2. System accepts it immediately
3. Shows "DEMO MODE ACTIVE" message
4. No STK Push sent
5. User clicks "I've Completed Payment" to finish

**Perfect for showing the complete user flow without needing Safaricom!**

---

## 🧪 Mode 2: SANDBOX MODE (Safaricom Test Numbers Only)

### ✅ When to Use:
- Real API testing with Safaricom
- Testing callbacks with ngrok
- Learning Daraja API integration
- Debugging API responses
- No business verification needed

### 📱 Features:
- ✅ Real API calls to Safaricom Sandbox
- ✅ Test with **254708374149** only
- ✅ Free testing (no real money)
- ✅ Callback testing with ngrok
- ✅ Learn API responses

### 🔧 How to Enable:

**Edit `config/mpesa_config.php`:**
```php
// Line 39: Keep as sandbox
define('MPESA_ENVIRONMENT', 'sandbox');

// Line 45: Disable demo mode
define('MPESA_DEMO_MODE', false);
```

### 📋 Current Setup (ACTIVE):
- ✅ Ngrok running: `https://5a451c625328.ngrok-free.app`
- ✅ Callback URL configured
- ✅ Consumer Key: Your real key
- ✅ Consumer Secret: Your real secret
- ✅ Shortcode: 174379
- ✅ Passkey: Sandbox default

### 🎯 What Happens:
1. User enters **254708374149**
2. Real API call to Safaricom sandbox
3. Returns success/failure response
4. Callback sent to ngrok URL
5. Shows actual CheckoutRequestID

**Perfect for learning how the API works!**

---

## 🌍 Mode 3: PRODUCTION MODE (Real Phone Numbers)

### ✅ When to Use:
- Live website/app
- Real customer payments
- Actual business transactions
- Any Kenyan M-PESA number
- Real money transfers

### 📱 Features:
- ✅ Accept **ANY Kenyan M-PESA number**
- ✅ Real STK Push to actual phones
- ✅ Real money transactions
- ✅ Production-grade reliability
- ✅ Customer-ready

### 🔧 How to Enable:

**First, get production approval from Safaricom (see PRODUCTION_API_GUIDE.md)**

**Then edit `config/mpesa_config.php`:**
```php
// Line 39: Change to live
define('MPESA_ENVIRONMENT', 'live');

// Line 45: Disable demo mode
define('MPESA_DEMO_MODE', false);

// Update credentials (lines 9, 14, 19, 24):
define('MPESA_CONSUMER_KEY', 'YOUR_PRODUCTION_CONSUMER_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_PRODUCTION_CONSUMER_SECRET');
define('MPESA_SHORTCODE', 'YOUR_PRODUCTION_SHORTCODE');
define('MPESA_PASSKEY', 'YOUR_PRODUCTION_PASSKEY');

// Update callback to your live domain:
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/api/mpesa_callback.php');
```

### 🎯 What Happens:
1. User enters their phone number (e.g., 0712345678)
2. Real API call to Safaricom production
3. **Real STK Push sent to their phone**
4. They enter **real M-PESA PIN**
5. **Real money transferred**
6. Order completed

**Only use when ready for real business!**

---

## 📊 Quick Comparison

| Feature | Demo Mode | Sandbox Mode | Production Mode |
|---------|-----------|--------------|-----------------|
| **Phone Numbers** | Any | 254708374149 only | Any Kenyan |
| **API Calls** | No | Yes (Sandbox) | Yes (Live) |
| **Real Money** | No | No | Yes |
| **STK Push** | No | No | Yes |
| **Callbacks** | No | Yes (with ngrok) | Yes |
| **Approval Needed** | No | No | Yes |
| **Best For** | Demos, UI testing | API learning | Live business |

---

## 🎯 Recommended Workflow

### For Your Competition/Learning:

**Week 1-2: Demo Mode**
```php
define('MPESA_DEMO_MODE', true);
```
- Focus on UI/UX
- Test with any numbers
- Show to instructors/judges
- Perfect the flow

**Week 3-4: Sandbox Mode**
```php
define('MPESA_ENVIRONMENT', 'sandbox');
define('MPESA_DEMO_MODE', false);
```
- Learn real API
- Test with ngrok
- Debug responses
- Understand callbacks

**Production (Future):**
```php
define('MPESA_ENVIRONMENT', 'live');
```
- After getting approval
- For real business
- When ready to launch

---

## 🔄 Switching Modes

### Switch to Demo (Right Now for Testing):

1. Open `config/mpesa_config.php`
2. Find line 45
3. Change:
   ```php
   define('MPESA_DEMO_MODE', false);
   ```
   To:
   ```php
   define('MPESA_DEMO_MODE', true);
   ```
4. Save file
5. **Test with YOUR phone number** (0742784172 or any)
6. It will work immediately!

### Switch to Sandbox (Current - With Ngrok):

1. Line 45: `define('MPESA_DEMO_MODE', false);`
2. Line 39: `define('MPESA_ENVIRONMENT', 'sandbox');`
3. Test with: `254708374149`
4. Real API calls made

### Switch to Production (After Approval):

1. Get credentials from Safaricom
2. Update all credentials
3. Line 39: `define('MPESA_ENVIRONMENT', 'live');`
4. Line 45: `define('MPESA_DEMO_MODE', false);`
5. Test with small amounts first!

---

## 🧪 Test Each Mode

### Demo Mode Test:
```
1. Enable MPESA_DEMO_MODE = true
2. Checkout with phone: 0742784172
3. Should show: "DEMO MODE ACTIVE"
4. Click "I've Completed Payment"
5. Order completes successfully
```

### Sandbox Mode Test (Currently Active):
```
1. Enable MPESA_DEMO_MODE = false
2. Ensure MPESA_ENVIRONMENT = 'sandbox'
3. Checkout with phone: 254708374149
4. Should see: Real API response
5. Monitor ngrok dashboard for callback
```

### Production Mode Test (After Approval):
```
1. Get production credentials
2. Update config with production values
3. Checkout with your phone: 0742784172
4. Receive real STK Push
5. Enter real PIN
6. Money transferred (test with 1 KSh)
```

---

## 📞 Quick Reference

**Current Setup:**
- ✅ Mode: Sandbox
- ✅ Ngrok: Active
- ✅ Demo Mode: Disabled
- ✅ Callback: Configured

**Want to test with your number RIGHT NOW?**
```php
// Just change this one line in mpesa_config.php:
define('MPESA_DEMO_MODE', true);  // Change false to true
```

**Then test with 0742784172 - it will work!**

---

## 🎉 Summary

You now have 3 powerful modes:

1. **🎮 DEMO** - Test UI with any number (No API)
2. **🧪 SANDBOX** - Test API with test number (Free, Learning)
3. **🌍 PRODUCTION** - Real business (After approval)

**Switch between them by editing one line in `mpesa_config.php`!**

Need help? Check:
- `PRODUCTION_API_GUIDE.md` - How to get production access
- `README.md` - Full documentation
- `test_connection.php` - System diagnostics

Happy testing! 🚀
