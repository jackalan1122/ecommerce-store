<?php
require_once 'config.php';

// Sync localStorage cart to session if available
if (!isset($_SESSION['cart']) && isset($_POST['cart_data'])) {
    $_SESSION['cart'] = json_decode($_POST['cart_data'], true);
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$cart_items = [];
$total = 0;

if (!empty($cart)) {
    $product_ids = array_keys($cart);
    $ids_string = implode(',', $product_ids);
    $products_query = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids_string) AND status = 'active'");

    while ($product = mysqli_fetch_assoc($products_query)) {
        $quantity = $cart[$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;

        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal,
            'image' => $product['image'],
            'stock' => $product['stock_quantity']
        ];
    }
}

// Handle quantity updates
if (isset($_POST['update_quantity'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$product_id]);
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: cart.php");
    exit();
}

// Handle item removal
if (isset($_GET['remove'])) {
    $product_id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Tech Store</title>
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
                <a href="cart.php" class="active">Cart <span id="cart-count">(<?php echo count($cart_items); ?>)</span></a>
            </nav>
        </div>
    </header>

    <section class="cart-section">
        <div class="container">
            <h1>Shopping Cart</h1>

            <?php if (empty($cart_items)): ?>
                <div class="empty-cart">
                    <h2>Your cart is empty</h2>
                    <p>Add some products to get started!</p>
                    <a href="products.php" class="btn btn-primary">Browse Products</a>
                </div>
            <?php else: ?>
                <div class="cart-content">
                    <div class="cart-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item">
                                <div class="item-image">
                                    <?php if ($item['image']): ?>
                                        <img src="<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </div>
                                <div class="item-details">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p class="item-price">PKR <?php echo number_format($item['price'], 2); ?> each</p>
                                </div>
                                <div class="item-quantity">
                                    <form method="POST" class="quantity-form">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['stock']; ?>" onchange="this.form.submit()">
                                        <input type="hidden" name="update_quantity" value="1">
                                    </form>
                                </div>
                                <div class="item-subtotal">
                                    <p>PKR <?php echo number_format($item['subtotal'], 2); ?></p>
                                </div>
                                <div class="item-actions">
                                    <a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn-remove" onclick="return confirm('Remove this item?')">Remove</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="cart-summary">
                        <div class="summary-content">
                            <h3>Cart Summary</h3>
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span>PKR <?php echo number_format($total, 2); ?></span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span>Free</span>
                            </div>
                            <div class="summary-row total">
                                <span>Total:</span>
                                <span>PKR <?php echo number_format($total, 2); ?></span>
                            </div>
                            <a href="checkout.php" class="btn btn-primary btn-large">Proceed to Checkout</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 Tech Store. All rights reserved.</p>
        </div>
    </footer>

    <script src="assets/cart.js"></script>
    <script>
        // Sync session cart with localStorage
        const sessionCart = <?php echo json_encode($cart); ?>;
        if (Object.keys(sessionCart).length > 0) {
            localStorage.setItem('cart', JSON.stringify(sessionCart));
        }
    </script>
</body>
</html>