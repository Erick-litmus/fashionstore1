<?php
/**
 * Check Payment Status - API Endpoint
 * Called by payment_status.php JavaScript to check if payment was confirmed
 * Returns JSON with payment status
 */

session_start();
include 'config.php';

header('Content-Type: application/json');

// Get parameters
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$checkout_id = isset($_GET['checkout_id']) ? $conn->real_escape_string($_GET['checkout_id']) : '';
$user_id = $_SESSION['user_id'] ?? 0;

// Validate inputs
if (!$order_id || !$checkout_id || !$user_id) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid parameters'
    ]);
    exit();
}

// Check payment status in database
$query = "SELECT PaymentStatus, Status, TotalAmount, MpesaReceiptNumber 
          FROM orders 
          WHERE OrderID = $order_id 
          AND UserID = $user_id 
          AND CheckoutRequestID = '$checkout_id'
          LIMIT 1";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    $order = $result->fetch_assoc();
    
    // Get payment status
    $payment_status = $order['PaymentStatus'];
    $order_status = $order['Status'];
    $amount = $order['TotalAmount'];
    $receipt = $order['MpesaReceiptNumber'];
    
    if ($payment_status === 'confirmed') {
        // Payment successful
        echo json_encode([
            'status' => 'confirmed',
            'message' => 'Payment successfully confirmed',
            'order_id' => $order_id,
            'amount' => $amount,
            'receipt' => $receipt
        ]);
    } elseif ($payment_status === 'failed') {
        // Payment failed
        echo json_encode([
            'status' => 'failed',
            'message' => 'Payment failed',
            'reason' => 'Your M-Pesa payment was declined or cancelled',
            'order_id' => $order_id
        ]);
    } else {
        // Still pending
        echo json_encode([
            'status' => 'pending',
            'message' => 'Payment still pending. Waiting for M-Pesa confirmation...',
            'order_id' => $order_id
        ]);
    }
} else {
    // Order not found
    echo json_encode([
        'status' => 'error',
        'message' => 'Order not found'
    ]);
}
?>