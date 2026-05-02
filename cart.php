<?php
session_start();
include 'config.php';

// --- CART CONTROLLER (Process POST requests) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $productID = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productID])) {
        $_SESSION['cart'][$productID] += $quantity;
    } else {
        $_SESSION['cart'][$productID] = $quantity;
    }

    // Redirect to same page but with GET to prevent form re-submission
    header("Location: cart.php?success=1");
    exit();
}

// --- CART DISPLAY LOGIC ---
$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$products = [];
$total = 0;

if (!empty($cartItems)) {
    // Filter out invalid IDs to prevent SQL errors
    $validIDs = array_filter(array_keys($cartItems), function ($id) {
        return is_numeric($id);
    });
    if (!empty($validIDs)) {
        $productIDs = implode(',', $validIDs);
        $result = $conn->query("SELECT * FROM products WHERE ProductID IN ($productIDs)");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
    }
}

// Handle removal
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main class="container">
        <h1 class="brand-font" style="font-size: 2.5rem; text-align: center; margin: 40px 0;">Shopping Cart</h1>

        <?php if (!empty($products)): ?>
            <div class="cart-table-wrapper" style="overflow-x: auto; background: var(--bg-card); border-radius: 20px; border: 1px solid var(--border); padding: 20px;">
                <table class="premium-table" style="width: 100%; border-collapse: collapse; min-width: 600px;">
                    <thead>
                        <tr style="border-bottom: 2px solid var(--border); text-align: left; color: var(--accent);">
                            <th style="padding: 15px; font-family: 'Playfair Display', serif;">Product</th>
                            <th style="padding: 15px; font-family: 'Playfair Display', serif;">Price</th>
                            <th style="padding: 15px; font-family: 'Playfair Display', serif;">Quantity</th>
                            <th style="padding: 15px; font-family: 'Playfair Display', serif;">Subtotal</th>
                            <th style="padding: 15px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p):
                            $qty = $cartItems[$p['ProductID']];
                            $subtotal = $p['Price'] * $qty;
                            $total += $subtotal;
                            ?>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <img src="<?php echo htmlspecialchars($p['Image']); ?>" alt="<?php echo htmlspecialchars($p['Name']); ?>" style="width: 70px; height: 90px; object-fit: cover; border-radius: 10px;">
                                        <span style="font-weight: 600;"><?php echo htmlspecialchars($p['Name']); ?></span>
                                    </div>
                                </td>
                                <td style="padding: 15px; color: var(--text-muted);">KSh <?php echo number_format($p['Price'], 0); ?></td>
                                <td style="padding: 15px;">
                                    <div class="quantity-control-mini" style="display: flex; align-items: center; gap: 10px; background: var(--input-bg); width: fit-content; padding: 5px 10px; border-radius: 8px;">
                                        <button onclick="updateQty(<?php echo $p['ProductID']; ?>, -1)" style="background:none; border:none; color:var(--text-main); cursor:pointer;">-</button>
                                        <span style="font-weight: 700; min-width: 20px; text-align: center;"><?php echo $qty; ?></span>
                                        <button onclick="updateQty(<?php echo $p['ProductID']; ?>, 1)" style="background:none; border:none; color:var(--text-main); cursor:pointer;">+</button>
                                    </div>
                                </td>
                                <td style="padding: 15px; font-weight: 700;">KSh <?php echo number_format($subtotal, 0); ?></td>
                                <td style="padding: 15px; text-align: right;">
                                    <a href="cart.php?remove=<?php echo $p['ProductID']; ?>" style="color: #ef4444; text-decoration: none; font-size: 0.85rem; font-weight: 600; opacity: 0.8;">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <div style="margin-top: 40px; display: flex; justify-content: flex-end; align-items: flex-end; flex-direction: column; gap: 15px;">
                    <div style="text-align: right;">
                        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 5px;">Estimated Total</p>
                        <h2 style="font-size: 2.2rem; color: var(--accent);">KSh <?php echo number_format($total, 0); ?></h2>
                    </div>
                    <a href="checkout.php" class="btn-add-cart" style="display: inline-block; width: auto; padding: 18px 60px; letter-spacing: 2px;">PROCEED TO CHECKOUT</a>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-cart-state">
                <i class="fa-solid fa-bag-shopping" style="font-size: 4rem; opacity: 0.2; margin-bottom: 20px;"></i>
                <h2>Your bag is empty</h2>
                <p>Looks like you haven't added anything to your collection yet.</p>
                <a href="index.php" class="btn-add-cart" style="display: inline-block; width: auto; margin-top: 30px; padding: 15px 40px;">
                    START SHOPPING
                </a>
            </div>
        <?php endif; ?>
    </main>

    <script>
        function updateQty(productId, change) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'cart.php';
            
            const idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'product_id';
            idInput.value = productId;
            
            const qtyInput = document.createElement('input');
            qtyInput.type = 'hidden';
            qtyInput.name = 'quantity';
            qtyInput.value = change;
            
            form.appendChild(idInput);
            form.appendChild(qtyInput);
            document.body.appendChild(form);
            form.submit();
        }
    </script>

    <?php include 'footer.php'; ?>
</body>

</html>