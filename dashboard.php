<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Dashboard | Erick Fashion Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section style="text-align: center; margin: 60px 0;">
            <h1 class="brand-font" style="font-size: 3rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!</h1>
            <p style="color: #666;">We're happy to have you back at Erick Fashion Store.</p>
        </section>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
            <div class="form-container" style="margin: 0; max-width: 100%; border-top: 4px solid var(--accent);">
                <h2 class="brand-font">Profile Details</h2>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION['firstname']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($_SESSION['email']); ?></p>
                <div style="margin-top: 20px;">
                    <a href="logout.php" class="btn-add-cart" style="background: #ef4444;">LOGOUT</a>
                </div>
            </div>

            <div class="form-container" style="margin: 0; max-width: 100%; border-top: 4px solid var(--primary);">
                <h2 class="brand-font">Shopping</h2>
                <p>View your previous orders or continue shopping for the latest trends.</p>
                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <a href="index.php" class="btn-add-cart">SHOP NOW</a>
                    <a href="cart.php" class="btn-add-cart" style="background: var(--accent); color: var(--primary);">VIEW CART</a>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
