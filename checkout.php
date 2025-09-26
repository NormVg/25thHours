<?php
session_start();

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$products = json_decode(file_get_contents('db/products.json'), true);
$cart_items = [];
$total = 0;

foreach ($cart as $product_id => $quantity) {
    foreach ($products as $product) {
        if ($product['id'] == $product_id) {
            $cart_items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product['price'] * $quantity
            ];
            $total += $product['price'] * $quantity;
            break;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    
    $order_id = 'ORD' . date('Ymd') . rand(1000, 9999);
    
    $order = [
        'id' => $order_id,
        'customer' => [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'zip' => $zip
        ],
        'items' => $cart_items,
        'total' => $total,
        'date' => date('Y-m-d H:i:s'),
        'status' => 'pending'
    ];
    
    $orders = json_decode(file_get_contents('db/orders.json'), true);
    $orders[] = $order;
    file_put_contents('db/orders.json', json_encode($orders, JSON_PRETTY_PRINT));
    
    $_SESSION['cart'] = [];
    $_SESSION['order_id'] = $order_id;
    
    header('Location: order_confirmation.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Fashion Store</title>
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
            <a href="cart.php" class="cart-icon">🛒 <span class="cart-count"><?php echo array_sum($cart); ?></span></a>
        </nav>
    </header>

    <section class="container">
        <h1 style="text-align: center; margin: 40px 0; font-size: 36px; color: #5a4a4a;">Checkout</h1>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <div>
                <h2 style="margin-bottom: 20px; color: #5a4a4a;">Order Summary</h2>
                <div class="cart-table">
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['product']['name']); ?></td>
                                <td><?php echo $item['quantity']; ?></td>
                                <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="cart-total">
                    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
                </div>
            </div>
            
            <div>
                <h2 style="margin-bottom: 20px; color: #5a4a4a;">Shipping Information</h2>
                <form method="POST" id="checkout-form" class="checkout-form">
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Street Address *</label>
                        <textarea id="address" name="address" rows="3" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="zip">ZIP Code *</label>
                        <input type="text" id="zip" name="zip" required>
                    </div>
                    
                    <button type="submit" class="btn">Place Order</button>
                </form>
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
