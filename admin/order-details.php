<?php
require_once '../config.php';

if (!isAdminLoggedIn() || !isset($_GET['id'])) {
    exit('Unauthorized');
}

$order_id = (int)$_GET['id'];

// Get order details
$order_query = mysqli_query($conn, "SELECT o.*, c.name as customer_name, c.email, c.phone, c.address, c.city FROM orders o JOIN customers c ON o.customer_id = c.id WHERE o.id = $order_id");
$order = mysqli_fetch_assoc($order_query);

// Get order items
$items_query = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id");
?>

<div class="order-details">
    <div class="order-header">
        <h3>Order #<?php echo $order['id']; ?></h3>
        <span class="order-date"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></span>
    </div>

    <div class="customer-info">
        <h4>Customer Information</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
        <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
        <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address'] . ', ' . $order['city']); ?></p>
    </div>

    <div class="order-info">
        <h4>Order Information</h4>
        <p><strong>Status:</strong> <?php echo ucfirst($order['order_status']); ?></p>
        <p><strong>Payment Method:</strong> <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?></p>
        <p><strong>Shipping Address:</strong> <?php echo htmlspecialchars($order['shipping_address']); ?></p>
        <?php if ($order['notes']): ?>
            <p><strong>Notes:</strong> <?php echo htmlspecialchars($order['notes']); ?></p>
        <?php endif; ?>
    </div>

    <div class="order-items">
        <h4>Items</h4>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($item = mysqli_fetch_assoc($items_query)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>PKR <?php echo number_format($item['price'], 2); ?></td>
                        <td>PKR <?php echo number_format($item['quantity'] * $item['price'], 2); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total Amount:</strong></td>
                    <td><strong>PKR <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<style>
    .order-details {
        max-width: 100%;
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #ddd;
    }

    .order-header h3 {
        margin: 0;
    }

    .order-date {
        color: #666;
        font-size: 14px;
    }

    .customer-info, .order-info, .order-items {
        margin-bottom: 20px;
    }

    .customer-info h4, .order-info h4, .order-items h4 {
        margin-bottom: 10px;
        color: #333;
    }

    .customer-info p, .order-info p {
        margin: 5px 0;
    }

    .order-items table {
        width: 100%;
        border-collapse: collapse;
    }

    .order-items th, .order-items td {
        padding: 8px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    .order-items th {
        background: #f5f5f5;
        font-weight: 600;
    }

    .order-items tfoot td {
        border-top: 2px solid #333;
        font-weight: 600;
    }
</style>