# M-PESA Production API Application Guide

## 🎯 Overview
This guide will help you apply for M-PESA Production API to enable real phone number testing with actual STK Push.

---

## 📋 Requirements

### Business Documents Needed:
1. ✅ **Business Registration Certificate**
   - Certificate of Incorporation (for companies)
   - Business Registration (for sole proprietors)
   - Partnership Deed (for partnerships)

2. ✅ **KRA PIN Certificate**
   - Tax compliance certificate
   - KRA PIN for business

3. ✅ **ID Copies**
   - Director's/Owner's National ID
   - Passport (if applicable)

4. ✅ **M-PESA Paybill/Till Number** (Optional but recommended)
   - Apply separately if you don't have one
   - Required for receiving payments

---

## 🚀 Step-by-Step Application Process

### Step 1: Login to Daraja Portal
1. Go to [https://developer.safaricom.co.ke/](https://developer.safaricom.co.ke/)
2. Login with your account (mosesmk360@gmail.com)
3. Navigate to **"My Apps"**

### Step 2: Select Your App
1. Click on **"Ecommerce_site"** (your existing app)
2. Look for **"Go Live"** or **"Production"** button
3. Click to start production application

### Step 3: Fill Application Form
You'll need to provide:

**Business Information:**
- Business Name
- Business Registration Number
- KRA PIN
- Physical Address
- Contact Information

**Technical Information:**
- Website URL (you can use your ngrok URL temporarily)
- Expected transaction volume
- Integration type (Lipa Na M-Pesa Online)

**Upload Documents:**
- Business registration certificate (PDF/Image)
- KRA PIN certificate (PDF/Image)
- ID copies (PDF/Image)

### Step 4: Submit for Review
1. Review all information
2. Click **"Submit Application"**
3. Wait for email confirmation

### Step 5: Verification Process
**Timeline:** 1-3 business days

**What Happens:**
- Safaricom reviews your documents
- May contact you for clarification
- Verify business legitimacy
- Check technical integration

**You'll receive:**
- Email notification when approved
- Production credentials
- Production shortcode (or use existing paybill)

### Step 6: Get Production Credentials
Once approved:

1. Go to your app in Daraja Portal
2. Switch to **"Production"** environment
3. Get your credentials:
   - Production Consumer Key
   - Production Consumer Secret
   - Production Shortcode
   - Production Passkey

---

## 🔄 Alternative: Quick Testing Option

### If You Don't Have Business Documents Yet:

**Option A: Use Personal Till Number**
1. Register M-PESA Till (Lipa Na M-PESA)
2. Get Till number from Safaricom
3. Use for testing with small amounts
4. Any phone can send payments

**Option B: Contact Safaricom Support**
- Call: 0722000000
- Email: apisupport@safaricom.co.ke
- Explain you're a student/developer
- Request sandbox extension or test credentials

**Option C: Partner Integration**
- Some payment gateway providers offer easier integration
- Examples: Pesapal, Flutterwave, Paystack
- They handle Safaricom compliance
- You just integrate with their API

---

## 💡 After Production Approval

### Update Your System:

**1. Update Credentials in `mpesa_config.php`:**
```php
// Change from sandbox to production
define('MPESA_ENVIRONMENT', 'live');

// Update with production credentials
define('MPESA_CONSUMER_KEY', 'YOUR_PRODUCTION_KEY');
define('MPESA_CONSUMER_SECRET', 'YOUR_PRODUCTION_SECRET');
define('MPESA_SHORTCODE', 'YOUR_PRODUCTION_SHORTCODE');
define('MPESA_PASSKEY', 'YOUR_PRODUCTION_PASSKEY');
```

**2. Update Callback URL:**
```php
// Use your live domain (not ngrok)
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/api/mpesa_callback.php');
```

**3. Test with Real Numbers:**
- Now you can use ANY Kenyan M-PESA number
- Test with 1 KSh transactions
- Real STK push will be sent
- Real payments processed

---

## 🧪 Testing Checklist (After Production)

- [ ] Test with your own phone number
- [ ] Test with different networks (Safaricom only)
- [ ] Test with 1 KSh amount
- [ ] Verify callback is received
- [ ] Check payment confirmation
- [ ] Test payment failures
- [ ] Test timeout scenarios
- [ ] Monitor transaction logs

---

## 📞 Support Contacts

**Safaricom Developer Support:**
- Email: apisupport@safaricom.co.ke
- Phone: 0722000000
- Portal: https://developer.safaricom.co.ke/support

**Documentation:**
- API Docs: https://developer.safaricom.co.ke/Documentation
- FAQs: Check portal support section

---

## ⚠️ Important Notes

1. **Production is LIVE**
   - Real money transactions
   - Be careful with testing
   - Use small amounts (1-10 KSh)

2. **Callback URL Must Be:**
   - Publicly accessible (no localhost)
   - HTTPS (SSL certificate required)
   - Always available (no downtime)

3. **Rate Limits:**
   - Sandbox: 5 requests/second
   - Production: Higher limits (check with Safaricom)

4. **Costs:**
   - No API usage fees
   - Standard M-PESA transaction fees apply
   - Till/Paybill maintenance fees may apply

---

## 🎓 Learning Resources

- **Daraja Academy:** https://developer.safaricom.co.ke/academy
- **Sample Code:** Check GitHub for Daraja samples
- **Community:** Join Safaricom Developer forums

---

**Good Luck with Your Application! 🚀**

When you get production credentials, share them with me and I'll update your system immediately!
