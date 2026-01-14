<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Return Policy - VELVET VOUGE</title>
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

        /* Page Header */
        .page-header {
            background: url('System Images/Index img/Main cover.jpg') no-repeat center center/cover;
            height: 40vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            position: relative;
        }
        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
        }
        .page-header-content {
            position: relative;
            z-index: 1;
        }
        .page-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        .breadcrumb {
            display: flex;
            justify-content: center;
            list-style: none;
        }
        .breadcrumb li {
            margin: 0 10px;
            position: relative;
        }
        .breadcrumb li:after {
            content: '/';
            position: absolute;
            right: -15px;
            color: #ddd;
        }
        .breadcrumb li:last-child:after {
            display: none;
        }
        .breadcrumb a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        .breadcrumb a:hover {
            color: #d90429;
        }

        /* Policy Section */
        .policy-section {
            padding: 80px 0;
        }
        .policy-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .policy-content h2 {
            font-size: 1.8rem;
            margin: 30px 0 15px;
            color: #d90429;
        }
        .policy-content h3 {
            font-size: 1.4rem;
            margin: 25px 0 10px;
        }
        .policy-content p {
            margin-bottom: 15px;
        }
        .policy-content ul {
            margin-bottom: 20px;
            padding-left: 20px;
        }
        .policy-content li {
            margin-bottom: 8px;
        }
        .policy-note {
            background-color: #ffecec;
            border-left: 4px solid #d90429;
            padding: 15px;
            margin: 20px 0;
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
            .page-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="page-header-content">
            <h1>Return & Exchange Policy</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Return Policy</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Our Return Policy</h2>
                    <p>At Velvet Vouge, we want you to be completely satisfied with your purchase. If you're not happy with your order for any reason, we're here to help with returns or exchanges within 14 days of receiving your items.</p>
                    
                    <div class="policy-note">
                        <p><strong>Important:</strong> All returned items must be unworn, unwashed, undamaged, and in their original packaging with all tags attached. Items that show signs of wear or have been altered in any way will not be accepted for return or exchange.</p>
                    </div>
                    
                    <h3>Returns Process</h3>
                    <ol>
                        <li><strong>Initiate your return:</strong> Contact our customer service team at <a href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> within 14 days of receiving your order to request a return authorization.</li>
                        <li><strong>Pack your items:</strong> Once approved, securely pack the items in their original packaging with all tags attached.</li>
                        <li><strong>Include documentation:</strong> Print and include the return form that will be emailed to you.</li>
                        <li><strong>Ship your return:</strong> Mail your return package to the address provided in your return authorization email. We recommend using a trackable shipping service.</li>
                    </ol>
                    
                    <h3>Refund Information</h3>
                    <ul>
                        <li>Refunds will be processed within 5 business days after we receive and inspect your return.</li>
                        <li>Your refund will be issued to the original payment method.</li>
                        <li>Original shipping fees are non-refundable.</li>
                        <li>Return shipping costs are the responsibility of the customer unless the return is due to our error (wrong item shipped or defective item).</li>
                    </ul>
                    
                    <h3>Exchanges</h3>
                    <p>We currently offer exchanges for different sizes of the same item, subject to availability. To request an exchange:</p>
                    <ol>
                        <li>Follow the same process as initiating a return.</li>
                        <li>Clearly indicate on your return form that you would like an exchange and specify the desired size.</li>
                        <li>If the requested size is not available, we will issue a refund instead.</li>
                    </ol>
                    
                    <h3>Non-Returnable Items</h3>
                    <p>The following items cannot be returned or exchanged:</p>
                    <ul>
                        <li>Items marked as "Final Sale" or "Non-Returnable"</li>
                        <li>Swimwear, lingerie, and bodysuits (for hygiene reasons, unless defective)</li>
                        <li>Personalized or customized items</li>
                        <li>Gift cards</li>
                    </ul>
                    
                    <h3>Damaged or Defective Items</h3>
                    <p>If you receive a damaged or defective item, please contact us immediately at <a href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> within 48 hours of delivery. Include photos of the damaged item and packaging. We will arrange for a replacement or refund and provide a prepaid return label if needed.</p>
                    
                    <h3>International Returns</h3>
                    <p>International customers are responsible for all return shipping costs and any applicable customs fees or import duties. We recommend declaring the package as a "Returned Goods" to potentially avoid additional customs charges.</p>
                    
                    <h3>Return Shipping Address</h3>
                    <p>Velvet Vouge Returns<br>
                    No. 56, Galle Road<br>
                    Colombo 03, Sri Lanka</p>
                    
                    <h3>Questions?</h3>
                    <p>If you have any questions about our return policy, please contact our customer service team at <a href="mailto:returns@velvetvouge.com">returns@velvetvouge.com</a> or call +94 71 123 4567 during business hours.</p>
                </div>
            </div>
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
                    <p><i class="fas fa-envelope"></i> info@velvetvouge.com</p>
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