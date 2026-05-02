<?php
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$orders = $conn->query("SELECT o.*, u.FirstName, u.LastName 
                       FROM orders o 
                       LEFT JOIN users u ON o.UserID = u.ID 
                       ORDER BY o.created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Panel</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        :root {
            --primary: #1a1a2e;
            --accent: #c8a2c8;
            --white: #ffffff;
            --gray: #f4f4f2;
        }

        body { display: flex; margin: 0; font-family: 'Inter', sans-serif; background: var(--gray); min-height: 100vh; }
        .sidebar { width: 250px; background: var(--primary); color: white; padding: 20px; position: fixed; height: 100vh; }
        .sidebar a { display: block; color: white; padding: 12px 0; text-decoration: none; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .main-content { margin-left: 250px; padding: 40px; width: calc(100% - 250px); }

        .order-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .order-table th, .order-table td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        .order-table th { background: #fdfdfd; color: #666; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }

        .status { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-paid { background: #d4edda; color: #155724; }
        .status-confirmed { background: #d4edda; color: #155724; }
        .status-failed { background: #f8d7da; color: #721c24; }
        
        .receipt-badge { font-family: monospace; background: #eee; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2 style="font-family: 'Playfair Display', serif;">Erick Admin</h2>
        <nav>
            <a href="admin_dashboard.php">Dashboard</a>
            <a href="admin_products.php">Manage Products</a>
            <a href="admin_orders.php" style="color: var(--accent);">View Orders</a>
            <a href="index.php">View Site</a>
        </nav>
    </div>

    <div class="main-content">
        <h1>Customer Orders</h1>

        <table class="order-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>M-Pesa Receipt</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($orders->num_rows > 0): ?>
                    <?php while($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?php echo $row['OrderID']; ?></strong></td>
                        <td><?php echo htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']); ?></td>
                        <td>KSh <?php echo number_format($row['TotalAmount'], 2); ?></td>
                        <td>
                            <span class="status status-<?php echo $row['Status']; ?>"><?php echo $row['Status']; ?></span>
                            <?php if ($row['PaymentStatus']): ?>
                                <br><small class="status status-<?php echo $row['PaymentStatus']; ?>" style="display:inline-block; margin-top:5px;"><?php echo $row['PaymentStatus']; ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($row['MpesaReceiptNumber']): ?>
                                <span class="receipt-badge"><?php echo $row['MpesaReceiptNumber']; ?></span>
                            <?php else: ?>
                                <span style="color:#ccc; font-style:italic;">No receipt</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding: 50px;">No orders found yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
