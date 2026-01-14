<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle add to cart requests
if (isset($_GET['add_to_cart']) && is_numeric($_GET['add_to_cart'])) {
    $product_id = (int)$_GET['add_to_cart'];
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;
    
    if (array_key_exists($product_id, $_SESSION['cart'])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    
    header("Location: checkout.php");
    exit();
}

// Handle remove from cart requests
if (isset($_GET['remove_from_cart']) && is_numeric($_GET['remove_from_cart'])) {
    $product_id = (int)$_GET['remove_from_cart'];
    
    if (array_key_exists($product_id, $_SESSION['cart'])) {
        unset($_SESSION['cart'][$product_id]);
    }
    
    header("Location: checkout.php");
    exit();
}

// Handle update quantity requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    
    header("Location: checkout.php");
    exit();
}

// Handle checkout submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout'])) {
    // Validate form data
    $required_fields = ['full_name', 'email', 'address', 'city', 'zip', 'country', 'payment_method'];
    $errors = [];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . " is required";
        }
    }
    
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address";
    }
    
    if (empty($_SESSION['cart'])) {
        $errors[] = "Your cart is empty";
    }
    
    // If no errors, process the order
    if (empty($errors)) {
        // Calculate total amount
        $total_amount = 0;
        $product_ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        $stmt = $conn->prepare("SELECT id, price FROM products WHERE id IN ($placeholders)");
        $stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $products = [];
        while ($row = $result->fetch_assoc()) {
            $products[$row['id']] = $row;
            $total_amount += $row['price'] * $_SESSION['cart'][$row['id']];
        }
        
        // Create order
        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
        $stmt->bind_param("id", $user_id, $total_amount);
        $stmt->execute();
        $order_id = $conn->insert_id;
        
        // Add order items
        foreach ($products as $product_id => $product) {
            $quantity = $_SESSION['cart'][$product_id];
            $price = $product['price'];
            
            $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);
            $stmt->execute();
        }
        
        // Clear cart
        $_SESSION['cart'] = [];
        
        // Redirect to thank you page
        header("Location: thank_you.php?order_id=$order_id");
        exit();
    }
}

// Get cart products
$cart_products = [];
$total_amount = 0;

if (!empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $conn->prepare("SELECT p.*, GROUP_CONCAT(c.name SEPARATOR ', ') as categories 
                           FROM products p 
                           LEFT JOIN product_categories pc ON p.id = pc.product_id 
                           LEFT JOIN categories c ON pc.category_id = c.id 
                           WHERE p.id IN ($placeholders) 
                           GROUP BY p.id");
    $stmt->bind_param(str_repeat('i', count($product_ids)), ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $row['quantity'] = $_SESSION['cart'][$row['id']];
        $row['subtotal'] = $row['price'] * $row['quantity'];
        $total_amount += $row['subtotal'];
        $cart_products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Velvet Vogue</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .cart-summary, .checkout-form {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #1a1a2e;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #1a1a2e;
            color: #fff;
        }
        .product-image {
            width: 80px;
            height: auto;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1a1a2e;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #16213e;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .error {
            color: #dc3545;
            margin-bottom: 15px;
        }
        .success {
            color: #28a745;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error">
                <?php foreach ($errors as $error): ?>
                    <p><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="cart-summary">
                <h2>Your Order</h2>
                
                <?php if (empty($cart_products)): ?>
                    <p>Your cart is empty.</p>
                <?php else: ?>
                    <form method="post" action="checkout.php">
                        <table>
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_products as $product): ?>
                                    <tr>
                                        <td>
                                            <?php if ($product['image_path']): ?>
                                                <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
                                            <?php endif; ?>
                                            <strong><?= htmlspecialchars($product['name']) ?></strong><br>
                                            <?= htmlspecialchars($product['categories']) ?>
                                        </td>
                                        <td>$<?= number_format($product['price'], 2) ?></td>
                                        <td>
                                            <input type="number" name="quantity[<?= $product['id'] ?>]" value="<?= $product['quantity'] ?>" min="1" style="width: 60px;">
                                        </td>
                                        <td>$<?= number_format($product['subtotal'], 2) ?></td>
                                        <td>
                                            <a href="checkout.php?remove_from_cart=<?= $product['id'] ?>" class="btn btn-danger">Remove</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="total">
                            Total: $<?= number_format($total_amount, 2) ?>
                        </div>
                        
                        <button type="submit" name="update_cart" class="btn">Update Cart</button>
                    </form>
                <?php endif; ?>
            </div>
            
            <div class="checkout-form">
                <h2>Billing Details</h2>
                <form method="post" action="checkout.php">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" required value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Street Address</label>
                        <textarea id="address" name="address" rows="3" required><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" required value="<?= isset($_POST['city']) ? htmlspecialchars($_POST['city']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="zip">ZIP/Postal Code</label>
                        <input type="text" id="zip" name="zip" required value="<?= isset($_POST['zip']) ? htmlspecialchars($_POST['zip']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="country">Country</label>
                        <select id="country" name="country" required>
                            <option value="">Select Country</option>
                            <option value="SL" <?= (isset($_POST['country']) && $_POST['country'] == 'SL') ? 'selected' : '' ?>>Sri Lanka</option>
                            <option value="US" <?= (isset($_POST['country']) && $_POST['country'] == 'US') ? 'selected' : '' ?>>United States</option>
                            <option value="UK" <?= (isset($_POST['country']) && $_POST['country'] == 'UK') ? 'selected' : '' ?>>United Kingdom</option>
                            <option value="CA" <?= (isset($_POST['country']) && $_POST['country'] == 'CA') ? 'selected' : '' ?>>Canada</option>
                            <!-- Add more countries as needed -->
                        </select>
                    </div>
                    
                    <h2>Payment Method</h2>
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="credit_card" required <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'credit_card') ? 'checked' : '' ?>>
                            Credit Card
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="paypal" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'paypal') ? 'checked' : '' ?>>
                            PayPal
                        </label>
                        <label>
                            <input type="radio" name="payment_method" value="bank_transfer" <?= (isset($_POST['payment_method']) && $_POST['payment_method'] == 'bank_transfer') ? 'checked' : '' ?>>
                            Bank Transfer
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Order Notes (optional)</label>
                        <textarea id="notes" name="notes" rows="3"><?= isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : '' ?></textarea>
                    </div>
                    
                    <button type="submit" name="checkout" class="btn" <?= empty($cart_products) ? 'disabled' : '' ?>>Place Order</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>