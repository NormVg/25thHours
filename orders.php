<?php
session_start();

$orders = json_decode(file_get_contents('db/orders.json'), true);
$orders = array_reverse($orders);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History - Fashion Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav class="container">
            <div class="logo">🌸 Fashion Store</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="orders.php">Orders</a></li>
            </ul>
            <a href="cart.php" class="cart-icon">🛒 <span class="cart-count">0</span></a>
        </nav>
    </header>

    <section class="container">
        <h1 style="text-align: center; margin: 40px 0; font-size: 36px; color: #5a4a4a;">Order History</h1>
        
        <?php if (empty($orders)): ?>
            <div class="empty-orders">
                <h2>No orders yet</h2>
                <p>Start shopping to see your orders here!</p>
                <a href="shop.php" class="btn">Start Shopping</a>
            </div>
        <?php else: ?>
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                <div class="order-item">
                    <div class="order-header">
                        <div class="order-id">Order #<?php echo htmlspecialchars($order['id']); ?></div>
                        <div class="order-date"><?php echo date('M j, Y g:i A', strtotime($order['date'])); ?></div>
                    </div>
                    <div class="order-total">Total: $<?php echo number_format($order['total'], 2); ?></div>
                    <div class="order-items">
                        <?php foreach ($order['items'] as $item): ?>
                        <div class="order-item-detail">
                            <span><?php echo htmlspecialchars($item['product']['name']); ?> x<?php echo $item['quantity']; ?></span>
                            <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-top: 10px; padding: 8px 12px; background-color: #ffb3d1; color: white; border-radius: 15px; display: inline-block; font-size: 12px;">
                        Status: <?php echo ucfirst(htmlspecialchars($order['status'])); ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Fashion Store. Made with 💕</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
