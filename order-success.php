<?php
require_once 'config.php';

if (!isset($_SESSION['order_id'])) {
    redirect('index.php');
}

$order_id = $_SESSION['order_id'];
unset($_SESSION['order_id']);

// Get order details
$order_query = mysqli_query($conn, "SELECT o.*, c.name as customer_name, c.email FROM orders o JOIN customers c ON o.customer_id = c.id WHERE o.id = $order_id");
$order = mysqli_fetch_assoc($order_query);

// Get order items
$items_query = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - Tech Store</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <div class="logo">
                <h1>Tech Store</h1>
            </div>
            <nav class="main-nav">
                <a href="index.php">Home</a>
                <a href="products.php">Products</a>
                <a href="cart.php">Cart <span id="cart-count">(0)</span></a>
            </nav>
        </div>
    </header>

    <section class="order-success">
        <div class="container">
            <div class="success-message">
                <h1>Order Placed Successfully!</h1>
                <p>Thank you for your purchase. Your order has been received and is being processed.</p>
            </div>

            <div class="order-details">
                <h2>Order Details</h2>
                <div class="order-info">
                    <div class="info-row">
                        <span>Order ID:</span>
                        <span>#<?php echo $order['id']; ?></span>
                    </div>
                    <div class="info-row">
                        <span>Customer:</span>
                        <span><?php echo htmlspecialchars($order['customer_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Email:</span>
                        <span><?php echo htmlspecialchars($order['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Total Amount:</span>
                        <span>PKR <?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Payment Method:</span>
                        <span><?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Order Status:</span>
                        <span><?php echo ucfirst($order['order_status']); ?></span>
                    </div>
                    <div class="info-row">
                        <span>Order Date:</span>
                        <span><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                </div>

                <h3>Items Ordered</h3>
                <div class="order-items">
                    <?php while ($item = mysqli_fetch_assoc($items_query)): ?>
                        <div class="order-item">
                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                            <span>Qty: <?php echo $item['quantity']; ?></span>
                            <span>PKR <?php echo number_format($item['price'], 2); ?> each</span>
                            <span>Total: PKR <?php echo number_format($item['quantity'] * $item['price'], 2); ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <div class="next-steps">
                <p>You will receive an email confirmation shortly. If you have any questions, please contact our support team.</p>
                <a href="products.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Tech Store. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/cart.js"></script>
</body>
</html>