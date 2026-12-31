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

// Fetch products based on categories
$hot_deals = $conn->query("SELECT * FROM products WHERE is_hot_deal = 'yes' LIMIT 4");
$new_arrivals = $conn->query("SELECT * FROM products WHERE is_new_arrival = 'yes' LIMIT 4");
$top_products = $conn->query("SELECT * FROM products WHERE is_top_product = 'yes' LIMIT 4");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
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

        /* Header */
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
            color: #0066cc;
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
            background-color: #0066cc;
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
            background-color: #e6f0ff;
        }
        .nav-icon i {
            font-size: 18px;
            color: #333;
            transition: color 0.3s ease;
        }
        .nav-icon:hover i {
            color: #0066cc;
        }
        .icon-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #0066cc;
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

        /* Hero Section */
        .hero {
            background: url('/Velvet/uploads/ban 1.jpg') no-repeat center center / cover;
            height: 80vh;
            display: flex;
            align-items: center;
            color: white;
            text-align: center;
            position: relative;
    }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
        }
        .hero-content {
            position: relative;
            z-index: 1;
            width: 100%;
            padding: 0 20px;
        }
        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid #0066cc;
        }
        .btn:hover {
            background-color: transparent;
            color: white;
        }

        /* Product Section Styles */
        .section-title {
            text-align: center;
            margin: 50px 0 30px;
            font-size: 2rem;
            color: #333;
        }
        .products {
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
            position: relative;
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
            text-align: center;
        }
        .product-title {
            font-size: 1.1rem;
            margin-bottom: 10px;
        }
        .price-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .original-price {
            font-weight: 400;
            color: #777;
            text-decoration: line-through;
        }
        .offer-price {
            font-weight: 600;
            color: #0066cc;
        }
        .regular-price {
            font-weight: 600;
            color: #333;
        }
        .discount-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: #0066cc;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8em;
            font-weight: bold;
            z-index: 1;
        }
        .add-to-cart {
            display: inline-block;
            padding: 10px 25px;
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            border: none;
            cursor: pointer;
        }
        .add-to-cart:hover {
            background-color: #b50322;
        }

        /* Footer */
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
            background-color: #0066cc;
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
            background-color: #0066cc;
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
            color: #0066cc;
        }
        .footer-contact p {
            display: flex;
            align-items: center;
            color: #bbb;
            margin-bottom: 15px;
        }
        .footer-contact i {
            margin-right: 10px;
            color: #0066cc;
        }
        .footer-bottom {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #444;
            color: #bbb;
            font-size: 0.9rem;
        }

        /* Responsive */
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
            .hero h1 {
                font-size: 2rem;
            }
            .hero p {
                font-size: 1rem;
            }
            .products {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 480px) {
            .products {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <span class="logo-text">VELVET VOGUE</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php">Categories</a></li>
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Express Your Unique Style</h1>
            <p>Discover our latest collection of trendy casualwear and formal wear for young adults</p>
            <a href="shop.php" class="btn">Shop Now</a>
        </div>
    </section>

    <!-- Hot Deals Section -->
    <section class="container">
        <h2 class="section-title">Hot Deals</h2>
        <div class="products">
            <?php while ($product = $hot_deals->fetch_assoc()): ?>
                <div class="product-card">
                    <?php if ($product['discount_percentage'] > 0): ?>
                        <span class="discount-badge"><?php echo $product['discount_percentage']; ?>% OFF</span>
                    <?php endif; ?>
                    <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price-container">
                            <?php if ($product['discount_percentage'] > 0): ?>
                                <span class="original-price">Rs. <?php echo number_format($product['price'] / (1 - $product['discount_percentage'] / 100), 2); ?></span>
                                <span class="offer-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                            <?php else: ?>
                                <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="index.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-to-cart">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="Account.php?redirect=index.php&product_id=<?php echo $product['id']; ?>&quantity=1" class="add-to-cart">Add to Cart</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="container">
        <h2 class="section-title">New Arrivals</h2>
        <div class="products">
            <?php while ($product = $new_arrivals->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price-container">
                            <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="index.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-to-cart">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="Account.php?redirect=index.php&product_id=<?php echo $product['id']; ?>&quantity=1" class="add-to-cart">Add to Cart</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <!-- Top Products Section -->
    <section class="container">
        <h2 class="section-title">Top Products</h2>
        <div class="products">
            <?php while ($product = $top_products->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image_path'] ?: 'System Images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img">
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price-container">
                            <span class="regular-price">Rs. <?php echo number_format($product['price'], 2); ?></span>
                        </div>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <form method="POST" action="index.php">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-to-cart">Add to Cart</button>
                            </form>
                        <?php else: ?>
                            <a href="Account.php?redirect=index.php&product_id=<?php echo $product['id']; ?>&quantity=1" class="add-to-cart">Add to Cart</a>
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
</body>
</html>

<?php
$conn->close();
?>