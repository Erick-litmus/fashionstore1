<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';

/**
 * M-Pesa STK Push Handler
 */

// --- CONFIGURATION ---
$consumerKey    = '2lk6A5ENAfe7YdUJoz1prN9mjYnGH72WF8wd9f7AHEPiw8VH'; 
$consumerSecret = 'jT5G1p0GOACxWNwmxuLR3jvUhFWqw4m1gGShTF1AMGAkGxNm4otxzJm2TbmSJStt'; 
$BusinessShortCode = '174379'; 
$Passkey = 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919'; 

$callback_url = 'https://galvanize-amnesty-unleveled.ngrok-free.dev/mpesa_callback.php';
$access_token_url = 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';
$initiate_url     = 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

// --- HANDLE GET REQUESTS (Prevent White Screen) ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'>";
    echo "<h2>M-Pesa Handler Ready</h2>";
    echo "<p>This page handles payment requests. Please initiate payment from the <a href='payment.php'>Payment Page</a>.</p>";
    echo "</div>";
    exit();
}

// --- MAIN LOGIC (POST) ---
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';
$amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
$_SESSION['last_amount'] = $amount;
$order_id = isset($_POST['order_id']) ? (int)$_POST['order_id'] : null;
$user_id = $_SESSION['user_id'] ?? null;

// Clean phone number
$phone = preg_replace('/[^0-9]/', '', $phone);
if (substr($phone, 0, 1) === '0') $phone = '254' . substr($phone, 1);
if (strlen($phone) === 9) $phone = '254' . $phone;

// Validate
if (strlen($phone) !== 12) {
    die("Error: Invalid phone number format ($phone). Use 2547XXXXXXXX.");
}

// 1. Get Access Token
$curl = curl_init($access_token_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json; charset=utf8']);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($curl, CURLOPT_USERPWD, $consumerKey . ':' . $consumerSecret);
$token_response = curl_exec($curl);
$token_data = json_decode($token_response, true);

if (!isset($token_data['access_token'])) {
    die("Authentication Failed: Check your Consumer Key/Secret.");
}
$access_token = $token_data['access_token'];

// 2. STK Push
$Timestamp = date('YmdHis');
$Password = base64_encode($BusinessShortCode . $Passkey . $Timestamp);

$stk_request = [
    'BusinessShortCode' => $BusinessShortCode,
    'Password' => $Password,
    'Timestamp' => $Timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => $BusinessShortCode,
    'PhoneNumber' => $phone,
    'CallBackURL' => $callback_url,
    'AccountReference' => 'ErickStore',
    'TransactionDesc' => 'Payment'
];

$curl = curl_init($initiate_url);
curl_setopt($curl, CURLOPT_HTTPHEADER, ['Content-Type:application/json', 'Authorization:Bearer ' . $access_token]);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($stk_request));
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$stk_response = curl_exec($curl);
$stk_data = json_decode($stk_response, true);

// 3. Save to Database if successful
if (isset($stk_data['CheckoutRequestID']) && ($stk_data['ResponseCode'] ?? '') == '0') {
    if ($order_id) {
        $checkout_safe = $conn->real_escape_string($stk_data['CheckoutRequestID']);
        $phone_safe = $conn->real_escape_string($phone);
        $conn->query("UPDATE orders SET CheckoutRequestID = '$checkout_safe', PhoneNumber = '$phone_safe', PaymentStatus = 'pending' WHERE OrderID = $order_id");
    }
}

// 4. Redirect
$redirect_url = "payment_status.php?order_id=$order_id&response=" . urlencode($stk_response);
header("Location: $redirect_url");
exit();
?>
