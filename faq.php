<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs - VELVET VOUGE</title>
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

        /* FAQ Section */
        .faq-section {
            padding: 80px 0;
        }
        .faq-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .faq-item {
            margin-bottom: 20px;
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
        }
        .faq-question {
            padding: 20px;
            background-color: #f9f9f9;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .faq-question:hover {
            background-color: #f0f0f0;
        }
        .faq-question i {
            transition: transform 0.3s ease;
        }
        .faq-answer {
            padding: 0 20px;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }
        .faq-item.active .faq-question {
            background-color: #d90429;
            color: white;
        }
        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }
        .faq-item.active .faq-answer {
            max-height: 500px;
            padding: 20px;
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
            <h1>Frequently Asked Questions</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">FAQs</a></li>
            </ul>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What payment methods do you accept?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We accept all major credit and debit cards (Visa, MasterCard, American Express), PayPal, and bank transfers. All payments are processed securely through our encrypted payment gateway.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How long does shipping take?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Standard shipping typically takes 3-5 business days within Sri Lanka. For international orders, delivery times vary between 7-14 business days depending on the destination. Expedited shipping options are available at checkout.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer international shipping?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes, we ship worldwide! Shipping costs and delivery times vary by country. You'll see the exact shipping costs at checkout before you complete your purchase.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What is your return policy?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We offer a 14-day return policy for unworn, unwashed items with original tags attached. Please see our full Return Policy page for detailed instructions on how to initiate a return.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I track my order?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Once your order has shipped, you'll receive a confirmation email with a tracking number and link to track your package. You can also track your order by logging into your account on our website.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>What if I receive a damaged item?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>If you receive a damaged item, please contact our customer service team within 48 hours of delivery with photos of the damaged item and packaging. We'll arrange for a replacement or refund immediately.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>How do I know what size to order?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Each product page includes detailed size charts with measurements in both inches and centimeters. We recommend measuring yourself and comparing with our size chart for the best fit. If you're between sizes, we suggest sizing up.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Do you offer gift wrapping?</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We offer premium gift wrapping services for an additional charge. You can select this option at checkout and include a personalized gift message if desired.</p>
                    </div>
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

    <script>
        // FAQ toggle functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const item = question.parentElement;
                item.classList.toggle('active');
                
                // Close other open items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('active')) {
                        otherItem.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>