<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle Product Operations
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['price']);
    $size = $conn->real_escape_string($_POST['size']);
    $colour = $conn->real_escape_string($_POST['colour']);
    $is_new_arrival = $conn->real_escape_string($_POST['is_new_arrival']);
    $is_top_product = $conn->real_escape_string($_POST['is_top_product']);
    $is_hot_deal = $conn->real_escape_string($_POST['is_hot_deal']);
    $discount_percentage = $conn->real_escape_string($_POST['discount_percentage']);
    $categories = isset($_POST['categories']) ? $_POST['categories'] : [];
    
    // Handle file upload
    $image_path = '';
    if ($_FILES['image']['name']) {
        $target_dir = "Uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        // Check if image file is an actual image
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                $image_path = $target_file;
            }
        }
    }

    $sql = "INSERT INTO products (name, description, price, image_path, size, colour, is_new_arrival, is_top_product, is_hot_deal, discount_percentage) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdssssssi", $name, $description, $price, $image_path, $size, $colour, $is_new_arrival, $is_top_product, $is_hot_deal, $discount_percentage);
    if ($stmt->execute()) {
        $product_id = $conn->insert_id;

        foreach ($categories as $category_id) {
            $category_id = (int)$category_id;
            $conn->query("INSERT INTO product_categories (product_id, category_id) VALUES ($product_id, $category_id)");
        }
        // Set success message
        $_SESSION['success_message'] = "Product added successfully!";
        $stmt->close();
        // Redirect to ensure the form is not resubmitted
        header("Location: admin_dashboard.php?page=manage_products");
        exit();
    } else {
        $stmt->close();
        // Optionally handle error case
    }
}

if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM products WHERE id = $id");
    $conn->query("DELETE FROM product_categories WHERE product_id = $id");
    header("Location: admin_dashboard.php?page=manage_products");
    exit();
}

