<?php
$servername = "localhost"; // or your server IP
$username = "root";        // your DB username
$password = "";            // your DB password
$database = "velvet_vouge_admin"; // your DB name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
//echo "Connected successfully";

session_start();
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOGUE - About Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles (same as homepage) */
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
        
        /* Header (same as homepage) */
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
        
        /* About Page Specific Styles */
        .about-header {
            background-image: url('/Velvet/uploads/About.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            color: white;
        }
        .about-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .about-header .container {
            position: relative;
            z-index: 1;
        }
        .about-header h1 {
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
        
        /* About Content */
        .about-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
            margin-bottom: 50px;
        }
        .about-image {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        .about-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        .about-content h2 {
            font-size: 2rem;
            color: #333;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 15px;
        }
        .about-content h2:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background-color: #d90429;
        }
        .about-content p {
            margin-bottom: 20px;
            color: #666;
            line-height: 1.8;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #d90429;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #b0031e;
        }
        
        /* Our Team */
        .team-section {
            margin-bottom: 60px;
        }
        .section-title {
            text-align: center;
            margin-bottom: 40px;
            font-size: 2rem;
            color: #333;
        }
        .section-title:after {
            content: '';
            display: block;
            width: 60px;
            height: 3px;
            background-color: #d90429;
            margin: 15px auto 0;
        }
        .team-members {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .team-member {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .team-member:hover {
            transform: translateY(-10px);
        }
        .member-image {
            height: 300px;
            overflow: hidden;
        }
        .member-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .team-member:hover .member-image img {
            transform: scale(1.05);
        }
        .member-info {
            padding: 20px;
        }
        .member-info h3 {
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        .member-info p {
            color: #d90429;
            margin-bottom: 15px;
            font-weight: 500;
        }
        .social-links {
            display: flex;
            justify-content: center;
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
            color: white;
        }
        
        /* Our Values */
        .values-section {
            margin-bottom: 60px;
        }
        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .value-card {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .value-card:hover {
            transform: translateY(-5px);
        }
        .value-icon {
            font-size: 2.5rem;
            color: #d90429;
            margin-bottom: 20px;
        }
        .value-card h3 {
            margin-bottom: 15px;
            font-size: 1.3rem;
        }
        .value-card p {
            color: #666;
            line-height: 1.7;
        }
        
        /* Footer (same as homepage) */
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
        .social-links-footer {
            display: flex;
            gap: 15px;
        }
        .social-links-footer a {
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
        .social-links-footer a:hover {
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
            .about-section {
                grid-template-columns: 1fr;
            }
            .about-image {
                order: -1;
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
                    <li><a href="about.php" class="active">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count">0</span>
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

    <!-- About Header -->
    <section class="about-header">
        <div class="container">
            <h1>About Us</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
            </ul>
        </div>
    </section>

    <!-- About Content -->
    <section class="container">
        <div class="about-section">
            <div class="about-content">
                <h2>Our Story</h2>
                <p>Founded in 2025 by John Finlo, Velvet Vogue began as a small boutique with a big vision: to redefine fashion with timeless elegance and contemporary style. What started as a single store has now blossomed into a beloved brand known for its quality craftsmanship and unique designs.</p>
                <p>At Velvet Vogue, we believe that fashion should be an expression of individuality. Our collections are carefully curated to offer trendy casualwear and formal wear that allows young adults to express their identity through their style.</p>
                <p>We're committed to sustainable practices and ethical sourcing, ensuring that our beautiful clothes don't come at the expense of our planet or the people who make them.</p>
                <a href="shop.php" class="btn">Shop Our Collection</a>
            </div>
            <div class="about-image">
                <img src="System Images/Index img/Velvet Vouge Logo.jpg" alt="Our Story">
            </div>
        </div>

        <!-- Our Team -->
        <div class="team-section">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team-members">
                <div class="team-member">
                    <div class="member-image">
                        <img src="System Images/About img/Chris Hemsworth.jpg" alt="John Finlo">
                    </div>
                    <div class="member-info">
                        <h3>John Finlo</h3>
                        <p>Founder & CEO</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="System Images/About img/Ana armas.jpg" alt="Ana de Armas">
                    </div>
                    <div class="member-info">
                        <h3>Ana de Armas</h3>
                        <p>Creative Director</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="System Images/About img/Dakota Johnson .jpg" alt="Dakota Johnson">
                    </div>
                    <div class="member-info">
                        <h3>Dakota Johnson</h3>
                        <p>Head of Design</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-member">
                    <div class="member-image">
                        <img src="System Images/About img/scarlett-johansson.jpg" alt="Scarlett Johansson">
                    </div>
                    <div class="member-info">
                        <h3>Scarlett Johansson</h3>
                        <p>Marketing Director</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Our Values -->
        <div class="values-section">
            <h2 class="section-title">Our Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Quality Craftsmanship</h3>
                    <p>We take pride in the quality of our garments, using only the finest materials and paying attention to every detail in our craftsmanship.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>We're committed to sustainable practices, from sourcing eco-friendly materials to minimizing waste in our production processes.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Customer Satisfaction</h3>
                    <p>Your satisfaction is our priority. We strive to provide exceptional service and products that exceed your expectations.</p>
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