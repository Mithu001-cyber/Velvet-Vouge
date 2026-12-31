<?php
session_start();

$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");

// Initialize error messages
$register_error = '';
$login_error = '';
$admin_login_error = '';

// Handle User Registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['register'])) {
    $full_name = $conn->real_escape_string(trim($_POST['register-name']));
    $email = $conn->real_escape_string(trim($_POST['register-email']));
    $password = $conn->real_escape_string(trim($_POST['register-password']));
    
    // Basic validation
    if (empty($full_name) || empty($email) || empty($password)) {
        $register_error = "All fields are required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $register_error = "Invalid email format";
    } elseif (strlen($password) < 6) {
        $register_error = "Password must be at least 6 characters";
    } else {
        // Check if email already exists
        $check_email = $conn->query("SELECT id FROM users WHERE email = '$email'");
        
        if ($check_email->num_rows > 0) {
            $register_error = "Email already registered";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert new user
            $insert = $conn->query("INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$hashed_password')");
            
            if ($insert) {
                // Set session variables for auto-login
                $_SESSION['user_id'] = $conn->insert_id;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = $full_name;
                
                // Set success message
                $_SESSION['success_message'] = "Account created successfully! You are now logged in.";
                
                // Redirect will be handled by JavaScript to allow showing the popup
            } else {
                $register_error = "Registration failed. Please try again.";
            }
        }
    }
}

// Handle User Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $conn->real_escape_string(trim($_POST['login-email']));
    $password = $conn->real_escape_string(trim($_POST['login-password']));
    
    if (empty($email) || empty($password)) {
        $login_error = "Email and password are required";
    } else {
        // Get user from database
        $result = $conn->query("SELECT id, full_name, email, password FROM users WHERE email = '$email' LIMIT 1");
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                
                // Redirect to homepage or previous page
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
                header("Location: $redirect");
                exit();
            } else {
                $login_error = "Invalid email or password";
            }
        } else {
            $login_error = "Invalid email or password";
        }
    }
}

