<?php
session_start();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$products = json_decode(file_get_contents('db/products.json'), true);

$product = null;
foreach ($products as $p) {
    if ($p['id'] == $product_id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header('Location: shop.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Fashion Store</title>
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
        <div class="product-detail">
            <div class="product-detail-image">
                <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 20px;">
            </div>
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-detail-price">$<?php echo number_format($product['price'], 2); ?></div>
                <p class="product-detail-description"><?php echo htmlspecialchars($product['description']); ?></p>
                
                <div style="margin-bottom: 20px;">
                    <span style="background-color: #ffb3d1; color: white; padding: 6px 12px; border-radius: 15px; font-size: 14px;">
                        <?php echo ucfirst(htmlspecialchars($product['category'])); ?>
                    </span>
                </div>
                
                <div style="margin-bottom: 20px; color: #666;">
                    <strong>Stock Available:</strong> <?php echo $product['stock']; ?> items
                </div>
                
                <?php if ($product['stock'] > 0): ?>
                <form method="POST" action="cart_actions.php">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    
                    <div class="quantity-selector">
                        <label for="quantity">Quantity:</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                    </div>
                    
                    <button type="submit" class="btn">Add to Cart</button>
                </form>
                <?php else: ?>
                <div style="color: #ff6b9d; font-weight: bold; padding: 15px; background-color: #fff5f5; border-radius: 10px; margin-bottom: 20px;">
                    Out of Stock
                </div>
                <?php endif; ?>
                
                <div style="margin-top: 30px;">
                    <a href="shop.php" class="btn btn-secondary">← Back to Shop</a>
                </div>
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
