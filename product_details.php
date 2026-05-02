<?php
session_start();
include 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM products WHERE ProductID = $product_id";
$result = $conn->query($query);

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['Name']); ?> | Erick Fashion</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        .product-page {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .product-image-box {
            background: var(--bg-card);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            height: 500px;
            border: 1px solid var(--border);
        }

        .product-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s;
        }

        .product-image-box:hover img {
            transform: scale(1.05);
        }

        .product-info-box {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .category-tag {
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 2px;
            color: var(--accent);
            font-weight: 600;
            margin-bottom: 15px;
        }

        .product-title {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            color: var(--text-main);
            margin-bottom: 10px;
            line-height: 1.2;
        }

        .product-price {
            font-size: 1.8rem;
            color: var(--accent);
            font-weight: 600;
            margin-bottom: 30px;
        }

        .product-description {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .stock-status {
            font-size: 0.9rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #48bb78;
        }

        .add-to-cart-section {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .quantity-input {
            width: 70px;
            padding: 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            text-align: center;
            background: var(--input-bg);
            color: var(--text-main);
            font-weight: 600;
        }

        .btn-add-large {
            flex: 1;
            background: var(--accent);
            color: var(--header-bg);
            padding: 18px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
        }

        .btn-add-large:hover {
            background: var(--header-bg);
            color: var(--accent);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .features {
            margin-top: 50px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            border-top: 1px solid var(--border);
            padding-top: 30px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        @media (max-width: 900px) {
            .product-page { grid-template-columns: 1fr; gap: 40px; }
            .product-image-box { height: 400px; }
            .product-title { font-size: 2.2rem; }
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="product-page">
            <div class="product-image-box">
                <img src="<?php echo htmlspecialchars($product['Image']); ?>" alt="<?php echo htmlspecialchars($product['Name']); ?>">
            </div>

            <div class="product-info-box">
                <span class="category-tag"><?php echo htmlspecialchars($product['Category']); ?></span>
                <h1 class="product-title"><?php echo htmlspecialchars($product['Name']); ?></h1>
                <div class="product-price">KSh <?php echo number_format($product['Price'], 2); ?></div>
                
                <div class="stock-status">
                    <span class="status-dot"></span>
                    <span><?php echo $product['Stock']; ?> units available in stock</span>
                </div>

                <p class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['Description'] ?? 'No description available for this premium item. Experience the ultimate in style and quality with Erick Fashion.')); ?>
                </p>

                <form action="cart.php" method="POST" class="add-to-cart-section">
                    <input type="hidden" name="product_id" value="<?php echo $product['ProductID']; ?>">
                    <input type="hidden" name="action" value="add">
                    <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['Stock']; ?>" class="quantity-input">
                    <button type="submit" class="btn-add-large">Add to Shopping Bag</button>
                </form>

                <div class="features">
                    <div class="feature-item">✨ Premium Quality Material</div>
                    <div class="feature-item">🚚 Free Express Delivery</div>
                    <div class="feature-item">🔄 30-Day Easy Returns</div>
                    <div class="feature-item">🛡️ Secure Payment via M-Pesa</div>
                </div>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
