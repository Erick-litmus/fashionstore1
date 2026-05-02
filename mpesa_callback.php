<?php
/**
 * M-Pesa Callback Handler
 * This file receives payment confirmation from Safaricom Daraja API
 * 
 * IMPORTANT: This URL must be:
 * 1. Publicly accessible (HTTPS)
 * 2. Registered in your Daraja app settings
 * 3. Able to receive POST requests from Safaricom
 */

include 'config.php';

// Log the incoming request for debugging
$log_file = 'mpesa_logs.txt';
$callback_data = file_get_contents('php://input');

// Log raw callback
file_put_contents($log_file, "\n" . date('Y-m-d H:i:s') . " - ===== CALLBACK RECEIVED =====\n", FILE_APPEND);
file_put_contents($log_file, $callback_data . "\n", FILE_APPEND);

// Parse the callback response
$response = json_decode($callback_data);

// Prepare acknowledgment response (required by Daraja)
$acknowledge = array(
    'ResultCode' => 0,
    'ResultDesc' => 'Service processed successfully'
);

// Send acknowledgment back to M-Pesa (required - do this FIRST)
header('Content-type: application/json');
echo json_encode($acknowledge);

// Now process the payment result
if (!empty($response->Result)) {
    $resultCode = $response->Result->ResultCode;
    $resultDesc = $response->Result->ResultDesc;
    $merchantRequestID = $response->Result->MerchantRequestID ?? '';
    
    // Extract STK callback data
    if (!empty($response->Body->stkCallback)) {
        $stkCallback = $response->Body->stkCallback;
        $checkoutRequestID = $stkCallback->CheckoutRequestID ?? '';
        $resultCode = $stkCallback->ResultCode ?? '';
        $resultDesc = $stkCallback->ResultDesc ?? '';
        
        // Log the important details
        $log_entry = "Checkout Request ID: $checkoutRequestID\n";
        $log_entry .= "Result Code: $resultCode\n";
        $log_entry .= "Result Description: $resultDesc\n";
        file_put_contents($log_file, $log_entry, FILE_APPEND);
        
        // Find the order by CheckoutRequestID
        $checkout_safe = $conn->real_escape_string($checkoutRequestID);
        $order_query = "SELECT OrderID, UserID, TotalAmount FROM orders 
                       WHERE CheckoutRequestID = '$checkout_safe' 
                       LIMIT 1";
        
        $order_result = $conn->query($order_query);
        
        if ($order_result && $order_result->num_rows > 0) {
            $order = $order_result->fetch_assoc();
            $order_id = $order['OrderID'];
            $user_id = $order['UserID'];
            $amount = $order['TotalAmount'];
            
            if ($resultCode == 0) {
                // Payment was successful
                file_put_contents($log_file, "✓ PAYMENT SUCCESSFUL\n", FILE_APPEND);
                
                // Extract payment details from callback metadata
                if (!empty($stkCallback->CallbackMetadata)) {
                    $callbackMetadata = $stkCallback->CallbackMetadata->Item;
                    $mpesa_code = '';
                    $phone = '';
                    $trans_time = '';
                    
                    // Extract values from metadata array
                    foreach ($callbackMetadata as $metadata) {
                        if ($metadata->Name == 'Amount') {
                            $paid_amount = $metadata->Value;
                        } elseif ($metadata->Name == 'MpesaReceiptNumber') {
                            $mpesa_code = $metadata->Value;
                        } elseif ($metadata->Name == 'PhoneNumber') {
                            $phone = $metadata->Value;
                        } elseif ($metadata->Name == 'TransactionDate') {
                            $trans_time = $metadata->Value;
                        }
                    }
                    
                    // Update order status to confirmed (payment successful)
                    $mpesa_code_safe = $conn->real_escape_string($mpesa_code);
                    $phone_safe = $conn->real_escape_string($phone);
                    
                    $update_query = "UPDATE orders 
                                    SET PaymentStatus = 'confirmed',
                                        Status = 'paid',
                                        MpesaReceiptNumber = '$mpesa_code_safe',
                                        PhoneNumber = '$phone_safe',
                                        PaymentTimestamp = NOW(),
                                        PaymentMethod = 'mpesa'
                                    WHERE OrderID = $order_id 
                                    AND UserID = $user_id";
                    
                    if ($conn->query($update_query)) {
                        $success_log = "\n✓ ORDER PAYMENT CONFIRMED\n";
                        $success_log .= "Order ID: $order_id\n";
                        $success_log .= "User ID: $user_id\n";
                        $success_log .= "Amount: $amount KES\n";
                        $success_log .= "M-Pesa Receipt: $mpesa_code\n";
                        $success_log .= "Phone: $phone\n";
                        $success_log .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";
                        file_put_contents($log_file, $success_log, FILE_APPEND);
                    } else {
                        file_put_contents($log_file, "✗ Failed to update order: " . $conn->error . "\n", FILE_APPEND);
                    }
                }
                
            } else {
                // Payment failed
                $failure_log = "\n✗ PAYMENT FAILED\n";
                $failure_log .= "Order ID: $order_id\n";
                $failure_log .= "User ID: $user_id\n";
                $failure_log .= "Result Code: $resultCode\n";
                $failure_log .= "Result Description: $resultDesc\n";
                $failure_log .= "Timestamp: " . date('Y-m-d H:i:s') . "\n";
                file_put_contents($log_file, $failure_log, FILE_APPEND);
                
                // Update order status to failed
                $update_query = "UPDATE orders 
                                SET PaymentStatus = 'failed',
                                    Status = 'cancelled',
                                    PaymentTimestamp = NOW()
                                WHERE OrderID = $order_id 
                                AND UserID = $user_id";
                
                $conn->query($update_query);
            }
        } else {
            // Order not found in database
            file_put_contents($log_file, "✗ ORDER NOT FOUND for CheckoutRequestID: $checkoutRequestID\n", FILE_APPEND);
        }
    }
} else {
    // Unexpected response format
    file_put_contents($log_file, "✗ UNEXPECTED CALLBACK FORMAT\n", FILE_APPEND);
    file_put_contents($log_file, "Full Response: " . json_encode($response) . "\n", FILE_APPEND);
}

file_put_contents($log_file, "===== END CALLBACK =====\n\n", FILE_APPEND);

// IMPORTANT: Always exit after processing
exit(0);
?>