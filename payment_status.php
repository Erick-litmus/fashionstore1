<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Database check - if config.php fails, we want to know
if (!file_exists('config.php')) {
    die("Error: config.php not found. Please ensure it exists in the project root.");
}
include 'config.php';

// Get the response from mpesa_handler
$response = isset($_GET['response']) ? $_GET['response'] : null;
$response_data = json_decode($response, true);
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : null;

// Determine states
$is_pending = isset($response_data['CheckoutRequestID']) && (!isset($response_data['errorCode']) || $response_data['ResponseCode'] == '0');
$is_error = isset($response_data['errorCode']) || ($response_data && !isset($response_data['CheckoutRequestID']));
$checkout_request_id = $response_data['CheckoutRequestID'] ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status - Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: #1a1a2e; /* Dark navy from your styles.css for high contrast */
            color: #fff;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .status-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 100%;
            text-align: center;
            color: #333;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .status-icon { font-size: 4rem; margin-bottom: 20px; }
        .pending-icon { color: #FF9800; }
        .error-icon { color: #f44336; }
        .success-icon { color: #4CAF50; }

        .status-card h2 { margin-top: 0; color: #1a1a2e; }
        .status-message { color: #666; margin-bottom: 25px; line-height: 1.5; }

        /* Phone Simulation */
        .phone-mockup {
            width: 200px;
            height: 400px;
            background: #000;
            border-radius: 30px;
            margin: 20px auto;
            border: 4px solid #333;
            position: relative;
            overflow: hidden;
        }

        .phone-screen {
            background: #fff;
            height: 100%;
            width: 100%;
            padding-top: 15px;
        }

        .stk-prompt {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            border: 1px solid #eee;
            overflow: hidden;
        }

        .stk-header { background: #4CAF50; color: white; padding: 8px; font-size: 12px; font-weight: bold; }
        .stk-body { padding: 12px; font-size: 11px; text-align: left; }
        .stk-footer { display: flex; border-top: 1px solid #eee; }
        .stk-btn { flex: 1; padding: 8px; border: none; background: none; font-size: 11px; font-weight: bold; cursor: pointer; }
        .stk-cancel { color: red; border-right: 1px solid #eee; }
        .stk-pay { color: #4CAF50; }

        .loader {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #FF9800;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
            margin: 15px auto;
        }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        .btn-action {
            display: inline-block;
            padding: 12px 24px;
            background: #1a1a2e;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
        }

        .test-box {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 1px dashed #ccc;
        }

        .test-btn {
            padding: 5px 10px;
            font-size: 11px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            margin: 0 5px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="status-card">
            
            <?php if ($is_pending): ?>
                <div id="pending">
                    <div class="status-icon pending-icon">⌛</div>
                    <h2>Awaiting PIN</h2>
                    <p class="status-message">Check your phone for an M-Pesa prompt and enter your PIN.</p>
                    
                    <div class="phone-mockup">
                        <div class="phone-screen">
                            <div class="stk-prompt">
                                <div class="stk-header">M-PESA</div>
                                <div class="stk-body">
                                    Do you want to pay KES <?php echo number_format($response_data['Amount'] ?? 0, 0); ?> to ERICK STORE?
                                </div>
                                <div class="stk-footer">
                                    <button class="stk-btn stk-cancel">Cancel</button>
                                    <button class="stk-btn stk-pay">Pay</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="loader"></div>
                    <p style="font-size: 12px; color: #888;">Verifying: <span id="timer">120</span>s</p>

                    <div class="test-box">
                        <small style="display:block; margin-bottom:8px;">TEST SIMULATOR</small>
                        <button onclick="test('success')" class="test-btn" style="background:#4CAF50; color:white;">Success</button>
                        <button onclick="test('failed')" class="test-btn" style="background:#f44336; color:white;">Fail</button>
                    </div>
                </div>

                <div id="result" style="display:none;">
                    <div id="res-icon" class="status-icon"></div>
                    <h2 id="res-title"></h2>
                    <p id="res-msg" class="status-message"></p>
                    <div id="res-buttons"></div>
                </div>

                <script>
                    const orderId = <?php echo $order_id ?? 0; ?>;
                    const checkoutId = '<?php echo $checkout_request_id; ?>';
                    let seconds = 120;
                    let pollInterval;

                    function poll() {
                        fetch(`check_payment_status.php?order_id=${orderId}&checkout_id=${checkoutId}`)
                            .then(r => r.json())
                            .then(data => {
                                if (data.status === 'confirmed') {
                                    clearInterval(pollInterval);
                                    finish('success', data);
                                } else if (data.status === 'failed') {
                                    clearInterval(pollInterval);
                                    finish('failed', data);
                                }
                            })
                            .catch(err => console.error("Polling error:", err));
                    }

                    function finish(type, data) {
                        // Clear any remaining intervals
                        clearInterval(pollInterval);
                        
                        // Hide the pending UI
                        document.getElementById('pending').style.opacity = '0';
                        setTimeout(() => {
                            document.getElementById('pending').style.display = 'none';
                            const res = document.getElementById('result');
                            res.style.display = 'block';
                            res.style.animation = 'slideUp 0.5s ease-out';
                            
                            const icon = document.getElementById('res-icon');
                            const title = document.getElementById('res-title');
                            const msg = document.getElementById('res-msg');
                            
                            if (type === 'success') {
                                icon.innerHTML = '<i class="fa-solid fa-circle-check"></i>'; 
                                icon.className = 'status-icon success-icon';
                                title.innerText = 'Payment Successful!';
                                msg.innerText = 'Your transaction was completed successfully. We are now preparing your order for shipment.';
                                document.getElementById('res-buttons').innerHTML = `
                                    <div style="display:flex; flex-direction:column; gap:10px;">
                                        <a href="dashboard.php" class="btn-action" style="background:var(--mpesa-green);">VIEW YOUR ORDERS</a>
                                        <a href="index.php" style="color:var(--text-muted); font-size:0.9rem;">Back to Home</a>
                                    </div>
                                `;
                            } else {
                                icon.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>'; 
                                icon.className = 'status-icon error-icon';
                                title.innerText = 'Transaction Failed';
                                msg.innerText = data.reason || 'The transaction was cancelled or declined. Please ensure you have sufficient funds and try again.';
                                document.getElementById('res-buttons').innerHTML = `
                                    <div style="display:flex; flex-direction:column; gap:10px;">
                                        <a href="payment.php?amount=<?php echo $_SESSION['last_amount'] ?? 0; ?>&order_id=${orderId}" class="btn-action" style="background:var(--mpesa-red);">RETRY PAYMENT</a>
                                        <a href="cart.php" style="color:var(--text-muted); font-size:0.9rem;">Return to Cart</a>
                                    </div>
                                `;
                            }
                        }, 400);
                    }

                    function test(action) {
                        const btn = event.target;
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
                        btn.disabled = true;
                        
                        fetch(`test_payment_simulator.php?action=${action}&order_id=${orderId}&ajax=1`)
                            .then(r => r.json())
                            .then(data => {
                                if (data.status === 'success') {
                                    poll(); // Immediate check
                                }
                            });
                    }

                    // Start polling
                    pollInterval = setInterval(() => {
                        seconds--;
                        const timerEl = document.getElementById('timer');
                        if(timerEl) timerEl.innerText = seconds;
                        
                        if (seconds <= 0) {
                            clearInterval(pollInterval);
                            // Optionally handle timeout
                        }
                        poll();
                    }, 3000);

                    // Initial check
                    poll();
                </script>

            <?php elseif ($is_error): ?>
                <div class="status-icon error-icon">❌</div>
                <h2>Payment Failed</h2>
                <p class="status-message"><?php echo htmlspecialchars($response_data['errorMessage'] ?? 'Unable to process request.'); ?></p>
                <a href="payment.php" class="btn-action">Retry</a>

            <?php else: ?>
                <div class="status-icon error-icon">⚠️</div>
                <h2>Invalid Request</h2>
                <p class="status-message">Missing payment information.</p>
                <a href="index.php" class="btn-action">Go Home</a>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
