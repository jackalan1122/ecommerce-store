<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get customer details
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $payment_method = $_POST['payment_method'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    // Check if customer exists
    $customer_check = mysqli_query($conn, "SELECT id FROM customers WHERE email = '$email'");
    
    if (mysqli_num_rows($customer_check) > 0) {
        $customer = mysqli_fetch_assoc($customer_check);
        $customer_id = $customer['id'];
    } else {
        // Create new customer
        mysqli_query($conn, "INSERT INTO customers (name, email, phone, address, city) VALUES ('$name', '$email', '$phone', '$address', '$city')");
        $customer_id = mysqli_insert_id($conn);
    }
    
    // Calculate total from cart (stored in session)
    $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
    $total = 0;
    
    foreach ($cart as $product_id => $quantity) {
        $product_query = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
        $product = mysqli_fetch_assoc($product_query);
        $total += $product['price'] * $quantity;
    }
    
    // Create order
    $order_query = "INSERT INTO orders (customer_id, total_amount, payment_method, shipping_address, notes) 
                    VALUES ($customer_id, $total, '$payment_method', '$address, $city', '$notes')";
    
    if (mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);
        
        // Add order items
        foreach ($cart as $product_id => $quantity) {
            $product_query = mysqli_query($conn, "SELECT price FROM products WHERE id = $product_id");
            $product = mysqli_fetch_assoc($product_query);
            $price = $product['price'];
            
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $quantity, $price)");
            
            // Update stock
            mysqli_query($conn, "UPDATE products SET stock_quantity = stock_quantity - $quantity WHERE id = $product_id");
        }
        
        // Clear cart
        unset($_SESSION['cart']);
        
        // Redirect to success page
        $_SESSION['order_id'] = $order_id;
        redirect('order-success.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Tech Store</title>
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
                <a href="cart.php">Cart</a>
            </nav>
        </div>
    </header>

    <section class="product-detail">
        <div class="container">
            <h1 style="text-align: center; margin-bottom: 40px;">Checkout</h1>
            
            <div class="checkout-form">
                <form method="POST">
                    <h3>Customer Information</h3>
                    
                    <div class="form-group">
                        <label>Full Name *</label>
                        <input type="text" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="text" name="phone" required>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Shipping Information</h3>
                    
                    <div class="form-group">
                        <label>Address *</label>
                        <textarea name="address" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" required>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Payment Method</h3>
                    
                    <div class="form-group">
                        <label>
                            <input type="radio" name="payment_method" value="bank_transfer" required> Bank Transfer
                        </label>
                        <label style="margin-top: 10px;">
                            <input type="radio" name="payment_method" value="cod" required> Cash on Delivery
                        </label>
                    </div>
                    
                    <div class="form-group">
                        <label>Order Notes (Optional)</label>
                        <textarea name="notes" rows="3"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px;">Place Order</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Tech Store. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>