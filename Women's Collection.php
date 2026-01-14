<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle add-to-cart action for logged-in users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add' && isset($_SESSION['user_id'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
    
    if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    header("Location: cart.php");
    exit();
}

// Fetch women's categories
$categories = $conn->query("SELECT * FROM categories WHERE name IN ('Tops', 'Maxi', 'Blouses', 'Skirts')");

// Handle filter parameters
$category_filter = isset($_GET['category']) && $_GET['category'] !== 'All' ? $_GET['category'] : null;
$size_filter = isset($_GET['size']) ? $_GET['size'] : null;
$price_filter = isset($_GET['price']) ? $_GET['price'] : null;

// Build product query with filters
$query = "SELECT DISTINCT p.* FROM products p";
$conditions = [];
$params = [];
$types = '';

if ($category_filter) {
    $query .= " LEFT JOIN product_categories pc ON p.id = pc.product_id";
    $query .= " LEFT JOIN categories c ON pc.category_id = c.id";
    $conditions[] = "c.name = ?";
    $params[] = $category_filter;
    $types .= 's';
} else {
    $query .= " LEFT JOIN product_categories pc ON p.id = pc.product_id";
    $category_ids = implode(',', array_column($categories->fetch_all(MYSQLI_ASSOC), 'id'));
    if ($category_ids) {
        $conditions[] = "pc.category_id IN ($category_ids)";
    } else {
        $conditions[] = "1=0"; // No categories available
    }
}

if ($size_filter) {
    $conditions[] = "p.size = ?";
    $params[] = $size_filter;
    $types .= 's';
}

if ($price_filter) {
    switch ($price_filter) {
        case '0-6999':
            $conditions[] = "p.price BETWEEN 0 AND 6999";
            break;
        case '7000-14999':
            $conditions[] = "p.price BETWEEN 7000 AND 14999";
            break;
        case '15000-24999':
            $conditions[] = "p.price BETWEEN 15000 AND 24999";
            break;
        case '25000+':
            $conditions[] = "p.price >= 25000";
            break;
    }
}

