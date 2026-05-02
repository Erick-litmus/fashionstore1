<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Erick Fashion Store</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .about-hero {
            background: linear-gradient(rgba(26,26,46,0.8), rgba(26,26,46,0.8)), url('images/banner.jpg');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }

        .about-content {
            max-width: 800px;
            margin: -100px auto 60px;
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.05);
            line-height: 1.8;
            font-size: 1.1rem;
        }

        .about-content h2 {
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: var(--primary);
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="about-hero">
        <h1 class="brand-font" style="font-size: 4rem;">OUR STORY</h1>
    </section>

    <main>
        <div class="about-content">
            <h2 class="brand-font">Erick Fashion Store</h2>
            <p>Welcome to Erick Fashion Store! We are your one-stop shop for ladies' clothes, shoes, bags, and cosmetics in Siaya Town.</p>
            <p>Our mission is to provide high-quality products at affordable prices, ensuring that you always look and feel your best. Whether you're shopping for a special occasion or everyday essentials, we have something for everyone.</p>
            <p>Our dedicated team is passionate about fashion and committed to providing excellent customer service. We strive to make your shopping experience enjoyable and hassle-free. Thank you for choosing Erick Fashion Store!</p>
            
            <div style="margin-top: 40px; text-align: center;">
                <a href="collection.php" class="btn-add-cart" style="display: inline-block; width: auto; padding: 15px 40px;">Browse Our Collection</a>
            </div>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>