// Handle Admin Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin-login'])) {
    $username = $conn->real_escape_string($_POST['admin-username']);
    $password = $conn->real_escape_string($_POST['admin-password']);
    
    $result = $conn->query("SELECT id, password FROM admin_users WHERE username = '$username' LIMIT 1");
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify password (plain text in this example)
        if ($password === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $conn->close();
            header("Location: admin_dashboard.php");
            exit();
        } else {
            $admin_login_error = "Invalid credentials";
        }
    } else {
        $admin_login_error = "Invalid credentials";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET VOUGE - Login & Register</title>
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
        .cart-icon {
            position: relative;
            margin-left: 20px;
        }
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #0066cc;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        /* Auth Header */
        .auth-header {
            background-image: url('/Velvet/uploads/Account.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 40px;
            position: relative;
            color: white;
        }
        .auth-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
        }
        .auth-header .container {
            position: relative;
            z-index: 1;
        }
        .auth-header h1 {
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

        /* Auth Container */
        .auth-container {
            max-width: 500px;
            margin: 0 auto;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding: 30px;
            margin-bottom: 60px;
        }

        /* Tabs */
        .auth-tabs {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
        }
        .tab {
            flex: 1;
            text-align: center;
            padding: 15px;
            color: #666;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        .tab.active {
            color: #0066cc;
        }
        .tab.active:after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: #0066cc;
        }
        .tab:hover {
            color: #0066cc;
        }

        /* Auth Forms */
        .auth-form {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        .auth-form.active {
            display: block;
        }
        .auth-form h2 {
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: 8px;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-group input:focus {
            border-color: #0066cc;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }
        .auth-btn {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #0066cc;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-size: 1rem;
            margin-top: 10px;
        }
        .auth-btn:hover {
            background-color: #004a99;
        }
        .form-footer {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .form-footer a {
            color: #0066cc;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .form-footer a:hover {
            text-decoration: underline;
            color: #004a99;
        }

        /* Error Message */
        .error-message {
            color: #d90429;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            padding: 10px;
            background-color: rgba(217, 4, 41, 0.1);
            border-radius: 6px;
            border-left: 4px solid #d90429;
        }

        /* Success Message */
        .success-message {
            color: #28a745;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 500;
            padding: 10px;
            background-color:  rgba(40, 167, 69, 0.12);
            border-radius: 6px;
            border-left: 4px solid #28a745;
        }

        /* Password Requirements */
        .password-requirements {
            font-size: 0.8rem;
            color: #666;
            margin-top: 5px;
        }

        /* Modal Styles */
        .modal {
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
            color: #0066cc;
        }
        .modal-buttons {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        .modal-btn {
            padding: 12px;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .user-btn {
            background-color: #0066cc;
            color: white;
        }
        .user-btn:hover {
            background-color: #004a99;
        }
        .admin-btn {
            background-color: #333;
            color: white;
        }
        .admin-btn:hover {
            background-color: #111;
        }
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            color: #aaa;
            cursor: pointer;
        }
        .close-modal:hover {
            color: #333;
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
            margin-bottom: static;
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

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
            .auth-header h1 {
                font-size: 2rem;
            }
            .auth-container {
                padding: 20px;
            }
            .modal-content {
                width: 95%;
                padding: 20px;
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
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count">0</span>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="nav-icon active" onclick="openModal()">
                            <i class="fas fa-user"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Auth Header -->
    <section class="auth-header">
        <div class="container">
            <h1>Login or Register</h1>
            <ul class="breadcrumb">
                <li><a href="index.php">Home</a></li>
                <li>Account</li>
            </ul>
        </div>
    </section>

    <!-- Auth Content -->
    <section class="container">
        <div class="auth-container" id="user-auth-container">
            <div class="auth-tabs">
                <div class="tab active" onclick="showForm('login')">Login</div>
                <div class="tab" onclick="showForm('register')">Register</div>
            </div>
            
            <!-- Login Form -->
            <div id="login" class="auth-form active">
                <h2>Login to Your Account</h2>
                <?php if (!empty($login_error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="login-email">Email</label>
                        <input type="email" id="login-email" name="login-email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="login-password">Password</label>
                        <input type="password" id="login-password" name="login-password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" name="login" class="auth-btn">Login</button>
                    <div class="form-footer">
                        <p><a href="#">Forgot your password?</a></p>
                    </div>
                </form>
            </div>
            
            <!-- Registration Form -->
            <div id="register" class="auth-form">
                <h2>Create an Account</h2>
                <?php if (!empty($register_error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($register_error); ?></div>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="register-name">Full Name</label>
                        <input type="text" id="register-name" name="register-name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label for="register-email">Email</label>
                        <input type="email" id="register-email" name="register-email" placeholder="Enter your email" required>
                    </div>
                    <div class="form-group">
                        <label for="register-password">Password</label>
                        <input type="password" id="register-password" name="register-password" placeholder="Create a password (min 6 characters)" required>
                        <div class="password-requirements">Password must be at least 6 characters</div>
                    </div>
                    <button type="submitseys="r" submit" name="register" class="auth-btn">Register</button>
                    <div class="form-footer">
                        <p>Already have an account? <a href="#" onclick="showForm('login')">Login here</a></p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Admin Login -->
        <div class="auth-container" id="admin-auth-container" style="display: none;">
            <div class="auth-tabs">
                <div class="tab active">Admin Login</div>
            </div>
            <div id="admin-login" class="auth-form active">
                <h2>Admin Login</h2>
                <?php if (!empty($admin_login_error)): ?>
                    <div class="error-message"><?php echo htmlspecialchars($admin_login_error); ?></div>
                <?php endif; ?>
                <form method="post">
                    <div class="form-group">
                        <label for="admin-username">Username</label>
                        <input type="text" id="admin-username" name="admin-username" placeholder="Enter admin username" required>
                    </div>
                    <div class="form-group">
                        <label for="admin-password">Password</label>
                        <input type="password" id="admin-password" name="admin-password" placeholder="Enter your password" required>
                    </div>
                    <button type="submit" class="auth-btn" name="admin-login">Login as Admin</button>
                    <div class="form-footer">
                        <p><a href="#" onclick="switchToUser()">Back to User Login</a></p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Account Type Modal -->
    <div class="modal" id="accountModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h2 class="modal-title">Select Account Type</h2>
            <p>Please choose whether you want to access as a user or administrator.</p>
            <div class="modal-buttons">
                <button class="modal-btn user-btn" onclick="selectUser()">
                    <i class="fas fa-user"></i> User Account
                </button>
                <button class="modal-btn admin-btn" onclick="selectAdmin()">
                    <i class="fas fa-lock"></i> Admin Login
                </button>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeSuccessModal()">&times;</span>
            <h2 class="modal-title">Success</h2>
            <p class="success-message"><?php echo isset($_SESSION['success_message']) ? htmlspecialchars($_SESSION['success_message']) : ''; ?></p>
            <button class="modal-btn user-btn" onclick="closeSuccessModal()">OK</button>
        </div>
    </div>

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
        // Show/hide forms
        function showForm(formId) {
            document.querySelectorAll('.auth-form').forEach(form => form.classList.remove('active'));
            document.querySelectorAll('.tab').forEach(tab => tab.classList.remove('active'));
            document.getElementById(formId).classList.add('active');
            document.querySelector(`.tab[onclick="showForm('${formId}')"]`).classList.add('active');
        }

        // Account Type Modal functions
        function openModal() {
            document.getElementById('accountModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('accountModal').style.display = 'none';
        }

        function selectUser() {
            document.getElementById('user-auth-container').style.display = 'block';
            document.getElementById('admin-auth-container').style.display = 'none';
            closeModal();
            showForm('login');
        }

        function selectAdmin() {
            document.getElementById('user-auth-container').style.display = 'none';
            document.getElementById('admin-auth-container').style.display = 'block';
            closeModal();
        }

        function switchToUser() {
            document.getElementById('user-auth-container').style.display = 'block';
            document.getElementById('admin-auth-container').style.display = 'none';
            showForm('login');
        }

        // Success Modal functions
        function showSuccessModal() {
            document.getElementById('successModal').style.display = 'flex';
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
            // Redirect to homepage or previous page after closing
            const redirect = '<?php echo isset($_GET['redirect']) ? htmlspecialchars($_GET['redirect']) : 'index.php'; ?>';
            window.location.href = redirect;
        }

        // Check for success message on page load
        window.onload = function() {
            // Check for success message
            <?php if (isset($_SESSION['success_message'])): ?>
                showSuccessModal();
                // Clear success message after displaying
                <?php unset($_SESSION['success_message']); ?>
            <?php else: ?>
                // Check if we came from a direct link to admin login
                const urlParams = new URLSearchParams(window.location.search);
                if (urlParams.get('admin') === 'true') {
                    selectAdmin();
                } else {
                    // Otherwise show account type modal if no auth type is selected
                    const authType = localStorage.getItem('authType');
                    if (!authType) {
                        openModal();
                    } else if (authType === 'admin') {
                        selectAdmin();
                    }
                }
            <?php endif; ?>
        };
    </script>
</body>
</html>
<?php
$conn->close();
?>