<?php
session_start();
include 'config.php';

// Unified Add to Cart Logic
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    $productID = $_POST['product_id'];
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$productID])) {
        $_SESSION['cart'][$productID]++;
    } else {
        $_SESSION['cart'][$productID] = 1;
    }
    
    // Smooth redirect to prevent re-submission
    header("Location: cosmetics.php?added=1");
    exit();
}

$category = 'Cosmetics';
$products = $conn->query("SELECT * FROM products WHERE Category = '$category'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category; ?> | Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section style="text-align: center; margin-bottom: 40px;">
            <h1 class="brand-font" style="font-size: 3rem;"><?php echo $category; ?></h1>
            <p style="color: #666;">Discover our latest collection of premium <?php echo strtolower($category); ?>.</p>
        </section>

        <?php if(isset($_GET['added'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 30px; text-align:center;">
                Item added to your cart successfully! <a href="cart.php" style="text-decoration:underline;">View Cart</a>
            </div>
        <?php endif; ?>

        <div class="products-grid">
            <?php while($row = $products->fetch_assoc()): ?>
            <div class="product-item">
                <a href="product_details.php?id=<?php echo $row['ProductID']; ?>" class="product-image-container">
                    <img src="<?php echo $row['Image']; ?>" alt="<?php echo $row['Name']; ?>">
                    <span style="position: absolute; top: 12px; left: 12px; background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(5px); color: var(--primary); padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <?php echo $category; ?>
                    </span>
                </a>
                <div class="product-info">
                    <a href="product_details.php?id=<?php echo $row['ProductID']; ?>">
                        <h3><?php echo $row['Name']; ?></h3>
                    </a>
                    <span class="price">KSh <?php echo number_format($row['Price'], 2); ?></span>
                    
                    <form method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $row['ProductID']; ?>">
                        <button type="submit" class="btn-add-cart">Add to Cart</button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
