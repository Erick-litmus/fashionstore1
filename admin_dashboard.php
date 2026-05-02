<?php
session_start();
include 'config.php';

// Check if user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch stats
$product_count = $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE Role = 'user'")->fetch_assoc()['count'];
$order_count = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$revenue = $conn->query("SELECT SUM(TotalAmount) as total FROM orders WHERE Status = 'paid'")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Erick Premium</title>
    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 280px;
            --primary-bg: #f8fafc;
            --sidebar-bg: #0f172a;
            --accent: #c8a2c8;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-main);
            margin: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            color: var(--white);
            position: fixed;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }

        .sidebar-header {
            padding: 30px;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--accent);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-nav {
            padding: 20px;
            flex-grow: 1;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.2s;
        }

        .sidebar-nav a i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        /* Main Content Styling */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        .top-bar {
            background: var(--white);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sidebar-bg);
            font-weight: bold;
        }

        .content-body {
            padding: 40px;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 1.875rem;
            margin: 0;
            font-weight: 700;
        }

        /* Dashboard Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--white);
            padding: 25px;
            border-radius: 16px;
            box-shadow: var(--shadow);
            border: 1px solid #f1f5f9;
        }

        .stat-card .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 15px;
        }

        .icon-products { background: #eff6ff; color: #3b82f6; }
        .icon-users { background: #f0fdf4; color: #22c55e; }
        .icon-orders { background: #fcf6ff; color: #a855f7; }
        .icon-revenue { background: #fff7ed; color: #f97316; }

        .stat-card h3 {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin: 0;
            font-weight: 500;
        }

        .stat-card .value {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 5px;
            color: var(--text-main);
        }

        /* Recent Activity Table */
        .activity-card {
            background: var(--white);
            border-radius: 16px;
            box-shadow: var(--shadow);
            padding: 25px;
        }

        .activity-card h2 {
            font-size: 1.25rem;
            margin: 0 0 20px 0;
        }

        .btn-action {
            padding: 10px 20px;
            border-radius: 8px;
            background: var(--sidebar-bg);
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-action:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-gem"></i> ERICK
        </div>
        <nav class="sidebar-nav">
            <a href="admin_dashboard.php" class="active">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
            <a href="admin_products.php">
                <i class="fa-solid fa-box"></i> Inventory
            </a>
            <a href="admin_orders.php">
                <i class="fa-solid fa-cart-shopping"></i> Orders
            </a>
            <a href="view_comments.php">
                <i class="fa-solid fa-comment"></i> Feedbacks
            </a>
            <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05);">
                <a href="index.php">
                    <i class="fa-solid fa-globe"></i> View Website
                </a>
                <a href="logout.php" style="color: #ef4444;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="top-bar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass" style="color: var(--text-muted);"></i>
                <input type="text" placeholder="Search analytics..." style="border: none; outline: none; margin-left: 10px; width: 300px;">
            </div>
            <div class="user-profile">
                <div style="text-align: right;">
                    <span style="display: block; font-weight: 600; font-size: 0.9rem;">Administrator</span>
                    <span style="color: var(--text-muted); font-size: 0.8rem;">Full Control</span>
                </div>
                <div class="user-avatar">AD</div>
            </div>
        </header>

        <section class="content-body">
            <div class="page-header">
                <h1>Overview Store Analytics</h1>
                <p style="color: var(--text-muted); margin-top: 5px;">Welcome back! Here's what's happening with your store today.</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon-box icon-products">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <h3>Total Products</h3>
                    <div class="value"><?php echo $product_count; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-users">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Registered Customers</h3>
                    <div class="value"><?php echo $user_count; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-orders">
                        <i class="fa-solid fa-truck-fast"></i>
                    </div>
                    <h3>Pending Orders</h3>
                    <div class="value"><?php echo $order_count; ?></div>
                </div>
                <div class="stat-card">
                    <div class="icon-box icon-revenue">
                        <i class="fa-solid fa-money-bill-trend-up"></i>
                    </div>
                    <h3>Sales Revenue</h3>
                    <div class="value">KSh <?php echo number_format($revenue, 2); ?></div>
                </div>
            </div>

            <div class="activity-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                    <h2>Quick Management</h2>
                    <a href="admin_products.php" class="btn-action">Update Inventory</a>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div style="background: var(--primary-bg); padding: 20px; border-radius: 12px;">
                        <h4 style="margin: 0 0 10px 0;">Product Status</h4>
                        <p style="font-size: 0.9rem; color: var(--text-muted);">You currently have <strong style="color: var(--text-main);"><?php echo $product_count; ?></strong> items live in the store. 4 new items added this week.</p>
                    </div>
                    <div style="background: var(--primary-bg); padding: 20px; border-radius: 12px;">
                        <h4 style="margin: 0 0 10px 0;">Customer Growth</h4>
                        <p style="font-size: 0.9rem; color: var(--text-muted);">User engagement is up by 12% since last month. High traffic from Siaya Town area.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
