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
    header("Location: collection.php?added=1");
    exit();
}

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
$title = $search ? "Search Results for '$search'" : 'Full Collection';

$sql = "SELECT * FROM products";
if ($search) {
    $sql .= " WHERE Name LIKE '%$search%' OR Description LIKE '%$search%' OR Category LIKE '%$search%'";
}
$sql .= " ORDER BY created_at DESC";
$products = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> | Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <section style="text-align: center; margin-bottom: 40px;">
            <h1 class="brand-font" style="font-size: 3rem;"><?php echo $title; ?></h1>
            <p style="color: var(--text-muted);">Explore our complete range of premium fashion and accessories.</p>
        </section>

        <?php if(isset($_GET['added'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 30px; text-align:center;">
                Item added to your cart successfully! <a href="cart.php" style="text-decoration:underline;">View Cart</a>
            </div>
        <?php endif; ?>

        <div class="products-grid">
            <?php if($products->num_rows > 0): ?>
                <?php while($row = $products->fetch_assoc()): ?>
                <div class="product-item">
                    <div class="product-image-container">
                        <a href="product_details.php?id=<?php echo $row['ProductID']; ?>" class="full-link-overlay">
                            <img src="<?php echo $row['Image']; ?>" alt="<?php echo $row['Name']; ?>">
                        </a>
                        <div class="category-badge"><?php echo $row['Category']; ?></div>
                        
                        <div class="quick-add">
                            <form method="POST" style="width: 100%;">
                                <input type="hidden" name="product_id" value="<?php echo $row['ProductID']; ?>">
                                <button type="submit" class="btn-quick-add">
                                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="product-info">
                        <a href="product_details.php?id=<?php echo $row['ProductID']; ?>" style="display: block;">
                            <h3><?php echo $row['Name']; ?></h3>
                            <span class="price">KSh <?php echo number_format($row['Price'], 2); ?></span>
                        </a>
                        
                        <div class="product-meta">
                            <div class="stock-tag">
                                <span class="stock-dot"></span>
                                In Stock
                            </div>
                            <div style="font-size: 0.8rem; color: var(--accent);">
                                <i class="fa-solid fa-star"></i> 4.8
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="text-align: center; grid-column: 1/-1;">No products found in our collection yet.</p>
            <?php endif; ?>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
