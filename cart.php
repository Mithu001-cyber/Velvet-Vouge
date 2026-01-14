<?php
session_start();
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart in session if not exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle cart updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add' && isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = isset($_POST['quantity']) ? max(1, (int)$_POST['quantity']) : 1;
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    } elseif ($_POST['action'] === 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $quantity = max(1, (int)$quantity);
            $_SESSION['cart'][(int)$product_id] = $quantity;
        }
    } elseif ($_POST['action'] === 'remove' && isset($_POST['product_id'])) {
        unset($_SESSION['cart'][(int)$_POST['product_id']]);
    }
}

// Fetch cart items from session
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $in_clause = implode(',', array_map('intval', $product_ids));
    $result = $conn->query("SELECT * FROM products WHERE id IN ($in_clause)");
    while ($product = $result->fetch_assoc()) {
        $quantity = $_SESSION['cart'][$product['id']];
        $price = $product['discount_percentage'] > 0 ? $product['price'] : $product['price'];
        $subtotal = $price * $quantity;
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $price,
            'image_path' => $product['image_path'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
        $total += $subtotal;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Shopping Cart</title>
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
            color: #d90429;
            text-transform: uppercase;
        }
        nav ul {
            display: flex;
            list-style: none;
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
        .cart-icon {
            position: relative;
            margin-left: 20px;
        }
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #d90429;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        /* Cart Header */
        .cart-header {
            background-image: url('/Velvet/uploads/Cart.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            color: white;
        }
        .cart-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .cart-header .container {
            position: relative;
            z-index: 1;
        }
        .cart-header h1 {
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

        /* Cart Content */
        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 60px;
        }

        /* Cart Items */
        .cart-items {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
        }
        .cart-table th {
            text-align: left;
            padding: 15px 10px;
            border-bottom: 2px solid #f1f1f1;
            font-weight: 600;
        }
        .cart-table td {
            padding: 15px 10px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: middle;
        }
        .product-info {
            display: flex;
            align-items: center;
        }
        .product-img {
            width: 80px;
            height: 150px;
            margin-right: 15px;
            border-radius: 4px;
            overflow: hidden;
        }
        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-details h3 {
            margin-bottom: 5px;
            font-size: 1rem;
        }
        .product-details p {
            color: #666;
            font-size: 0.9rem;
        }
        .quantity-control {
            display: flex;
            align-items: center;
        }
        .quantity-btn {
            width: 30px;
            height: 30px;
            background-color: #f1f1f1;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            border: 1px solid #ddd;
            margin: 0 5px;
        }
        .remove-btn {
            color: #d90429;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.2rem;
        }
        .cart-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .continue-shopping {
            display: inline-block;
            padding: 10px 20px;
            background-color: #f1f1f1;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }
        .continue-shopping:hover {
            background-color: #ddd;
        }
        .update-cart {
            display: inline-block;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .update-cart:hover {
            background-color: #222;
        }

        /* Cart Summary */
        .cart-summary {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 20px;
        }
        .summary-title {
            font-size: 1.3rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f1f1f1;
        }
        .summary-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .summary-table tr:not(:last-child) td {
            padding-bottom: 10px;
        }
        .summary-table td:last-child {
            text-align: right;
        }
        .total-row {
            font-weight: 600;
            font-size: 1.1rem;
            padding-top: 10px;
            border-top: 2px solid #f1f1f1;
        }
        .checkout-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #d90429;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .checkout-btn:hover {
            background-color: #b0031e;
        }
        .payment-methods {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
        }
        .payment-methods img {
            height: 30px;
            width: auto;
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 50px 0;
        }
        .empty-cart-icon {
            font-size: 5rem;
            color: #d90429;
            margin-bottom: 20px;
        }
        .empty-cart h2 {
            margin-bottom: 20px;
            font-size: 1.8rem;
        }
        .empty-cart p {
            margin-bottom: 30px;
            color: #666;
        }
        .shop-btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #d90429;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .shop-btn:hover {
            background-color: #b0031e;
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
            .cart-container {
                grid-template-columns: 1fr;
            }
            .product-info {
                flex-direction: column;
                align-items: flex-start;
            }
            .product-img {
                margin-bottom: 10px;
            }
            .cart-actions {
                flex-direction: column;
                gap: 10px;
            }
            .continue-shopping, .update-cart {
                width: 100%;
                text-align: center;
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="shop.php">Shop</a></li>
                    <li><a href="categories.php">Categories</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon active">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>
                        </a>
                    </li>
                    <li>
                        <a href="account.php" class="nav-icon">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Cart Header -->
    <section class="cart-header">
        <div class="container">
            <h1>Your Shopping Cart</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Cart</li>
            </ul>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="container">
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added any items to your cart yet</p>
                <a href="shop.php" class="shop-btn">Shop Now</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <form method="POST" action="" id="cart-form">
                        <input type="hidden" name="action" value="update">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="product-info">
                                                <div class="product-img">
                                                    <img src="<?php echo $item['image_path'] ?: 'System Images/placeholder.jpg'; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                </div>
                                                <div class="product-details">
                                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                                    <p>Size: Small, Color: Default</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                                        <td>
                                            <div class="quantity-control">
                                                <button type="button" class="quantity-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, -1)">-</button>
                                                <input type="number" name="quantity[<?php echo $item['id']; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input" onchange="submitCartForm()">
                                                <button type="button" class="quantity-btn" onclick="updateQuantity(<?php echo $item['id']; ?>, 1)">+</button>
                                            </div>
                                        </td>
                                        <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                                        <td>
                                            <button type="button" class="remove-btn" onclick="removeItem(<?php echo $item['id']; ?>)"><i class="fas fa-times"></i></button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div class="cart-actions">
                            <a href="shop.php" class="continue-shopping">Continue Shopping</a>
                            <button type="submit" class="update-cart">Update Cart</button>
                        </div>
                    </form>
                </div>
                
                <div class="cart-summary">
                    <h3 class="summary-title">Cart Summary</h3>
                    <table class="summary-table">
                        <tr>
                            <td>Subtotal</td>
                            <td>$<?php echo number_format($total, 2); ?></td>
                        </tr>
                        <tr class="total-row">
                            <td>Total</td>
                            <td>$<?php echo number_format($total, 2); ?></td>
                        </tr>
                    </table>
                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                    
                    <div class="payment-methods">
                        <img src="System Images/Cart img/visa-card-50.png" alt="Visa">
                        <img src="System Images/Cart img/mastercard-50.png" alt="Mastercard">
                        <img src="System Images/Cart img/paypal-50.png" alt="PayPal">
                        <img src="System Images/Cart img/american-express-50.png" alt="American Express">
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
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

    <script>
        function updateQuantity(productId, change) {
            const input = document.querySelector(`input[name="quantity[${productId}]"]`);
            if (input) {
                let newValue = parseInt(input.value) + change;
                if (newValue < 1) newValue = 1;
                input.value = newValue;
                submitCartForm();
            }
        }

        function removeItem(productId) {
            if (confirm('Are you sure you want to remove this item?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '';
                form.innerHTML = `
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="${productId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        function submitCartForm() {
            document.getElementById('cart-form').submit();
        }
    </script>
</body>
</html>

<?php
$conn->close();
?>