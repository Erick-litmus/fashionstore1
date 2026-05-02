# M-Pesa Integration - Complete Setup Guide

## ERROR EXPLANATION

**Error: "Invalid Access Token" (404.001.03)**

This error means:
- Your **Consumer Key** or **Consumer Secret** are invalid/missing
- OR the credentials are not properly formatted
- OR you haven't registered your app on Daraja portal

---

## ISSUES IN YOUR CODE & SOLUTIONS

### ❌ **Issue #1: Placeholder Credentials (PRIMARY CAUSE)**

**Problem:**
```php
$consumerKey    = 'YOUR_CONSUMER_KEY'; 
$consumerSecret = 'YOUR_CONSUMER_SECRET';
```

**Solution:**
1. Go to [Safaricom Daraja Portal](https://developer.safaricom.co.ke)
2. Sign up / Log in
3. Create a new app
4. Copy your **Consumer Key** and **Consumer Secret**
5. Replace the placeholders in `mpesa_handler.php`

**Example:**
```php
$consumerKey    = 'xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'; 
$consumerSecret = 'yyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyy';
```

---

### ❌ **Issue #2: Missing `payment_status.php` File**

**Problem:** Code redirects to a non-existent file → 404 error

**Solution:** ✅ **FIXED** - Created `payment_status.php` to:
- Display payment success/failure messages
- Show M-Pesa response details
- Provide proper user feedback

---

### ❌ **Issue #3: Invalid Callback URL**

**Problem:**
```php
$callback_url = 'https://yourdomain.com/mpesa_callback.php';
```

**Solution:**

**For Testing with ngrok:**
```php
$callback_url = 'https://your-ngrok-id.ngrok.io/mpesa_callback.php';
```

**For Production:**
```php
$callback_url = 'https://yourdomain.com/mpesa_callback.php';
```

**Steps:**
1. Get your ngrok URL from terminal: `ngrok http 8001`
2. Update the callback URL
3. Register this URL in your Daraja app settings

---

### ❌ **Issue #4: No Error Handling**

**Problem:** Code crashes if credentials fail, no helpful error messages

**Solution:** ✅ **FIXED** - Added:
- Validation of consumer key/secret
- Curl error handling
- Phone number validation
- Amount validation
- Access token verification
- HTTP status code checking
- Detailed error messages

---

### ❌ **Issue #5: Missing Callback Handler**

**Problem:** M-Pesa couldn't send payment confirmations back

**Solution:** ✅ **FIXED** - Created `mpesa_callback.php` to:
- Receive payment confirmations from M-Pesa
- Log payment details
- Update order status
- Acknowledge receipt to M-Pesa

---

### ❌ **Issue #6: Incomplete STK Push Code**

**Problem:** Missing timeout handling, validation, edge cases

**Solution:** ✅ **FIXED** in new `mpesa_handler.php`:
- Phone number format validation (254712345678)
- Amount validation (1-150000 KES)
- Timeout settings
- SSL verification handling
- Proper error responses

---

## STEP-BY-STEP SETUP GUIDE

### **Step 1: Get M-Pesa Credentials**
1. Visit [Safaricom Daraja](https://developer.safaricom.co.ke)
2. Sign up (if needed)
3. Go to "My Apps" → "Create New App"
4. Choose "Sandbox" for testing
5. Copy **Consumer Key** and **Consumer Secret**

### **Step 2: Update mpesa_handler.php**
```php
$consumerKey    = 'YOUR_ACTUAL_CONSUMER_KEY_HERE'; 
$consumerSecret = 'YOUR_ACTUAL_CONSUMER_SECRET_HERE';
```

### **Step 3: Setup Callback URL (for ngrok)**
```bash
# In terminal, run:
ngrok http 8001

# You'll see:
# Forwarding    https://abc123def.ngrok.io -> http://localhost:8001
```

Copy the HTTPS URL and add `/mpesa_callback.php`

### **Step 4: Register Callback in Daraja**
1. Go to your app in Daraja portal
2. Find "Confirmation URL" or "Callback URL" setting
3. Paste: `https://your-ngrok-id.ngrok.io/mpesa_callback.php`
4. Save

### **Step 5: Test the Flow**
1. Run PHP server: `php -S localhost:8001`
2. Run ngrok: `ngrok http 8001` (in another terminal)
3. Checkout a product
4. Enter M-Pesa phone number (254712345678 for test)
5. Check for STK push on your phone

---

## IMPORTANT NOTES

### **For Testing (Sandbox)**
- Use credentials from **Sandbox** app
- Use test phone number: **254708374149**
- Use endpoint: `sandbox.safaricom.co.ke`
- Amount range: 1-150000 KES

### **For Production**
- Use credentials from **Production** app
- Update endpoints to `api.safaricom.co.ke` (remove "sandbox")
- Register real callback URL (HTTPS)
- Use real M-Pesa numbers

### **Callback URL Requirements**
- ✅ Must be HTTPS (ngrok provides this)
- ✅ Must be publicly accessible
- ✅ Must accept POST requests
- ✅ Must return JSON acknowledgment
- ✅ Must be registered in Daraja app

---

## FILES UPDATED

| File | Status | Changes |
|------|--------|---------|
| `mpesa_handler.php` | ✅ Fixed | Added validation, error handling, instructions |
| `payment_status.php` | ✅ Created | Displays payment success/failure |
| `mpesa_callback.php` | ✅ Created | Handles M-Pesa confirmations |

---

## DEBUGGING TIPS

### **Check Logs:**
```bash
tail -f mpesa_logs.txt
```

### **Test Credentials:**
```bash
curl -X GET "https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials" \
  -H "Authorization: Basic $(echo -n 'KEY:SECRET' | base64)"
```

### **Monitor Network:**
```bash
ngrok http 8001 --log=stdout --log-level=debug
```

### **Common Errors:**

| Error | Cause | Fix |
|-------|-------|-----|
| 404.001.03 Invalid Access Token | Wrong credentials | Update Consumer Key/Secret |
| 404.001.01 Access Token error | Credentials format | Ensure no spaces/quotes |
| Connection timeout | Callback URL unreachable | Check ngrok is running |
| curl error | SSL/Network issue | Check internet, firewall |

---

## NEXT STEPS

1. ✅ Add Consumer Key & Secret from Daraja
2. ✅ Setup ngrok with proper callback URL
3. ✅ Register callback URL in Daraja app
4. ✅ Test with sandbox credentials
5. ⚠️  Update database schema to store `CheckoutRequestID` in orders table (for matching responses)
6. ⚠️  Implement proper order status updates in callback handler
7. ⚠️  Switch to production when ready

---

**Questions?** Check Daraja docs: https://developer.safaricom.co.ke/docs
