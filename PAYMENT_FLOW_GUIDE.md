# Complete M-Pesa Payment Flow Implementation

## Overview

Your payment system now handles **real M-Pesa success and failure scenarios** with:
- ✅ STK Push initiation
- ✅ Real-time payment status polling
- ✅ M-Pesa callback handling (success/failure)
- ✅ Database tracking
- ✅ Auto-redirect on confirmation
- ✅ Professional UI with animations

---

## How It Works

### **Step 1: User Initiates Payment**
1. User clicks "CONFIRM ORDER" on checkout page
2. Redirected to `payment.php` with amount and order_id
3. User enters M-Pesa phone number
4. Clicks "SEND STK PUSH"

### **Step 2: STK Push Sent**
1. `mpesa_handler.php` receives phone number
2. Validates credentials and phone format
3. Sends STK push request to M-Pesa Daraja API
4. Receives CheckoutRequestID
5. **Stores CheckoutRequestID in database** with order
6. Redirects to `payment_status.php`

### **Step 3: Real-Time Status Polling**
1. `payment_status.php` shows pending state
2. JavaScript polls `check_payment_status.php` every 2 seconds
3. Checks database for payment confirmation
4. Timeout after 2 minutes

### **Step 4: M-Pesa Callback**
When user completes payment on phone:
1. M-Pesa sends callback to `mpesa_callback.php`
2. Callback validates and logs transaction
3. **Updates order status** to "confirmed" or "failed"
4. Stores M-Pesa receipt number

### **Step 5: Auto-Redirect**
1. JavaScript detects payment confirmation
2. Shows success message with receipt
3. Auto-redirects to dashboard
4. User sees confirmed order

---

## Files & Changes

| File | Change | Purpose |
|------|--------|---------|
| `update_database.sql` | NEW | Add payment tracking columns to orders table |
| `mpesa_handler.php` | UPDATED | Store CheckoutRequestID, add validation |
| `payment.php` | UPDATED | Pass order_id to handler |
| `payment_status.php` | UPDATED | Real-time polling, dynamic UI |
| `check_payment_status.php` | NEW | API endpoint for status checks |
| `mpesa_callback.php` | UPDATED | Update order status on payment |
| `test_payment_simulator.php` | NEW | Test success/failure without real M-Pesa |

---

## Database Setup

### Run This SQL:
```sql
ALTER TABLE `orders` ADD COLUMN `CheckoutRequestID` VARCHAR(255) UNIQUE AFTER `OrderID`;
ALTER TABLE `orders` ADD COLUMN `MpesaReceiptNumber` VARCHAR(100) AFTER `CheckoutRequestID`;
ALTER TABLE `orders` ADD COLUMN `PhoneNumber` VARCHAR(20) AFTER `MpesaReceiptNumber`;
ALTER TABLE `orders` ADD COLUMN `PaymentStatus` ENUM('pending', 'confirmed', 'failed') DEFAULT 'pending' AFTER `Status`;
ALTER TABLE `orders` ADD COLUMN `PaymentTimestamp` TIMESTAMP NULL AFTER `PaymentStatus`;
ALTER TABLE `orders` ADD INDEX `idx_checkout_request` (`CheckoutRequestID`);
ALTER TABLE `orders` ADD INDEX `idx_payment_status` (`PaymentStatus`);
```

Or import the file: `update_database.sql`

---

## Testing the Payment Flow

### **Option 1: Test with Real M-Pesa (Sandbox)**

1. **Start PHP server & ngrok**
   ```bash
   php -S localhost:8001
   ngrok http 8001
   ```

2. **Register callback in Daraja**
   - Go to your app in Daraja portal
   - Set Callback URL: `https://your-ngrok-url/mpesa_callback.php`

3. **Checkout flow**
   - Add items to cart
   - Go to checkout
   - Enter phone: `254708374149` (Safaricom test number)
   - Click "SEND STK PUSH"
   - Wait for STK on phone (may take 10-15 seconds)
   - Enter PIN to complete
   - See real success message

### **Option 2: Quick Test with Simulator (Recommended for Testing)**

This simulates payment success/failure without waiting for M-Pesa:

1. **Checkout normally** (same steps as above)
2. **After STK is sent**, open test simulator in a new tab:
   ```
   http://localhost:8001/test_payment_simulator.php?action=success&order_id=1
   ```

3. **Simulator updates order in database**
4. **JavaScript polling detects the change**
5. **UI updates to show success** ✓

### **To Test Failure:**
```
http://localhost:8001/test_payment_simulator.php?action=failed&order_id=1
```

---

## What Actually Happens

### **When Payment is Initiated**

```
1. CheckoutRequestID saved in database with order
2. User sees pending status
3. JavaScript starts polling database every 2 seconds
4. Shows loading spinner
5. Counts down 120 seconds
```

### **When Payment Succeeds**

```
Real Flow:
- User enters M-Pesa PIN on phone
- M-Pesa processes payment
- M-Pesa sends callback to mpesa_callback.php
- Database updated with:
  * PaymentStatus = 'confirmed'
  * Status = 'paid'
  * MpesaReceiptNumber = 'SWJ...'
  * PaymentTimestamp = NOW()

JavaScript detects change:
- Stops polling
- Updates UI to show success
- Shows M-Pesa receipt number
- Auto-redirects to dashboard in 3 seconds
```

### **When Payment Fails**

