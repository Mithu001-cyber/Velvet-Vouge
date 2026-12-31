<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "velvet_vouge_admin");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if order_id is provided
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['order_id'];

// Get order details
$order_stmt = $conn->prepare("SELECT o.*, u.full_name, u.email FROM orders o 
                             LEFT JOIN users u ON o.user_id = u.id 
                             WHERE o.id = ?");
$order_stmt->bind_param("i", $order_id);
$order_stmt->execute();
$order_result = $order_stmt->get_result();

if ($order_result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$order = $order_result->fetch_assoc();

// Get order items
$items_stmt = $conn->prepare("SELECT oi.*, p.name, p.image_path 
                             FROM order_items oi 
                             JOIN products p ON oi.product_id = p.id 
                             WHERE oi.order_id = ?");
$items_stmt->bind_param("i", $order_id);
$items_stmt->execute();
$items_result = $items_stmt->get_result();
$order_items = $items_result->fetch_all(MYSQLI_ASSOC);

// Calculate total (in case it's needed for display)
$total_amount = 0;
foreach ($order_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Velvet Vogue</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0066cc;
            text-align: center;
            margin-bottom: 30px;
        }
        .success-icon {
            text-align: center;
            font-size: 60px;
            color: #28a745;
            margin: 20px 0;
        }
        .order-summary {
            margin: 30px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        .detail-group h3 {
            color: #0066cc;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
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
            background-color: #0066cc;
            color: #fff;
        }
        .product-image {
            width: 60px;
            height: auto;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
            margin-top: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0066cc;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .btn:hover {
            background-color: #004a99;
        }
        .order-status {
            padding: 8px 15px;
            background-color: #ffc107;
            color: #000;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
            text-transform: capitalize;
        }
        .status-pending {
            background-color: #ffc107;
        }
        .status-processing {
            background-color: #17a2b8;
            color: white;
        }
        .status-shipped {
            background-color: #007bff;
            color: white;
        }
        .status-delivered {
            background-color: #28a745;
            color: white;
        }
        .status-cancelled {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✓</div>
        <h1>Thank You for Your Order!</h1>
        
        <p style="text-align: center;">Your order has been received and is being processed. We've sent a confirmation email to <strong><?= htmlspecialchars($order['email']) ?></strong>.</p>
        
        <div class="order-summary">
            <h2>Order Summary</h2>
            
            <div class="order-details">
                <div class="detail-group">
                    <h3>Order Information</h3>
                    <p><strong>Order Number:</strong> #<?= $order['id'] ?></p>
                    <p><strong>Date:</strong> <?= date('F j, Y', strtotime($order['created_at'])) ?></p>
                    <p><strong>Status:</strong> <span class="order-status status-<?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span></p>
                </div>
                
                <div class="detail-group">
                    <h3>Customer Information</h3>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['full_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['email']) ?></p>
                </div>
            </div>
            
            <h3>Order Items</h3>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td>
                                <?php if ($item['image_path']): ?>
                                    <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="product-image">
                                <?php endif; ?>
                                <?= htmlspecialchars($item['name']) ?>
                            </td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>$<?= number_format($item['price'] * $item['quantity'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                <p><strong>Total:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
            </div>
        </div>
        
        <div style="text-align: center;">
            <p>We'll send you shipping confirmation when your order is on its way!</p>
            <a href="index.php" class="btn">Continue Shopping</a>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>