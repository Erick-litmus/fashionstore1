<?php 
session_start();
include 'config.php'; 

// Fetch trending products for the horizontal scroller
$trending_query = "SELECT * FROM products LIMIT 8";
$trending_result = $conn->query($trending_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erick Fashion Store | Premium Ladies Fashion</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <section class="hero-slider">
        <div class="slide active" style="background-image: url('images/slide1.png');">
            <div class="slider-content">
                <h2 class="brand-font">ELEVATED ELEGANCE</h2>
                <p>Discover our curated collection of premium boutique fashion and accessories.</p>
                <a href="collection.php" class="btn-add-cart" style="display:inline-block; width:auto; padding: 15px 45px;">EXPLORE FASHION</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/slide2.png');">
            <div class="slider-content">
                <h2 class="brand-font">NEXT-GEN TECH</h2>
                <p>Experience the future with our range of high-performance electronics and gadgets.</p>
                <a href="category.php?type=Electronics" class="btn-add-cart" style="display:inline-block; width:auto; padding: 15px 45px;">VIEW ELECTRONICS</a>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/slide3.png');">
            <div class="slider-content">
                <h2 class="brand-font">MODERN LIVING</h2>
                <p>Transform your space with sophisticated home decor and premium appliances.</p>
                <a href="category.php?type=Home" class="btn-add-cart" style="display:inline-block; width:auto; padding: 15px 45px;">SHOP HOME</a>
            </div>
        </div>

        <div class="slider-nav">
            <div class="dot active" onclick="currentSlide(0)"></div>
            <div class="dot" onclick="currentSlide(1)"></div>
            <div class="dot" onclick="currentSlide(2)"></div>
        </div>
    </section>

    <script>
        let currentSlideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');

        function showSlide(n) {
            slides.forEach(s => s.classList.remove('active'));
            dots.forEach(d => d.classList.remove('active'));
            
            currentSlideIndex = (n + slides.length) % slides.length;
            
            slides[currentSlideIndex].classList.add('active');
            dots[currentSlideIndex].classList.add('active');
        }

        function currentSlide(n) {
            showSlide(n);
        }

        function nextSlide() {
            showSlide(currentSlideIndex + 1);
        }

        // Auto play
        setInterval(nextSlide, 6000);
    </script>

    <main>
        <!-- Trending Deals Horizontal Scroller (Jumia Style) -->
        <section class="horizontal-scroller-section" style="background: var(--secondary); padding: 25px 0; margin-bottom: 40px; border-radius: 20px;">
            <div style="padding: 0 20px 15px; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <h2 class="brand-font" style="font-size: 1.5rem; color: var(--accent); margin: 0;">TRENDING DEALS</h2>
                    <div id="countdown" style="background: var(--mpesa-red); color: white; padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; font-weight: 700;">
                        ENDS IN: 04h : 22m : 15s
                    </div>
                </div>
                <a href="collection.php" style="color: var(--accent); font-size: 0.9rem; font-weight: 600;">SEE ALL ></a>
            </div>

            <div class="scroller-container">
                <?php while($item = $trending_result->fetch_assoc()): ?>
                <div class="scroller-item">
                    <a href="product_details.php?id=<?php echo $item['ProductID']; ?>" style="display: block; text-decoration: none; color: inherit;">
                        <div class="scroller-img-wrapper">
                            <img src="<?php echo $item['Image']; ?>" alt="<?php echo $item['Name']; ?>">
                            <?php if(rand(0, 1)): ?>
                                <span class="discount-tag">-<?php echo rand(10, 30); ?>%</span>
                            <?php endif; ?>
                        </div>
                        <div style="padding: 12px;">
                            <h4 style="margin: 0; font-size: 0.85rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo $item['Name']; ?></h4>
                            <p style="margin: 5px 0; font-weight: 700; color: var(--text-main);">KSh <?php echo number_format($item['Price'], 0); ?></p>
                            <div class="stock-bar">
                                <div class="stock-fill" style="width: <?php echo rand(30, 90); ?>%;"></div>
                            </div>
                            <small style="font-size: 0.7rem; opacity: 0.6;"><?php echo rand(2, 10); ?> items left</small>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="welcome-section" style="text-align: center; padding: 60px 0;">
            <h1 class="brand-font" style="font-size: 2.5rem; margin-bottom: 20px;">Welcome to Erick</h1>
            <p style="max-width: 800px; margin: 0 auto; font-size: 1.1rem; color: var(--text-muted);">
                Experience the finest selection of boutique fashion. From statement dresses to everyday luxury, we bring the best of style right to your doorstep.
            </p>
            
            <?php if(!isset($_SESSION['user_id'])): ?>
            <div style="margin-top: 40px;">
                <p>Ready to start your journey?</p>
                <a href="login.php" class="btn-add-cart" style="display: inline-block; width: auto; margin-top: 10px;">Login to Your Account</a>
            </div>
            <?php endif; ?>
        </section>

        <!-- Featured Categories -->
        <section class="products-grid">
            <!-- Category Card 1 -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Clothes" class="full-link-overlay">
                        <img src="images/dress1.jpg" alt="Clothes">
                    </a>
                    <div class="category-badge">New Arrivals</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Clothes" style="display: block;">
                        <h3>Premium Clothes</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">Curated collection of high-end boutique apparel.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Category Card 2 -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Bags" class="full-link-overlay">
                        <img src="images/banner.jpg" alt="Bags">
                    </a>
                    <div class="category-badge">Luxury</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Bags" style="display: block;">
                        <h3>Elegant Bags</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">Sophisticated handbags for every occasion.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Category Card 3 -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Shoes" class="full-link-overlay">
                        <img src="images/dress1.jpg" alt="Shoes" style="filter: hue-rotate(45deg);">
                    </a>
                    <div class="category-badge">Boutique</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Shoes" style="display: block;">
                        <h3>Designer Shoes</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">Walk with confidence in our designer footwear.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Category Card 4: Electronics -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Electronics" class="full-link-overlay">
                        <img src="images/electronics.png" alt="Electronics">
                    </a>
                    <div class="category-badge">Next-Gen</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Electronics" style="display: block;">
                        <h3>Premium Tech</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">High-performance electronics and smart gadgets.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Category Card 5: Cosmetics -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Beauty" class="full-link-overlay">
                        <img src="images/beauty.png" alt="Beauty">
                    </a>
                    <div class="category-badge">Glamour</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Beauty" style="display: block;">
                        <h3>Beauty & Care</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">Luxury skincare and premium beauty essentials.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Category Card 6: Watches -->
            <div class="product-item">
                <div class="product-image-container">
                    <a href="category.php?type=Watches" class="full-link-overlay">
                        <img src="images/watches.png" alt="Watches">
                    </a>
                    <div class="category-badge">Timeless</div>
                </div>
                <div class="product-info">
                    <a href="category.php?type=Watches" style="display: block;">
                        <h3>Luxury Watches</h3>
                        <p style="font-size: 0.85rem; color: var(--text-muted); margin: 5px 0 10px;">Exquisite timepieces for the modern individual.</p>
                        <div class="product-meta">
                            <span style="color: var(--accent); font-weight: 600; font-size: 0.9rem;">Explore Collection →</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- View Full Collection CTA -->
        <section class="full-collection-cta" style="text-align: center; padding: 80px 20px; background: linear-gradient(to bottom, transparent, rgba(197, 160, 89, 0.03)); margin-top: 40px; border-radius: 40px;">
            <div style="max-width: 600px; margin: 0 auto;">
                <h2 class="brand-font" style="font-size: 2.2rem; margin-bottom: 20px;">Still Searching?</h2>
                <p style="color: var(--text-muted); margin-bottom: 40px; font-size: 1.1rem;">Explore our entire curated catalog of premium fashion, tech, and lifestyle essentials.</p>
                <a href="collection.php" class="btn-add-cart" style="display: inline-block; width: auto; padding: 20px 60px; font-size: 1.1rem; letter-spacing: 2px;">
                    VIEW FULL COLLECTION <i class="fa-solid fa-arrow-right-long" style="margin-left: 15px;"></i>
                </a>
            </div>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>
</html>


