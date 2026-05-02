<?php
/**
 * TEST PAYMENT SIMULATOR
 * Simulates M-Pesa payment success/failure for testing
 * 
 * Usage: 
 * - ?action=success&order_id=1 - Simulate successful payment
 * - ?action=failed&order_id=1 - Simulate failed payment
 * 
 * IMPORTANT: Remove this file from production!
 */

session_start();
include 'config.php';

// Check if admin/test mode
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.0 403 Forbidden');
    echo "Access Denied";
    exit();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$user_id = $_SESSION['user_id'];

if (!$action || !$order_id) {
    echo "Invalid parameters. Use: ?action=success/failed&order_id=1";
    exit();
}

// Get order details
$query = "SELECT OrderID, CheckoutRequestID, TotalAmount, PhoneNumber 
          FROM orders 
          WHERE OrderID = $order_id 
          AND UserID = $user_id
          LIMIT 1";

$result = $conn->query($query);

if (!$result || $result->num_rows === 0) {
    echo "Order not found";
    exit();
}

$order = $result->fetch_assoc();
$checkout_id = $order['CheckoutRequestID'];
$amount = $order['TotalAmount'];

if ($action === 'success') {
    // Simulate successful payment
    $mpesa_code = 'SWJ' . date('YmdHis');
    $mpesa_code_safe = $conn->real_escape_string($mpesa_code);
    
    $update_query = "UPDATE orders 
                    SET PaymentStatus = 'confirmed',
                        Status = 'paid',
                        MpesaReceiptNumber = '$mpesa_code_safe',
                        PaymentTimestamp = NOW(),
                        PaymentMethod = 'mpesa'
                    WHERE OrderID = $order_id 
                    AND UserID = $user_id";
    
    if ($conn->query($update_query)) {
        // Log the action
        $log_file = 'mpesa_logs.txt';
        file_put_contents($log_file, "\n[TEST] " . date('Y-m-d H:i:s') . " - SIMULATED PAYMENT SUCCESS\n", FILE_APPEND);
        file_put_contents($log_file, "Order ID: $order_id\n", FILE_APPEND);
        file_put_contents($log_file, "M-Pesa Code: $mpesa_code\n", FILE_APPEND);
        file_put_contents($log_file, "Amount: $amount KES\n\n", FILE_APPEND);
        
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Payment simulated successfully', 'mpesa_code' => $mpesa_code]);
            exit();
        }

        echo "<h2>✓ Payment Simulated as SUCCESS</h2>";
        echo "<p>M-Pesa Code: <strong>$mpesa_code</strong></p>";
        echo "<p>Amount: <strong>KES $amount</strong></p>";
        echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
    } else {
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
            exit();
        }
        echo "Error updating order: " . $conn->error;
    }
    
} elseif ($action === 'failed') {
    // Simulate failed payment
    $update_query = "UPDATE orders 
                    SET PaymentStatus = 'failed',
                        Status = 'cancelled',
                        PaymentTimestamp = NOW()
                    WHERE OrderID = $order_id 
                    AND UserID = $user_id";
    
    if ($conn->query($update_query)) {
        // Log the action
        $log_file = 'mpesa_logs.txt';
        file_put_contents($log_file, "\n[TEST] " . date('Y-m-d H:i:s') . " - SIMULATED PAYMENT FAILURE\n", FILE_APPEND);
        file_put_contents($log_file, "Order ID: $order_id\n", FILE_APPEND);
        file_put_contents($log_file, "Amount: $amount KES\n\n", FILE_APPEND);
        
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Payment failure simulated']);
            exit();
        }

        echo "<h2>✗ Payment Simulated as FAILED</h2>";
        echo "<p>Order has been cancelled.</p>";
        echo "<p>Amount: <strong>KES $amount</strong></p>";
        echo "<p><a href='shopping_cart.php'>Back to Cart</a></p>";
    } else {
        if (isset($_GET['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => $conn->error]);
            exit();
        }
        echo "Error updating order: " . $conn->error;
    }
} else {
    if (isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
        exit();
    }
    echo "Invalid action. Use 'success' or 'failed'";
}

echo "<hr><p><small>This is a test simulator. Remove this file in production.</small></p>";
?>