if (!empty($conditions)) {
    $query .= " WHERE " . implode(" AND ", $conditions);
}

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Women's Collection</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        header {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .logo img {
            height: 50px;
            margin-right: 10px;
        }
        .logo-text {
            font-family: cursive;
            font-size: 24px;
            font-weight: 700;
            color: #d90429;
            text-transform: uppercase;
        }
        nav ul {
            display: flex;
            list-style: none;
            align-items: center;
        }
        nav ul li {
            margin-left: 20px;
        }
        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        nav ul li a:hover, nav ul li a.active {
            background-color: #d90429;
            color: white;
        }
        .nav-icon {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        .nav-icon:hover {
            background-color: #ffe6e6;
        }
        .nav-icon i {
            font-size: 18px;
            color: #333;
            transition: color 0.3s ease;
        }
        .nav-icon:hover i {
            color: #d90429;
        }
        .icon-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #d90429;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
        .womens-header {
            background-image: url('System Images/Women\'s Collection/Womens collection Header.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            color: white;
        }
        .womens-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .womens-header .container {
            position: relative;
            z-index: 1;
        }
        .womens-header h1 {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 15px;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.5);
        }
        .breadcrumb {
            display: flex;
            justify-content: center;
            list-style: none;
        }
        .breadcrumb li {
            margin: 0 5px;
        }
        .breadcrumb li a {
            color: #eee;
            text-decoration: none;
        }
        .breadcrumb li a:hover {
            color: white;
            text-decoration: underline;
        }
        .breadcrumb li:after {
            content: '/';
            margin-left: 10px;
            color: #eee;
        }
        .breadcrumb li:last-child:after {
            content: '';
        }
        .filters {
            display: flex;
            flexible-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 8px;
        }
        .filter-group {
            flex: 1;
            min-width: 200px;
        }
        .filter-title {
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        .filter-options {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .filter-btn {
            padding: 8px 15px;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .filter-btn:hover, .filter-btn.active {
            background-color: #d90429;
            color: white;
            border-color: #d90429;
        }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .product-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
        }
        .product-img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
        .product-info {
            padding: 20px;
        }
        .product-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        .product-price {
            margin: 10px 0;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .price-container {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .original-price {
            text-decoration: line-through;
            color: #999;
            font-size: 0.9em;
        }
        .discounted-price {
            color: #d90429;
            font-weight: 600;
            font-size: 1.1em;
        }
        .regular-price {
            color: #333;
            font-weight: 600;
        }
        .discount-badge {
            background-color: #d90429;
            color: white;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
            display: inline-block;
        }
        .btn {
            display: inline-block;
            padding: 10px 25px;
            background-color: #d90429;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            margin-top: 10px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #b50322;
        }
        footer {
            background-color: #222;
            color: white;
            padding: 50px 0 20px;
        }
        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        .footer-logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        .footer-logo img {
            height: 40px;
            margin-right: 10px;
        }
        .footer-logo-text {
            font-family: cursive;
            font-size: 20px;
            font-weight: 700;
            color: white;
        }
        .footer-about p {
            color: #bbb;
            margin-bottom: 20px;
        }
        .social-links {
            display: flex;
            gap: 15px;
        }
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            background-color: #333;
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .social-links a:hover {
            background-color: #d90429;
        }
        .footer-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
            position: relative;
            padding-bottom: 10px;
        }
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: #d90429;
        }
        .footer-links {
            list-style: none;
        }
        .footer-links li {
            margin-bottom: 10px;
        }
        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .footer-links a:hover {
            color: #d90429;
        }
        .footer-contact p {
            display: flex;
            align-items: center;
            color: #bbb;
            margin-bottom: 15px;
        }
        .footer-contact i {
            margin-right: 10px;
            color: #d90429;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #bbb;
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                padding: 15px 0;
            }
            nav ul {
                margin-top: 15px;
                flex-wrap: wrap;
                justify-content: center;
            }
            nav ul li {
                margin: 5px 10px;
            }
            .womens-header {
                padding: 80px 0;
            }
            .filters {
                flex-direction: column;
            }
            .product-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container header-container">
            <div class="logo">
                <img src="System Images/Index img/Velvet Vouge Logo.jpg" alt="Velvet Vogue Logo">
                <span class="logo-text">VELVET VOGUE</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php" class="active">Categories</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="nav-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="icon-badge"><?php echo count($_SESSION['cart'] ?? []); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo isset($_SESSION['user_id']) ? 'profile.php' : 'Account.php'; ?>" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="womens-header">
        <div class="container">
            <h1>Women's Collection</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="categories.php">Categories</a></li>
                <li>Women's Collection</li>
            </ul>
        </div>
    </section>

    <section class="container">
        <div class="filters">
            <div class="filter-group">
                <div class="filter-title">Categories</div>
                <div class="filter-options">
                    <button class="filter-btn <?php echo !$category_filter ? 'active' : ''; ?>" data-filter="category" data-value="All">All</button>
                    <?php
                    $categories->data_seek(0);
                    while ($category = $categories->fetch_assoc()) {
                        $active = ($category_filter === $category['name']) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='category' data-value='{$category['name']}'>{$category['name']}</button>";
                    }
                    ?>
                </div>
            </div>
            <div class="filter-group">
                <div class="filter-title">Size</div>
                <div class="filter-options">
                    <?php
                    $sizes = ['S', 'M', 'L', 'XL'];
                    foreach ($sizes as $size) {
                        $active = ($size_filter === $size) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='size' data-value='$size'>$size</button>";
                    }
                    ?>
                </div>
            </div>
            <div class="filter-group">
                <div class="filter-title">Price Range</div>
                <div class="filter-options">
                    <?php
                    $price_ranges = [
                        '0-6999' => 'Rs. 0 - Rs. 6,999',
                        '7000-14999' => 'Rs. 7,000 - Rs. 14,999',
                        '15000-24999' => 'Rs. 15,000 - Rs. 24,999',
                        '25000+' => 'Rs. 25,000 +'
                    ];
                    foreach ($price_ranges as $key => $label) {
                        $active = ($price_filter === $key) ? 'active' : '';
                        echo "<button class='filter-btn $active' data-filter='price' data-value='$key'>$label</button>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <div class="product-grid">
            <?php while ($product = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="product-price">
                            <?php if ($product['discount_percentage'] > 0): ?>
                                <div class="price-container">
                                    <span class="original-price">Rs. <?php echo number_format($product['price'] / (1 - $product['discount_percentage'] / 100), 2); ?></span>
                                    <span class="discounted-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                                    <span class="discount-badge"><?php echo $product['discount_percentage']; ?>% OFF</span>
                                </div>
                            <?php else: ?>
                                <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="Women's Collection.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="Account.php?redirect=Women's Collection.php&product_id=<?php echo $product['id']; ?>&quantity=1" class="btn">Add to Cart</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-container">
                <div class="footer-about">
                    <div class="footer-logo">
                        <img src="System Images/Index img/Velvet Vouge Logo.jpg" alt="Velvet Vogue Logo">
                        <span class="footer-logo-text">VELVET VOGUE</span>
                    </div>
                    <p>Redefining fashion with timeless elegance and contemporary style since 2025. We're committed to quality craftsmanship and sustainable practices.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                <div>
                    <h3 class="footer-title">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="footer-title">Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="faq.php">FAQs</a></li>
                        <li><a href="shipping-policy.php">Shipping Policy</a></li>
                        <li><a href="return-policy.php">Return Policy</a></li>
                        <li><a href="privacy-policy.php">Privacy Policy</a></li>
                        <li><a href="terms-conditions.php">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="footer-contact">
                    <h3 class="footer-title">Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> No. 56, Galle Road, Colombo 03, Sri Lanka</p>
                    <p><i class="fas fa-phone-alt"></i> +94 71 123 4567</p>
                    <p><i class="fas fa-envelope"></i> info@velvetvogue.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm (IST)</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>© 2025 Velvet Vogue. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', () => {
                const filterType = button.getAttribute('data-filter');
                const filterValue = button.getAttribute('data-value');
                
                // Get current URL parameters
                const urlParams = new URLSearchParams(window.location.search);
                
                // Update or remove parameter
                if (filterValue === 'All' && filterType === 'category') {
                    urlParams.delete('category');
                } else {
                    urlParams.set(filterType, filterValue);
                }
                
                // Remove parameter if it's the active button (to toggle off)
                if (button.classList.contains('active')) {
                    urlParams.delete(filterType);
                }
                
                // Update URL and reload
                window.location.search = urlParams.toString();
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>