```
If user cancels or payment declines:
- M-Pesa sends callback with failure code
- Database updated with:
  * PaymentStatus = 'failed'
  * Status = 'cancelled'
  * PaymentTimestamp = NOW()

JavaScript detects change:
- Stops polling
- Updates UI to show failure message
- Offers retry option
```

### **When Polling Timeout (2 minutes)**

```
If no M-Pesa callback received:
- JavaScript stops after 60 polls (120 seconds)
- Shows timeout message
- Offers option to "Check Again"
- Order remains in pending state
- User can retry or contact support
```

---

## Database Fields Explanation

| Column | Type | Purpose |
|--------|------|---------|
| `CheckoutRequestID` | VARCHAR(255) | Unique ID from M-Pesa to match responses |
| `MpesaReceiptNumber` | VARCHAR(100) | M-Pesa transaction receipt (e.g., SWJ20260429...) |
| `PhoneNumber` | VARCHAR(20) | M-Pesa phone that paid |
| `PaymentStatus` | ENUM | Tracks: pending → confirmed/failed |
| `PaymentTimestamp` | TIMESTAMP | When payment was confirmed/failed |

---

## Logs & Debugging

### **Check Payment Logs:**
```bash
tail -f mpesa_logs.txt
```

### **Example Log Output:**
```
[TEST] 2026-04-29 20:45:30 - SIMULATED PAYMENT SUCCESS
Order ID: 1
M-Pesa Code: SWJ202604292045
Amount: 5000 KES

2026-04-29 20:45:32 - ===== CALLBACK RECEIVED =====
{"Body":{"stkCallback":{"CheckoutRequestID":"...","ResultCode":0,...}}}
✓ ORDER PAYMENT CONFIRMED
Order ID: 1
User ID: 1
Amount: 5000 KES
M-Pesa Receipt: SWJ202604292045
Phone: 254712345678
```

---

## Payment Status Codes

### **M-Pesa Response Codes:**
| Code | Meaning |
|------|---------|
| 0 | Success |
| 1 | Insufficient Funds |
| 2 | Less Than Minimum Transaction Value |
| 3 | More Than Maximum Transaction Value |
| 4 | Invalid Account Number |
| 5 | Account Disabled |
| 6 | Transaction Failed |
| 17 | Original Transaction ID is invalid |
| 25 | Invalid Mandates |
| 26 | Bank Account Locked |

### **Payment Status in Database:**
| Status | Meaning |
|--------|---------|
| `pending` | Waiting for M-Pesa confirmation |
| `confirmed` | Payment received successfully |
| `failed` | Payment declined/cancelled |

---

## Production Checklist

- [ ] Update endpoints from `sandbox.safaricom.co.ke` to `api.safaricom.co.ke`
- [ ] Use production Consumer Key/Secret from Daraja
- [ ] Change BusinessShortCode from test (174379) to your actual code
- [ ] Update Passkey from sandbox to production
- [ ] Register real callback URL (HTTPS) in Daraja
- [ ] Remove or restrict access to `test_payment_simulator.php`
- [ ] Enable HTTPS for your domain
- [ ] Test with real M-Pesa accounts
- [ ] Monitor `mpesa_logs.txt` for issues
- [ ] Set up order confirmation emails
- [ ] Add payment receipt to user dashboard

---

## Support & Troubleshooting

### **Problem: "Invalid Access Token"**
- ✓ Verify Consumer Key/Secret in mpesa_handler.php
- ✓ Ensure credentials are from Daraja (not fake)

### **Problem: "Callback not received"**
- ✓ Check ngrok is running: `ngrok http 8001`
- ✓ Verify callback URL is registered in Daraja
- ✓ Check firewall allows inbound HTTPS

### **Problem: "Order not found"**
- ✓ Verify order_id is passed correctly
- ✓ Check user is logged in (session exists)
- ✓ Verify CheckoutRequestID was saved to database

### **Problem: "Stuck on pending state"**
- ✓ Use test simulator to manually trigger success/failure
- ✓ Check `mpesa_logs.txt` for callback details
- ✓ Verify JavaScript console for errors

### **Problem: Auto-redirect not working**
- ✓ Check browser console for JavaScript errors
- ✓ Verify `check_payment_status.php` is accessible
- ✓ Check database query permissions

---

## Files Modified Summary

### mpesa_handler.php
```php
// Now saves CheckoutRequestID to database
$checkout_safe = $conn->real_escape_string($checkout_request_id);
$sql = "UPDATE orders SET CheckoutRequestID = '$checkout_safe'...";
```

### payment_status.php
```javascript
// Polls database every 2 seconds
const pollInterval = setInterval(checkPaymentStatus, 2000);

// Updates UI based on database status
if (data.status === 'confirmed') {
    // Show success
} else if (data.status === 'failed') {
    // Show failure
}
```

### mpesa_callback.php
```php
// Updates order status on callback
$update_query = "UPDATE orders SET 
    PaymentStatus = 'confirmed',
    Status = 'paid',
    MpesaReceiptNumber = '$mpesa_code_safe'
    ...";
```

---

## Quick Start Commands

```bash
# 1. Start servers
php -S localhost:8001 &
ngrok http 8001 &

# 2. Run database migrations
mysql -u root fashion_store < update_database.sql

# 3. Test checkout flow
# Open: http://localhost:8001/index.php
# Add item to cart → Checkout → Enter phone → Send STK

# 4. Simulate success (in another tab)
# http://localhost:8001/test_payment_simulator.php?action=success&order_id=1

# 5. Check logs
tail -f mpesa_logs.txt
```

---

**Now your payment system handles real M-Pesa success and failure scenarios! 🎉**
