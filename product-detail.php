<?php
require_once 'config.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: products.php");
    exit();
}

// Get product details
$product_query = mysqli_query($conn, "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $product_id AND p.status = 'active'");

if (mysqli_num_rows($product_query) == 0) {
    header("Location: products.php");
    exit();
}

$product = mysqli_fetch_assoc($product_query);

// Get related products
$related_query = mysqli_query($conn, "SELECT * FROM products WHERE category_id = {$product['category_id']} AND id != $product_id AND status = 'active' LIMIT 4");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Tech Store</title>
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

    <section class="product-detail">
        <div class="container">
            <div class="product-detail-grid">
                <div class="product-image-large">
                    <?php if ($product['image']): ?>
                        <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <?php else: ?>
                        <div class="no-image-large">No Image</div>
                    <?php endif; ?>
                </div>
                <div class="product-info-detail">
                    <span class="product-category"><?php echo htmlspecialchars($product['category_name']); ?></span>
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="product-price">PKR <?php echo number_format($product['price'], 2); ?></p>
                    <div class="stock-info">
                        <?php if ($product['stock_quantity'] > 0): ?>
                            <span class="in-stock">In Stock (<?php echo $product['stock_quantity']; ?> available)</span>
                        <?php else: ?>
                            <span class="out-of-stock">Out of Stock</span>
                        <?php endif; ?>
                    </div>
                    <div class="product-description">
                        <h3>Description</h3>
                        <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                    </div>
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <div class="add-to-cart-section">
                            <div class="quantity-selector">
                                <label>Quantity:</label>
                                <input type="number" id="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                            </div>
                            <button onclick="addToCart(<?php echo $product['id']; ?>, parseInt(document.getElementById('quantity').value))" class="btn btn-primary btn-large">Add to Cart</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (mysqli_num_rows($related_query) > 0): ?>
                <div class="related-products">
                    <h2>Related Products</h2>
                    <div class="products-grid">
                        <?php while ($related = mysqli_fetch_assoc($related_query)): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php if ($related['image']): ?>
                                        <img src="<?php echo $related['image']; ?>" alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php else: ?>
                                        <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <h3><?php echo htmlspecialchars($related['name']); ?></h3>
                                    <p class="product-price">PKR <?php echo number_format($related['price'], 2); ?></p>
                                    <a href="product-detail.php?id=<?php echo $related['id']; ?>" class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                        <?php endwhile; ?>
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
</body>
</html>