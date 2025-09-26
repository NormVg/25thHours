<?php
session_start();

$order_id = isset($_SESSION['order_id']) ? $_SESSION['order_id'] : null;

if (!$order_id) {
    header('Location: index.php');
    exit;
}

$orders = json_decode(file_get_contents('db/orders.json'), true);
$order = null;

foreach ($orders as $o) {
    if ($o['id'] === $order_id) {
        $order = $o;
        break;
    }
}

if (!$order) {
    header('Location: index.php');
    exit;
}

unset($_SESSION['order_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Fashion Store</title>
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
        <div style="text-align: center; padding: 60px 20px;">
            <div style="font-size: 80px; margin-bottom: 20px;">🎉</div>
            <h1 style="font-size: 36px; color: #5a4a4a; margin-bottom: 20px;">Order Confirmed!</h1>
            <p style="font-size: 20px; color: #666; margin-bottom: 30px;">Thank you for your purchase!</p>
            
            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 5px 15px rgba(255, 182, 193, 0.2); max-width: 600px; margin: 0 auto;">
                <h2 style="color: #ff6b9d; margin-bottom: 20px;">Order Details</h2>
                <div style="text-align: left;">
                    <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order['id']); ?></p>
                    <p><strong>Date:</strong> <?php echo date('M j, Y g:i A', strtotime($order['date'])); ?></p>
                    <p><strong>Total:</strong> $<?php echo number_format($order['total'], 2); ?></p>
                </div>
                
                <h3 style="color: #5a4a4a; margin: 20px 0 10px 0;">Items Ordered:</h3>
                <div style="text-align: left;">
                    <?php foreach ($order['items'] as $item): ?>
                    <div style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #f0f0f0;">
                        <span><?php echo htmlspecialchars($item['product']['name']); ?> x<?php echo $item['quantity']; ?></span>
                        <span>$<?php echo number_format($item['subtotal'], 2); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <h3 style="color: #5a4a4a; margin: 20px 0 10px 0;">Shipping Address:</h3>
                <div style="text-align: left; background-color: #f8f9fa; padding: 15px; border-radius: 10px;">
                    <p><?php echo htmlspecialchars($order['customer']['name']); ?></p>
                    <p><?php echo htmlspecialchars($order['customer']['address']); ?></p>
                    <p><?php echo htmlspecialchars($order['customer']['city']); ?>, <?php echo htmlspecialchars($order['customer']['zip']); ?></p>
                    <p><?php echo htmlspecialchars($order['customer']['email']); ?></p>
                    <p><?php echo htmlspecialchars($order['customer']['phone']); ?></p>
                </div>
            </div>
            
            <div style="margin-top: 30px;">
                <a href="shop.php" class="btn">Continue Shopping</a>
                <a href="orders.php" class="btn btn-secondary">View All Orders</a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2025 Fashion Store. Made with 💕</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
