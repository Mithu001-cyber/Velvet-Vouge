<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - VELVET VOUGE</title>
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
            color: #0066cc;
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
            color: #0066cc;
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
            border-left: 4px solid #0066cc;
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
            <h1>Terms & Conditions</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Terms & Conditions</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Terms of Use</h2>
                    <p>Welcome to Velvet Vouge! These Terms and Conditions govern your use of our website and services. By accessing or using our website, you agree to be bound by these terms. If you disagree with any part of these terms, please do not use our website.</p>
                    
                    <div class="policy-note">
                        <p><strong>Last Updated:</strong> January 1, 2025</p>
                    </div>
                    
                    <h3>1. General Terms</h3>
                    <ul>
                        <li>You must be at least 16 years old to use this website.</li>
                        <li>You agree to use this website only for lawful purposes and in a way that does not infringe the rights of others.</li>
                        <li>All content on this website (images, text, logos) is the property of Velvet Vouge and protected by copyright laws.</li>
                    </ul>
                    
                    <h3>2. Account Registration</h3>
                    <ul>
                        <li>You may need to create an account to access certain features.</li>
                        <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
                        <li>You must provide accurate and complete information when creating an account.</li>
                        <li>We reserve the right to suspend or terminate accounts that violate these terms.</li>
                    </ul>
                    
                    <h3>3. Product Information</h3>
                    <ul>
                        <li>We make every effort to display product colors and details as accurately as possible, but screen settings may vary.</li>
                        <li>All products are subject to availability. We reserve the right to limit quantities.</li>
                        <li>Prices are subject to change without notice.</li>
                    </ul>
                    
                    <h3>4. Orders and Payment</h3>
                    <ul>
                        <li>By placing an order, you make an offer to purchase subject to these terms.</li>
                        <li>We reserve the right to refuse or cancel any order for any reason.</li>
                        <li>Payment must be completed before order processing begins.</li>
                        <li>We accept various payment methods as listed on our website.</li>
                    </ul>
                    
                    <h3>5. Shipping and Delivery</h3>
                    <ul>
                        <li>Shipping times are estimates and not guaranteed.</li>
                        <li>Risk of loss passes to you upon delivery to the carrier.</li>
                        <li>You are responsible for any customs fees or import duties for international orders.</li>
                    </ul>
                    
                    <h3>6. Returns and Refunds</h3>
                    <p>Please refer to our <a href="return-policy.php">Return Policy</a> for detailed information about returns and refunds.</p>
                    
                    <h3>7. Intellectual Property</h3>
                    <ul>
                        <li>All content on this website is owned by Velvet Vouge or its licensors.</li>
                        <li>You may not reproduce, distribute, or create derivative works without our express permission.</li>
                        <li>The Velvet Vouge name and logo are registered trademarks.</li>
                    </ul>
                    
                    <h3>8. User Content</h3>
                    <ul>
                        <li>You retain ownership of any content you submit (reviews, comments, etc.).</li>
                        <li>By submitting content, you grant us a license to use, display, and modify it.</li>
                        <li>You agree not to submit unlawful, offensive, or infringing content.</li>
                    </ul>
                    
                    <h3>9. Limitation of Liability</h3>
                    <p>Velvet Vouge shall not be liable for any indirect, incidental, or consequential damages arising from your use of this website or products purchased.</p>
                    
                    <h3>10. Indemnification</h3>
                    <p>You agree to indemnify and hold harmless Velvet Vouge from any claims arising from your breach of these terms or misuse of the website.</p>
                    
                    <h3>11. Governing Law</h3>
                    <p>These terms shall be governed by and construed in accordance with the laws of Sri Lanka. Any disputes shall be subject to the exclusive jurisdiction of the courts in Colombo.</p>
                    
                    <h3>12. Changes to Terms</h3>
                    <p>We reserve the right to modify these terms at any time. Changes will be effective immediately upon posting on the website.</p>
                    
                    <h3>13. Contact Information</h3>
                    <p>For questions about these Terms and Conditions, please contact us:</p>
                    <p>Velvet Vouge<br>
                    No. 56, Galle Road<br>
                    Colombo 03, Sri Lanka<br>
                    Email: <a href="mailto:legal@velvetvouge.com">legal@velvetvouge.com</a><br>
                    Phone: +94 71 123 4567</p>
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