if (isset($_POST['update_product'])) {
    $id = (int)$_POST['id'];
    $name = $conn->real_escape_string($_POST['name']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = $conn->real_escape_string($_POST['price']);
    $size = $conn->real_escape_string($_POST['size']);
    $colour = $conn->real_escape_string($_POST['colour']);
    $is_new_arrival = $conn->real_escape_string($_POST['is_new_arrival']);
    $is_top_product = $conn->real_escape_string($_POST['is_top_product']);
    $is_hot_deal = $conn->real_escape_string($_POST['is_hot_deal']);
    $discount_percentage = $conn->real_escape_string($_POST['discount_percentage']);
    $categories = isset($_POST['categories']) ? $_POST['categories'] : [];
    
    // Handle file upload if new image is provided
    $image_sql = "";
    if ($_FILES['image']['name']) {
        $target_dir = "Uploads/";
        $target_file = $target_dir . basename($_FILES['image']['name']);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        
        $check = getimagesize($_FILES['image']['tmp_name']);
        if ($check !== false && move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_sql = ", image_path = '$target_file'";
        }
    }

    $sql = "UPDATE products SET name = '$name', description = '$description', price = $price, size = '$size', 
            colour = '$colour', is_new_arrival = '$is_new_arrival', is_top_product = '$is_top_product', 
            is_hot_deal = '$is_hot_deal', discount_percentage = $discount_percentage $image_sql 
            WHERE id = $id";
    if ($conn->query($sql)) {
        $conn->query("DELETE FROM product_categories WHERE product_id = $id");
        foreach ($categories as $category_id) {
            $category_id = (int)$category_id;
            $conn->query("INSERT INTO product_categories (product_id, category_id) VALUES ($id, $category_id)");
        }
        // Set success message for update
        $_SESSION['success_message'] = "Product updated successfully!";
        header("Location: admin_dashboard.php?page=manage_products");
        exit();
    }
}

// Handle Category Operations
if (isset($_POST['add_category'])) {
    $name = $conn->real_escape_string($_POST['category_name']);
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    header("Location: admin_dashboard.php?page=manage_categories");
    exit();
}

if (isset($_GET['delete_category'])) {
    $id = (int)$_GET['delete_category'];
    $conn->query("DELETE FROM categories WHERE id = $id");
    $conn->query("DELETE FROM product_categories WHERE category_id = $id");
    header("Location: admin_dashboard.php?page=manage_categories");
    exit();
}

// Handle User Operations
if (isset($_GET['delete_user'])) {
    $id = (int)$_GET['delete_user'];
    $conn->query("DELETE FROM users WHERE id = $id");
    header("Location: admin_dashboard.php?page=users");
    exit();
}

// Handle Order Status Updates
if (isset($_POST['order_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $conn->real_escape_string($_POST['order_status']);
    $conn->query("UPDATE orders SET status = '$status', updated_at = NOW() WHERE id = $order_id");
    header("Location: admin_dashboard.php?page=orders");
    exit();
}

// Handle Inquiry Status Updates
if (isset($_GET['update_inquiry'])) {
    $id = (int)$_GET['update_inquiry'];
    $status = $conn->real_escape_string($_GET['status']);
    $conn->query("UPDATE inquiries SET status = '$status', resolved_at = NOW() WHERE id = $id");
    header("Location: admin_dashboard.php?page=customer_inquiries");
    exit();
}

// Fetch data for different pages
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Products data
$products_result = $conn->query("SELECT p.*, GROUP_CONCAT(c.name SEPARATOR ', ') as categories FROM products p LEFT JOIN product_categories pc ON p.id = pc.product_id LEFT JOIN categories c ON pc.category_id = c.id GROUP BY p.id");

// Users data
$users_result = $conn->query("SELECT * FROM users");

// Orders data
$orders_result = $conn->query("SELECT o.*, u.full_name FROM orders o LEFT JOIN users u ON o.user_id = u.id");

// Inquiries data
$inquiries_result = $conn->query("SELECT * FROM inquiries ORDER BY created_at DESC");

// Categories data
$categories_result = $conn->query("SELECT * FROM categories");

// Get product data for editing
$edit_product = null;
if (isset($_GET['edit_product'])) {
    $id = (int)$_GET['edit_product'];
    $edit_product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
    $edit_product_categories = $conn->query("SELECT category_id FROM product_categories WHERE product_id = $id");
    $edit_categories = [];
    while ($row = $edit_product_categories->fetch_assoc()) {
        $edit_categories[] = $row['category_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Velvet Vogue</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6d28d9;
            --primary-dark: #5b21b6;
            --primary-light: #8b5cf6;
            --secondary: #f43f5e;
            --dark: #1e293b;
            --dark-light: #334155;
            --light: #f8fafc;
            --gray: #94a3b8;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
            line-height: 1.6;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background-color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            position: fixed;
            height: 100vh;
            transition: all 0.3s;
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-header h2 {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 600;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--dark-light);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover {
            background-color: rgba(109, 40, 217, 0.05);
            color: var(--primary);
            border-left-color: var(--primary);
        }

        .sidebar-menu a.active {
            background-color: rgba(109, 40, 217, 0.1);
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 600;
        }

        .sidebar-menu a i {
            margin-right: 12px;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            transition: all 0.3s;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 1.8rem;
            color: var(--dark);
            font-weight: 600;
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        .user-profile .user-info small {
            color: var(--gray);
            font-size: 0.8rem;
        }

        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-card .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-card .stat-icon.primary {
            background-color: var(--primary);
        }

        .stat-card .stat-icon.success {
            background-color: var(--success);
        }

        .stat-card .stat-icon.warning {
            background-color: var(--warning);
        }

        .stat-card .stat-icon.danger {
            background-color: var(--danger);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-card p {
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        /* Card Styles */
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            padding: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h2 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark);
        }

        .card-body {
            padding: 20px;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background-color: var(--primary);
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }

        table td {
            padding: 12px 15px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            vertical-align: middle;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table tr:hover td {
            background-color: rgba(109, 40, 217, 0.03);
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark-light);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            background-color: white;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.2);
            outline: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        select.form-control[multiple] {
            height: auto;
            min-height: 120px;
        }

        /* Button Styles */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #e11d48;
        }

        .btn-danger {
            background-color: var(--danger);
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-success:hover {
            background-color: #0d9488;
        }

        .btn-sm {
            padding: 8px 15px;
            font-size: 0.85rem;
        }

        /* Status Badges */
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-primary {
            background-color: rgba(109, 40, 217, 0.1);
            color: var(--primary);
        }

        .badge-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .badge-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .badge-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        .badge-info {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--info);
        }

        /* Product Image */
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #eee;
        }

        /* Edit Form */
        .edit-form {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        /* Success Modal */
        .success-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            animation: modalFadeIn 0.3s ease;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .success-message {
            color: var(--success);
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            padding: 10px;
            background-color: rgba(16, 185, 129, 0.1);
            border-radius: 6px;
            border-left: 4px solid var(--success);
        }

        .modal-btn {
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: var(--primary);
            color: white;
        }

        .modal-btn:hover {
            background-color: var(--primary-dark);
        }

        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            color: var(--gray);
            cursor: pointer;
        }

        .close-modal:hover {
            color: var(--dark);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                width: 250px;
                transform: translateX(-250px);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .sidebar-toggle {
                display: block !important;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .user-profile {
                margin-top: 15px;
            }
        }

        /* Toggle Button */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--dark);
            cursor: pointer;
            margin-right: 15px;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h2>Velvet Vogue</h2>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="sidebar-menu">
                <a href="?page=dashboard" class="<?= $page == 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                <a href="?page=manage_products" class="<?= $page == 'manage_products' ? 'active' : '' ?>">
                    <i class="fas fa-tshirt"></i>
                    <span>Manage Products</span>
                </a>
                <a href="?page=manage_categories" class="<?= $page == 'manage_categories' ? 'active' : '' ?>">
                    <i class="fas fa-tags"></i>
                    <span>Manage Categories</span>
                </a>
                <a href="?page=users" class="<?= $page == 'users' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                <a href="?page=orders" class="<?= $page == 'orders' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Orders</span>
                </a>
                <a href="?page=customer_inquiries" class="<?= $page == 'customer_inquiries' ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i>
                    <span>Customer Inquiries</span>
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Log Out</span>
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div style="display: flex; align-items: center;">
                    <button class="sidebar-toggle" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>
                        <?php 
                        $titles = [
                            'dashboard' => 'Dashboard Overview',
                            'manage_products' => 'Manage Products',
                            'manage_categories' => 'Manage Categories',
                            'users' => 'Manage Users',
                            'orders' => 'Manage Orders',
                            'customer_inquiries' => 'Customer Inquiries'
                        ];
                        echo $titles[$page] ?? 'Dashboard';
                        ?>
                    </h1>
                </div>
                <div class="user-profile">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=6d28d9&color=fff" alt="Admin">
                    <div class="user-info">
                        <div>Admin</div>
                        <small>Administrator</small>
                    </div>
                </div>
            </div>

            <!-- Success Modal -->
            <div class="success-modal" id="successModal">
                <div class="modal-content">
                    <span class="close-modal" onclick="closeSuccessModal()">×</span>
                    <h2 class="modal-title">Success</h2>
                    <p class="success-message"><?php echo isset($_SESSION['success_message']) ? htmlspecialchars($_SESSION['success_message']) : ''; ?></p>
                    <button class="modal-btn" onclick="closeSuccessModal()">OK</button>
                </div>
            </div>

            <?php if ($page == 'dashboard'): ?>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <h3>Total Products</h3>
                                <p><?= $products_result->num_rows ?></p>
                            </div>
                            <div class="stat-icon primary">
                                <i class="fas fa-tshirt"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <h3>Total Users</h3>
                                <p><?= $users_result->num_rows ?></p>
                            </div>
                            <div class="stat-icon success">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <h3>Total Orders</h3>
                                <p><?= $orders_result->num_rows ?></p>
                            </div>
                            <div class="stat-icon warning">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div>
                                <h3>Pending Inquiries</h3>
                                <p><?= $conn->query("SELECT COUNT(*) FROM inquiries WHERE status = 'new'")->fetch_row()[0] ?></p>
                            </div>
                            <div class="stat-icon danger">
                                <i class="fas fa-envelope"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2>Recent Orders</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($order = $orders_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?= $order['id'] ?></td>
                                            <td><?= $order['full_name'] ?></td>
                                            <td>Rs. <?= number_format($order['total_amount'], 2) ?></td>
                                            <td>
                                                <span class="badge 
                                                    <?= $order['status'] == 'pending' ? 'badge-warning' : '' ?>
                                                    <?= $order['status'] == 'processing' ? 'badge-info' : '' ?>
                                                    <?= $order['status'] == 'shipped' ? 'badge-primary' : '' ?>
                                                    <?= $order['status'] == 'delivered' ? 'badge-success' : '' ?>
                                                    <?= $order['status'] == 'cancelled' ? 'badge-danger' : '' ?>
                                                ">
                                                    <?= ucfirst($order['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'manage_products'): ?>
                <h1>Manage Products</h1>
                
                <?php if (isset($_GET['edit_product']) && $edit_product): ?>
                    <div class="edit-form">
                        <h2>Edit Product</h2>
                        <form method="post" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?= $edit_product['id'] ?>">
                            <div class="form-group">
                                <label>Product Name</label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($edit_product['name']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Price</label>
                                <input type="number" step="0.01" class="form-control" name="price" value="<?= $edit_product['price'] ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Size</label>
                                <select name="size" class="form-control" required>
                                    <option value="S" <?= $edit_product['size'] == 'S' ? 'selected' : '' ?>>S</option>
                                    <option value="M" <?= $edit_product['size'] == 'M' ? 'selected' : '' ?>>M</option>
                                    <option value="L" <?= $edit_product['size'] == 'L' ? 'selected' : '' ?>>L</option>
                                    <option value="XL" <?= $edit_product['size'] == 'XL' ? 'selected' : '' ?>>XL</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Colour</label>
                                <input type="text" class="form-control" name="colour" value="<?= htmlspecialchars($edit_product['colour']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" required><?= htmlspecialchars($edit_product['description']) ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>Current Image</label>
                                <?php if ($edit_product['image_path']): ?>
                                    <img src="<?= $edit_product['image_path'] ?>" width="100" class="product-img"><br>
                                <?php endif; ?>
                                <label>New Image (Leave blank to keep current)</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>New Arrival</label>
                                <select name="is_new_arrival" class="form-control">
                                    <option value="yes" <?= $edit_product['is_new_arrival'] == 'yes' ? 'selected' : '' ?>>Yes</option>
                                    <option value="no" <?= $edit_product['is_new_arrival'] == 'no' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Top Product</label>
                                <select name="is_top_product" class="form-control">
                                    <option value="yes" <?= $edit_product['is_top_product'] == 'yes' ? 'selected' : '' ?>>Yes</option>
                                    <option value="no" <?= $edit_product['is_top_product'] == 'no' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Hot Deal</label>
                                <select name="is_hot_deal" class="form-control">
                                    <option value="yes" <?= $edit_product['is_hot_deal'] == 'yes' ? 'selected' : '' ?>>Yes</option>
                                    <option value="no" <?= $edit_product['is_hot_deal'] == 'no' ? 'selected' : '' ?>>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Discount Percentage</label>
                                <input type="number" class="form-control" name="discount_percentage" min="0" max="100" value="<?= $edit_product['discount_percentage'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Categories</label>
                                <select name="categories[]" class="form-control" multiple required>
                                    <?php 
                                    $categories_result->data_seek(0);
                                    while ($cat = $categories_result->fetch_assoc()): ?>
                                        <option value="<?= $cat['id'] ?>" <?= in_array($cat['id'], $edit_categories) ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <button type="submit" name="update_product" class="btn btn-primary">Update Product</button>
                            <a href="?page=manage_products" class="btn btn-danger">Cancel</a>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="card">
                        <div class="card-header">
                            <h2>Add New Product</h2>
                        </div>
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" step="0.01" class="form-control" name="price" required>
                                </div>
                                <div class="form-group">
                                    <label>Size</label>
                                    <select name="size" class="form-control" required>
                                        <option value="S">S</option>
                                        <option value="M">M</option>
                                        <option value="L">L</option>
                                        <option value="XL">XL</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Colour</label>
                                    <input type="text" class="form-control" name="colour" required>
                                </div>
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Image</label>
                                    <input type="file" name="image" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>New Arrival</label>
                                    <select name="is_new_arrival" class="form-control">
                                        <option value="yes">Yes</option>
                                        <option value="no" selected>No</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Top Product</label>
                                    <select name="is_top_product" class="form-control">
                                        <option value="yes">Yes</option>
                                        <option value="no" selected>No</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Hot Deal</label>
                                    <select name="is_hot_deal" class="form-control">
                                        <option value="yes">Yes</option>
                                        <option value="no" selected>No</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Discount Percentage</label>
                                    <input type="number" class="form-control" name="discount_percentage" min="0" max="100" value="0">
                                </div>
                                <div class="form-group">
                                    <label>Categories</label>
                                    <select name="categories[]" class="form-control" multiple required>
                                        <?php 
                                        $categories_result->data_seek(0);
                                        while ($cat = $categories_result->fetch_assoc()): ?>
                                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>
                                <button type="submit" name="add_product" class="btn btn-primary">Add Product</button>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-header">
                        <h2>Product List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Size</th>
                                        <th>Colour</th>
                                        <th>Categories</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $products_result->data_seek(0);
                                    while ($row = $products_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php if ($row['image_path']): ?><img src="<?= $row['image_path'] ?>" class="product-img"><?php endif; ?></td>
                                            <td><?= htmlspecialchars($row['name']) ?></td>
                                            <td>Rs. <?= number_format($row['price'], 2) ?></td>
                                            <td><?= $row['size'] ?></td>
                                            <td><?= $row['colour'] ?></td>
                                            <td><?= $row['categories'] ?></td>
                                            <td>
                                                <?php if ($row['is_new_arrival'] == 'yes'): ?>
                                                    <span class="badge badge-primary">New Arrival</span>
                                                <?php endif; ?>
                                                <?php if ($row['is_top_product'] == 'yes'): ?>
                                                    <span class="badge badge-success">Top Product</span>
                                                <?php endif; ?>
                                                <?php if ($row['is_hot_deal'] == 'yes'): ?>
                                                    <span class="badge badge-danger">Hot Deal</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="?page=manage_products&edit_product=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                                <a href="?page=manage_products&delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'manage_categories'): ?>
                <div class="card">
                    <div class="card-header">
                        <h2>Add New Category</h2>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group">
                                <label>Category Name</label>
                                <input type="text" class="form-control" name="category_name" required>
                            </div>
                            <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h2>Category List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $categories_result->data_seek(0);
                                    while ($cat = $categories_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $cat['id'] ?></td>
                                            <td><?= $cat['name'] ?></td>
                                            <td><?= date('M d, Y', strtotime($cat['created_at'])) ?></td>
                                            <td>
                                                <a href="?page=manage_categories&delete_category=<?= $cat['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'users'): ?>
                <div class="card">
                    <div class="card-header">
                        <h2>User List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Joined Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $users_result->data_seek(0);
                                    while ($user = $users_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?= $user['id'] ?></td>
                                            <td><?= $user['full_name'] ?></td>
                                            <td><?= $user['email'] ?></td>
                                            <td><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                            <td>
                                                <a href="?page=users&delete_user=<?= $user['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'orders'): ?>
                <div class="card">
                    <div class="card-header">
                        <h2>Order List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $orders_result->data_seek(0);
                                    while ($order = $orders_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?= $order['id'] ?></td>
                                            <td><?= $order['full_name'] ?></td>
                                            <td>Rs. <?= number_format($order['total_amount'], 2) ?></td>
                                            <td>
                                                <form method="post" style="display:inline;">
                                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                                    <select name="order_status" class="form-control" onchange="this.form.submit()" style="width: auto; display: inline-block; padding: 5px 10px;">
                                                        <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                        <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                                        <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                                                        <option value="delivered" <?= $order['status'] == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                                                        <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                    </select>
                                                </form>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($order['created_at'])) ?></td>
                                            <td>
                                                <a href="?page=orders&view_order=<?= $order['id'] ?>" class="btn btn-primary btn-sm">View</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            <?php elseif ($page == 'customer_inquiries'): ?>
                <div class="card">
                    <div class="card-header">
                        <h2>Inquiry List</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Subject</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $inquiries_result->data_seek(0);
                                    while ($inquiry = $inquiries_result->fetch_assoc()): ?>
                                        <tr>
                                            <td>#<?= $inquiry['id'] ?></td>
                                            <td><?= $inquiry['name'] ?></td>
                                            <td><?= $inquiry['email'] ?></td>
                                            <td><?= $inquiry['subject'] ?></td>
                                            <td>
                                                <span class="badge 
                                                    <?= $inquiry['status'] == 'new' ? 'badge-primary' : '' ?>
                                                    <?= $inquiry['status'] == 'in_progress' ? 'badge-warning' : '' ?>
                                                    <?= $inquiry['status'] == 'resolved' ? 'badge-success' : '' ?>
                                                ">
                                                    <?= ucfirst(str_replace('_', ' ', $inquiry['status'])) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($inquiry['created_at'])) ?></td>
                                            <td>
                                                <a href="?page=customer_inquiries&view_inquiry=<?= $inquiry['id'] ?>" class="btn btn-primary btn-sm">View</a>
                                                <a href="?page=customer_inquiries&update_inquiry=<?= $inquiry['id'] ?>&status=resolved" class="btn btn-success btn-sm">Resolve</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('mobileSidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.add('active');
        });

        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.remove('active');
        });

        // Success Modal functions
        function showSuccessModal() {
            document.getElementById('successModal').style.display = 'flex';
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Check for success message on page load
        window.onload = function() {
            <?php if (isset($_SESSION['success_message'])): ?>
                showSuccessModal();
                // Clear success message after displaying
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>
        };
    </script>
</body>
</html>

<?php
$conn->close();
?>