<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$total_amount = isset($_GET['amount']) ? $_GET['amount'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Payment - Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --mpesa-green: #4fb34d;
            --mpesa-red: #ea1c24;
        }

        .payment-wrapper {
            max-width: 500px;
            margin: 60px auto;
            perspective: 1000px;
        }

        .payment-card {
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            border: 1px solid #f0f0f0;
            transition: transform 0.6s;
            transform-style: preserve-3d;
        }

        .mpesa-header {
            background: var(--mpesa-green);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .mpesa-header img {
            width: 120px;
            filter: brightness(0) invert(1);
        }

        .payment-body {
            padding: 40px;
            text-align: center;
        }

        .amount-badge {
            display: inline-block;
            background: #f8fafc;
            padding: 15px 30px;
            border-radius: 16px;
            margin: 20px 0;
            border: 1px solid #e2e8f0;
        }

        .amount-badge span {
            display: block;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .amount-badge strong {
            font-size: 1.8rem;
            color: #1e293b;
            font-weight: 800;
        }

        .form-group-mpesa {
            text-align: left;
            margin-bottom: 25px;
        }

        .form-group-mpesa label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #475569;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            color: var(--mpesa-green);
        }

        .input-wrapper input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s;
        }

        .input-wrapper input:focus {
            border-color: var(--mpesa-green);
            outline: none;
            box-shadow: 0 0 0 4px rgba(79, 179, 77, 0.1);
        }

        .btn-mpesa {
            background: var(--mpesa-green);
            color: white;
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 14px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 10px 20px -5px rgba(79, 179, 77, 0.4);
        }

        .btn-mpesa:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(79, 179, 77, 0.5);
            background: #44a342;
        }

        /* Loading Animation */
        .loading-overlay {
            display: none;
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: white;
            z-index: 10;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .phone-mockup {
            width: 140px;
            height: 250px;
            background: #1e293b;
            border-radius: 20px;
            border: 6px solid #334155;
            position: relative;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .phone-screen {
            width: 100%;
            height: 100%;
            background: #fff;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 10px;
            font-size: 0.6rem;
            text-align: center;
        }

        .stk-prompt {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px;
            width: 100%;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .loader-ring {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--mpesa-green);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <?php include 'header.php'; ?>

    <main>
        <div class="payment-wrapper">
            <div class="payment-card" id="main-card">
                <!-- Main Form Body -->
                <div id="payment-form-content">
                    <div class="mpesa-header">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/15/M-PESA_LOGO-01.svg/1200px-M-PESA_LOGO-01.svg.png" alt="M-Pesa">
                        <p style="margin-top: 10px; opacity: 0.9; font-weight: 500;">Secure Express Checkout</p>
                    </div>

                    <div class="payment-body">
                        <div class="amount-badge">
                            <span>Total Payable</span>
                            <strong>KSh <?php echo number_format($total_amount, 2); ?></strong>
                        </div>

                        <p style="color: #64748b; font-size: 0.95rem; margin-bottom: 30px;">
                            Ensure your phone is unlocked. You will receive an M-Pesa prompt to enter your PIN.
                        </p>

                        <form action="mpesa_handler.php" method="POST" id="mpesa-form">
                            <div class="form-group-mpesa">
                                <label>M-Pesa Phone Number</label>
                                <div class="input-wrapper">
                                    <i class="fa-solid fa-phone"></i>
                                    <input type="text" name="phone" id="phone" placeholder="07XXXXXXXX" required>
                                </div>
                            </div>
                            
                            <input type="hidden" name="amount" value="<?php echo $total_amount; ?>">
                            <input type="hidden" name="order_id" value="<?php echo isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : ''; ?>">
                            
                            <button type="submit" class="btn-mpesa">
                                <span>PAY SECURELY NOW</span>
                                <i class="fa-solid fa-lock"></i>
                            </button>
                        </form>

                        <div style="margin-top: 30px; display: flex; align-items: center; justify-content: center; gap: 10px; opacity: 0.5; font-size: 0.8rem;">
                            <img src="https://www.safaricom.co.ke/templates/safaricom/images/Safaricom_Logo.png" style="height: 15px;">
                            <span>Partnered with Safaricom Daraja</span>
                        </div>
                    </div>
                </div>

                <!-- Loading Overlay -->
                <div class="loading-overlay" id="loader">
                    <div class="phone-mockup">
                        <div class="phone-screen">
                            <div style="font-weight: 700; color: var(--mpesa-green); margin-bottom: 5px;">M-PESA</div>
                            <div class="stk-prompt">
                                <div style="font-weight: 700; margin-bottom: 2px;">Pay Erick Store?</div>
                                <div style="color: #64748b;">KSh <?php echo number_format($total_amount, 2); ?></div>
                                <div style="background: #e2e8f0; height: 12px; border-radius: 4px; margin-top: 10px; display: flex; align-items: center; padding: 0 5px; font-weight: 900;">••••</div>
                            </div>
                        </div>
                    </div>
                    <div class="loader-ring"></div>
                    <h3 style="margin: 0; color: #1e293b;">Sending STK Push...</h3>
                    <p style="color: #64748b; font-size: 0.9rem; margin-top: 10px;">Please check your phone for the prompt.</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('mpesa-form').addEventListener('submit', function(e) {
            // Show the loading state
            document.getElementById('payment-form-content').style.opacity = '0.3';
            document.getElementById('loader').style.display = 'flex';
            
            // We let the form submit naturally as per the current PHP logic,
            // but the user sees the professional loading screen before redirect.
        });
    </script>

    <?php include 'footer.php'; ?>
</body>
</html>
