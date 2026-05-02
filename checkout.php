<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
if (empty($cartItems)) {
    header("Location: index.php");
    exit();
}

$total = 0;
$productIDs = implode(',', array_keys($cartItems));
$result = $conn->query("SELECT * FROM products WHERE ProductID IN ($productIDs)");
while($row = $result->fetch_assoc()) {
    $total += $row['Price'] * $cartItems[$row['ProductID']];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Create order in database
    $user_id = $_SESSION['user_id'];
    $conn->query("INSERT INTO orders (UserID, TotalAmount, Status) VALUES ($user_id, $total, 'pending')");
    $order_id = $conn->insert_id;
    
    // 2. Redirect to payment
    header("Location: payment.php?amount=$total&order_id=$order_id");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <!-- Progress Stepper -->
        <div class="checkout-stepper">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-label">Bag</div>
            </div>
            <div class="step active">
                <div class="step-number">2</div>
                <div class="step-label">Checkout</div>
            </div>
            <div class="step">
                <div class="step-number">3</div>
                <div class="step-label">Payment</div>
            </div>
        </div>

        <div class="checkout-container">
            <!-- Left Side: Delivery Details -->
            <div class="checkout-card">
                <h2 class="brand-font" style="font-size: 2rem; margin-bottom: 30px;">Delivery Information</h2>
                
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                        <div class="form-group">
                            <label><i class="fa-solid fa-user"></i> First Name</label>
                            <input type="text" value="<?php echo $_SESSION['firstname'] ?? ''; ?>" readonly style="background: var(--bg-body);">
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" value="<?php echo $_SESSION['lastname'] ?? ''; ?>" readonly style="background: var(--bg-body);">
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label><i class="fa-solid fa-truck-fast"></i> Shipping Address</label>
                        <input type="text" name="address" placeholder="Street, City, Town (e.g., Siaya Town, Near Post Office)" required>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label><i class="fa-solid fa-phone"></i> M-Pesa Phone Number</label>
                        <input type="text" name="phone" placeholder="e.g. 0712345678" required>
                        <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 5px;">This number will be used for your STK Push payment.</p>
                    </div>

                    <div style="background: var(--bg-body); padding: 20px; border-radius: 12px; margin-top: 30px; border: 1px dashed var(--accent);">
                        <p style="margin: 0; font-size: 0.9rem; color: var(--text-main);">
                            <i class="fa-solid fa-circle-info" style="color: var(--accent);"></i> 
                            By confirming, you will proceed to the secure payment gateway to complete your purchase via M-Pesa.
                        </p>
                    </div>

                    <button type="submit" class="btn-add-cart" style="margin-top: 40px; padding: 18px; font-size: 1.1rem; letter-spacing: 1px;">
                        PROCEED TO PAYMENT <i class="fa-solid fa-arrow-right" style="margin-left: 10px;"></i>
                    </button>
                </form>
            </div>

            <!-- Right Side: Order Summary -->
            <aside>
                <div class="summary-card">
                    <h3 class="brand-font" style="font-size: 1.5rem; margin-bottom: 25px; color: var(--accent);">Order Summary</h3>
                    
                    <div class="summary-items" style="max-height: 400px; overflow-y: auto; padding-right: 10px;">
                        <?php 
                        $result->data_seek(0); // Reset result pointer
                        while($row = $result->fetch_assoc()): 
                            $qty = $cartItems[$row['ProductID']];
                        ?>
                        <div class="order-item-mini">
                            <img src="<?php echo $row['Image']; ?>" alt="<?php echo $row['Name']; ?>">
                            <div class="mini-details">
                                <h4><?php echo $row['Name']; ?></h4>
                                <p><?php echo $qty; ?> x KSh <?php echo number_format($row['Price'], 2); ?></p>
                            </div>
                            <div style="margin-left: auto; font-weight: 600;">
                                KSh <?php echo number_format($row['Price'] * $qty, 2); ?>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>

                    <div style="margin-top: 30px;">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>KSh <?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span style="color: #22c55e;">FREE</span>
                        </div>
                        <div class="summary-row" style="margin-top: 15px; opacity: 0.6; font-size: 0.8rem;">
                            <span>Taxes (Included)</span>
                            <span>KSh 0.00</span>
                        </div>
                        
                        <div class="total-row">
                            <span>Total</span>
                            <span>KSh <?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <div class="secure-badge">
                        <i class="fa-solid fa-shield-halved"></i>
                        Secure 256-bit SSL Encrypted Checkout
                    </div>
                </div>
                
                <div style="margin-top: 20px; text-align: center;">
                    <a href="cart.php" style="font-size: 0.85rem; color: var(--text-muted); text-decoration: underline;">← Edit Shopping Bag</a>
                </div>
            </aside>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
