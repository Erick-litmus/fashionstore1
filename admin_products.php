<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$edit_product = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $edit_res = $conn->query("SELECT * FROM products WHERE ProductID = $edit_id");
    $edit_product = $edit_res->fetch_assoc();
}

// Handle deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM products WHERE ProductID = $id");
    header("Location: admin_products.php?success=deleted");
    exit();
}

// Handle adding or updating product
if ($_SERVER['REQUEST_METHOD'] == 'POST' && (isset($_POST['add_product']) || isset($_POST['update_product']))) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);

    if (isset($_POST['update_product'])) {
        $id = intval($_POST['product_id']);
        $stmt = $conn->prepare("UPDATE products SET Name=?, Category=?, Description=?, Price=?, Stock=?, Image=? WHERE ProductID=?");
        if ($stmt === false) {
            die("Error preparing statement: " . $conn->error . " (Make sure you ran fix_db.php)");
        }
        $stmt->bind_param("sssdisi", $name, $category, $description, $price, $stock, $image, $id);
        $stmt->execute();
        header("Location: admin_products.php?success=updated");
    } else {
        $stmt = $conn->prepare("INSERT INTO products (Name, Category, Description, Price, Stock, Image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt === false) {
            die("Error preparing statement: " . $conn->error . " (Make sure you ran fix_db.php)");
        }
        $stmt->bind_param("sssdis", $name, $category, $description, $price, $stock, $image);
        $stmt->execute();
        header("Location: admin_products.php?success=added");
    }
    exit();
}

