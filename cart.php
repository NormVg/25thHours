<?php
session_start();

$products = json_decode(file_get_contents('db/products.json'), true);
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Fashion Store</title>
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
        <h1 style="text-align: center; margin: 40px 0; font-size: 36px; color: #5a4a4a;">Shopping Cart</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <h2>Your cart is empty</h2>
                <p>Add some beautiful items to get started!</p>
                <a href="shop.php" class="btn">Start Shopping</a>
            </div>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 15px;">
                                <div class="product-image" style="width: 60px; height: 60px; margin: 0;">
                                    <img src="images/<?php echo htmlspecialchars($item['product']['image']); ?>" alt="<?php echo htmlspecialchars($item['product']['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                                </div>
                                <div>
                                    <h4><?php echo htmlspecialchars($item['product']['name']); ?></h4>
                                    <p style="color: #666; font-size: 14px;"><?php echo ucfirst(htmlspecialchars($item['product']['category'])); ?></p>
                                </div>
                            </div>
                        </td>
                        <td>$<?php echo number_format($item['product']['price'], 2); ?></td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <button onclick="updateQuantity(<?php echo $item['product']['id']; ?>, -1)" style="background: #ffb3d1; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer;">-</button>
                                <input type="number" id="quantity_<?php echo $item['product']['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" max="<?php echo $item['product']['stock']; ?>" style="width: 60px; text-align: center; border: 2px solid #ffb3d1; border-radius: 5px; padding: 5px;">
                                <button onclick="updateQuantity(<?php echo $item['product']['id']; ?>, 1)" style="background: #ffb3d1; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer;">+</button>
                                <button onclick="updateCartItem(<?php echo $item['product']['id']; ?>)" class="btn" style="padding: 5px 10px; font-size: 12px;">Update</button>
                            </div>
                        </td>
                        <td>$<?php echo number_format($item['subtotal'], 2); ?></td>
                        <td>
                            <button onclick="removeFromCart(<?php echo $item['product']['id']; ?>)" style="background: #ff6b9d; color: white; border: none; padding: 8px 12px; border-radius: 5px; cursor: pointer;">Remove</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="cart-total">
                <h3>Total: $<?php echo number_format($total, 2); ?></h3>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="shop.php" class="btn btn-secondary">Continue Shopping</a>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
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
