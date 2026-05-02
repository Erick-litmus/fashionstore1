<!-- Theme Initialization -->
<script>
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<header>
    <div class="container">
        <!-- Logo & Mobile Toggle -->
        <div class="logo-area" style="display:flex; align-items:center; gap:15px;">
            <button class="mobile-toggle" id="mobile-nav-toggle" style="display:none; background:none; border:none; color:inherit; font-size:1.5rem; cursor:pointer;">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="logo">
                <a href="index.php"><h1 style="margin:0;">ERICK</h1></a>
            </div>
        </div>
        
        <!-- Search Bar -->
        <div class="search-bar">
            <form action="collection.php" method="GET">
                <input type="text" name="search" placeholder="I'm looking for..." required>
                <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>
        
        <!-- Header Actions -->
        <div class="header-actions">
            <!-- Theme Toggle -->
            <button id="theme-toggle" style="background:none; border:none; color:inherit; cursor:pointer; font-size:1.1rem; padding: 5px; opacity: 0.8;">
                <i class="fa-solid fa-moon"></i>
            </button>

            <!-- Cart -->
            <?php 
                $cartCount = 0;
                if(isset($_SESSION['cart'])) {
                    foreach($_SESSION['cart'] as $qty) { $cartCount += $qty; }
                }
            ?>
            <a href="cart.php" class="action-item">
                <div style="position:relative;">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if($cartCount > 0): ?>
                        <span class="badge"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </div>
                <span class="action-text">Cart</span>
            </a>

            <!-- User Account -->
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="dropdown action-item">
                    <div class="dropbtn" style="display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-circle-user"></i>
                        <span class="action-text"><?php echo $_SESSION['firstname'] ?? 'Account'; ?></span>
                        <i class="fa-solid fa-chevron-down" style="font-size:0.7rem;"></i>
                    </div>
                    <div class="dropdown-content">
                        <a href="dashboard.php">Dashboard</a>
                        <?php if($_SESSION['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php">Admin Panel</a>
                        <?php endif; ?>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="action-item">
                    <i class="fa-solid fa-circle-user"></i>
                    <span class="action-text">Login</span>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <div class="nav-container">
        <nav class="main-nav">
            <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
            <div class="dropdown">
                <button class="dropbtn" style="font-size: 0.85rem;"><i class="fa-solid fa-bag-shopping"></i> Products <i class="fa-solid fa-chevron-down" style="font-size:0.7rem; margin-left:auto;"></i></button>
                <div class="dropdown-content" style="min-width: 250px;">
                    <a href="collection.php"><b>Full Collection</b></a>
                    <hr style="border: 0; border-top: 1px solid var(--border); margin: 5px 0;">
                    <a href="category.php?type=Featured">Kili Featured</a>
                    <a href="category.php?type=Electronics">TV, Audio & Video</a>
                    <a href="category.php?type=Shoes">Shoes</a>
                    <a href="category.php?type=Phones">Phones & Accessories</a>
                    <a href="category.php?type=Home">Home & Kitchen</a>
                    <a href="category.php?type=Beauty">Health & Beauty</a>
                    <a href="category.php?type=Appliances">Appliances</a>
                    <a href="category.php?type=Bags">Bags</a>
                    <a href="category.php?type=Computers">Computers & Accessories</a>
                    <a href="category.php?type=Clothes">Clothes</a>
                    <a href="category.php?type=Watches">Watches & Jewellery</a>
                    <a href="category.php?type=Kids">Kids & Baby Products</a>
                    <a href="category.php?type=Automotive">Automotive</a>
                </div>
            </div>
            <a href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a>
            <a href="about.php"><i class="fa-solid fa-circle-info"></i> About Us</a>
        </nav>
    </div>
</header>

<script>
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle.querySelector('i');
    
    function updateIcon(theme) {
        if (theme === 'dark') {
            themeIcon.classList.replace('fa-moon', 'fa-sun');
        } else {
            themeIcon.classList.replace('fa-sun', 'fa-moon');
        }
    }
    
    updateIcon(document.documentElement.getAttribute('data-theme'));

    themeToggle.addEventListener('click', () => {
        let currentTheme = document.documentElement.getAttribute('data-theme');
        let newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateIcon(newTheme);
    });

    // Mobile Nav Toggle
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const navContainer = document.querySelector('.nav-container');

    if(mobileToggle && navContainer) {
        mobileToggle.addEventListener('click', () => {
            navContainer.classList.toggle('active');
            const icon = mobileToggle.querySelector('i');
            if(navContainer.classList.contains('active')) {
                icon.classList.replace('fa-bars', 'fa-xmark');
            } else {
                icon.classList.replace('fa-xmark', 'fa-bars');
            }
        });
    }
</script>