$products = $conn->query("SELECT * FROM products ORDER BY ProductID DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Inventory | Admin Panel</title>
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
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
        }

        body { font-family: 'Inter', sans-serif; background: var(--primary-bg); color: var(--text-main); margin: 0; display: flex; }
        
        .sidebar { width: var(--sidebar-width); height: 100vh; background: var(--sidebar-bg); color: white; position: fixed; display: flex; flex-direction: column; }
        .sidebar-header { padding: 30px; font-size: 1.5rem; font-weight: 700; color: var(--accent); }
        .sidebar-nav { padding: 20px; flex-grow: 1; }
        .sidebar-nav a { display: flex; align-items: center; padding: 12px 15px; color: rgba(255,255,255,0.7); text-decoration: none; border-radius: 8px; margin-bottom: 5px; }
        .sidebar-nav a i { margin-right: 12px; width: 20px; text-align: center; }
        .sidebar-nav a:hover, .sidebar-nav a.active { background: rgba(255,255,255,0.1); color: var(--white); }

        .main-content { margin-left: var(--sidebar-width); width: calc(100% - var(--sidebar-width)); min-height: 100vh; }
        .content-body { padding: 40px; }

        .card { background: var(--white); border-radius: 16px; box-shadow: var(--shadow); padding: 30px; margin-bottom: 30px; }
        .card h2 { margin-top: 0; font-size: 1.25rem; font-weight: 700; margin-bottom: 25px; }

        .grid-form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full { grid-column: span 2; }
        .form-group label { font-size: 0.875rem; font-weight: 600; color: var(--text-muted); }
        .form-group input, .form-group select, .form-group textarea { padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: inherit; font-size: 0.95rem; }
        .form-group input:focus, .form-group textarea:focus { outline: 2px solid var(--accent); border-color: transparent; }

        .btn-add { background: var(--sidebar-bg); color: white; padding: 12px 30px; border-radius: 10px; border: none; cursor: pointer; font-weight: 600; margin-top: 10px; transition: 0.2s; }
        .btn-update { background: #475569; color: white; }
        .btn-add:hover { opacity: 0.9; transform: translateY(-1px); }

        .inventory-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .inventory-table th { text-align: left; padding: 15px; color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; border-bottom: 1px solid #eee; }
        .inventory-table td { padding: 15px; border-bottom: 1px solid #f8fafc; vertical-align: middle; }
        .inventory-table tr:hover { background: #fcfcfd; }

        .product-img { width: 48px; height: 48px; border-radius: 10px; object-fit: cover; }
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; }
        .badge-category { background: #f1f5f9; color: #475569; }
        
        .action-btns { display: flex; gap: 8px; }
        .btn-action { padding: 8px; border-radius: 8px; border: none; cursor: pointer; transition: 0.2s; font-size: 1rem; text-decoration: none; display: flex; align-items: center; justify-content: center; }
        .btn-edit { color: #0ea5e9; background: #f0f9ff; }
        .btn-edit:hover { background: #e0f2fe; }
        .btn-delete { color: #ef4444; background: #fef2f2; }
        .btn-delete:hover { background: #fee2e2; }

        .success-msg { background: #f0fdf4; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-header"><i class="fa-solid fa-gem"></i> ERICK</div>
        <nav class="sidebar-nav">
            <a href="admin_dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
            <a href="admin_products.php" class="active"><i class="fa-solid fa-box"></i> Inventory</a>
            <a href="admin_orders.php"><i class="fa-solid fa-cart-shopping"></i> Orders</a>
            <a href="view_comments.php"><i class="fa-solid fa-comment"></i> Feedbacks</a>
            <a href="index.php" style="margin-top: 40px;"><i class="fa-solid fa-globe"></i> View Website</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="content-body">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 35px;">
                <h1>Inventory Management</h1>
                <span style="color: var(--text-muted);">Total Items: <?php echo $products->num_rows; ?></span>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="success-msg">
                    <i class="fa-solid fa-circle-check"></i>
                    Product <?php echo $_GET['success']; ?> successfully!
                </div>
            <?php endif; ?>

            <div class="card" id="productForm">
                <h2><?php echo $edit_product ? 'Edit Product: ' . $edit_product['Name'] : 'Add New Product to Store'; ?></h2>
                <form method="POST">
                    <?php if($edit_product): ?>
                        <input type="hidden" name="product_id" value="<?php echo $edit_product['ProductID']; ?>">
                    <?php endif; ?>
                    
                    <div class="grid-form">
                        <div class="form-group">
                            <label>Product Name</label>
                            <input type="text" name="name" value="<?php echo htmlspecialchars($edit_product['Name'] ?? ''); ?>" placeholder="Enter product title..." required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <?php 
                                $cats = ['Featured', 'Electronics', 'Shoes', 'Phones', 'Home', 'Beauty', 'Appliances', 'Bags', 'Computers', 'Clothes', 'Watches', 'Kids', 'Automotive'];
                                foreach($cats as $cat) {
                                    $sel = ($edit_product && $edit_product['Category'] == $cat) ? 'selected' : '';
                                    echo "<option value='$cat' $sel>$cat</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Unit Price (KSh)</label>
                            <input type="number" step="0.01" name="price" value="<?php echo $edit_product['Price'] ?? ''; ?>" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Stock Quantity</label>
                            <input type="number" name="stock" value="<?php echo $edit_product['Stock'] ?? ''; ?>" placeholder="Qty" required>
                        </div>
                        <div class="form-group full">
                            <label>Professional Description</label>
                            <textarea name="description" rows="3" placeholder="Describe the item's luxury features..." required><?php echo htmlspecialchars($edit_product['Description'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group full">
                            <label>Image Resource URL</label>
                            <input type="text" name="image" value="<?php echo htmlspecialchars($edit_product['Image'] ?? ''); ?>" placeholder="images/example.jpg" required>
                        </div>
                    </div>
                    
                    <div style="display:flex; gap:10px;">
                        <button type="submit" name="<?php echo $edit_product ? 'update_product' : 'add_product'; ?>" class="btn-add <?php echo $edit_product ? 'btn-update' : ''; ?>">
                            <?php echo $edit_product ? 'Save Changes' : 'Publish Product'; ?>
                        </button>
                        <?php if($edit_product): ?>
                            <a href="admin_products.php" class="btn-add" style="background:#e2e8f0; color:#475569; text-decoration:none;">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2>Live Inventory List</h2>
                <table class="inventory-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Pricing</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $products->fetch_assoc()): ?>
                        <tr <?php echo ($edit_product && $edit_product['ProductID'] == $row['ProductID']) ? 'style="background: #f0f9ff;"' : ''; ?>>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <img src="<?php echo htmlspecialchars($row['Image']); ?>" class="product-img">
                                    <span style="font-weight: 500;"><?php echo htmlspecialchars($row['Name']); ?></span>
                                </div>
                            </td>
                            <td><span class="badge badge-category"><?php echo htmlspecialchars($row['Category']); ?></span></td>
                            <td style="font-weight: 700;">KSh <?php echo number_format($row['Price'], 2); ?></td>
                            <td>
                                <span style="color: <?php echo $row['Stock'] < 5 ? '#ef4444' : 'inherit'; ?>;">
                                    <?php echo $row['Stock']; ?> in stock
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="admin_products.php?edit=<?php echo $row['ProductID']; ?>#productForm" class="btn-action btn-edit" title="Edit Product">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <a href="admin_products.php?delete=<?php echo $row['ProductID']; ?>" class="btn-action btn-delete" title="Delete Product" onclick="return confirm('Archive this product?')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
