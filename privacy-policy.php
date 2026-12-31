<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - VELVET VOUGE</title>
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
            <h1>Privacy Policy</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </section>

    <!-- Policy Section -->
    <section class="policy-section">
        <div class="container">
            <div class="policy-container">
                <div class="policy-content">
                    <h2>Our Commitment to Your Privacy</h2>
                    <p>At Velvet Vouge, we are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or make a purchase from us.</p>
                    
                    <div class="policy-note">
                        <p><strong>Last Updated:</strong> January 1, 2025</p>
                    </div>
                    
                    <h3>Information We Collect</h3>
                    <p>We may collect the following types of information:</p>
                    <ul>
                        <li><strong>Personal Information:</strong> Name, email address, phone number, shipping/billing address, payment information when you make a purchase or create an account.</li>
                        <li><strong>Device Information:</strong> IP address, browser type, operating system, and other technical details when you interact with our website.</li>
                        <li><strong>Usage Data:</strong> Pages visited, time spent on site, products viewed, and other browsing behavior.</li>
                        <li><strong>Cookies:</strong> We use cookies and similar tracking technologies to enhance your experience and analyze site traffic.</li>
                    </ul>
                    
                    <h3>How We Use Your Information</h3>
                    <p>We use the information we collect for the following purposes:</p>
                    <ul>
                        <li>To process and fulfill your orders</li>
                        <li>To communicate with you about your orders, account, or inquiries</li>
                        <li>To improve our website, products, and services</li>
                        <li>To personalize your shopping experience</li>
                        <li>To prevent fraud and enhance security</li>
                        <li>To comply with legal obligations</li>
                        <li>For marketing purposes (with your consent where required)</li>
                    </ul>
                    
                    <h3>Sharing of Information</h3>
                    <p>We may share your information with third parties in the following circumstances:</p>
                    <ul>
                        <li><strong>Service Providers:</strong> With companies that provide services on our behalf (payment processing, shipping, marketing, etc.)</li>
                        <li><strong>Legal Compliance:</strong> When required by law or to protect our rights</li>
                        <li><strong>Business Transfers:</strong> In connection with a merger, acquisition, or sale of assets</li>
                    </ul>
                    <p>We do not sell your personal information to third parties.</p>
                    
                    <h3>Data Security</h3>
                    <p>We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. This includes encryption, access controls, and secure servers.</p>
                    
                    <h3>Your Rights</h3>
                    <p>Depending on your location, you may have certain rights regarding your personal information:</p>
                    <ul>
                        <li><strong>Access:</strong> Request a copy of the personal data we hold about you</li>
                        <li><strong>Correction:</strong> Request correction of inaccurate or incomplete data</li>
                        <li><strong>Deletion:</strong> Request deletion of your personal data under certain circumstances</li>
                        <li><strong>Restriction:</strong> Request restriction of processing of your data</li>
                        <li><strong>Objection:</strong> Object to certain types of processing</li>
                        <li><strong>Data Portability:</strong> Request transfer of your data to another service provider</li>
                    </ul>
                    <p>To exercise these rights, please contact us using the information below.</p>
                    
                    <h3>Cookies and Tracking Technologies</h3>
                    <p>We use cookies and similar technologies to:</p>
                    <ul>
                        <li>Remember your preferences and login information</li>
                        <li>Analyze site traffic and usage patterns</li>
                        <li>Deliver targeted advertisements</li>
                    </ul>
                    <p>You can control cookies through your browser settings, but disabling cookies may affect certain website features.</p>
                    
                    <h3>Third-Party Links</h3>
                    <p>Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of these external sites.</p>
                    
                    <h3>Children's Privacy</h3>
                    <p>Our website is not intended for children under 16. We do not knowingly collect personal information from children under 16 without parental consent.</p>
                    
                    <h3>Changes to This Policy</h3>
                    <p>We may update this Privacy Policy from time to time. The updated version will be posted on our website with a new "Last Updated" date.</p>
                    
                    <h3>Contact Us</h3>
                    <p>If you have any questions about this Privacy Policy or our data practices, please contact us:</p>
                    <p>Velvet Vouge<br>
                    No. 56, Galle Road<br>
                    Colombo 03, Sri Lanka<br>
                    Email: <a href="mailto:privacy@velvetvouge.com">privacy@velvetvouge.com</a><br>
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