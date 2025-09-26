<?php
session_start();

$products = json_decode(file_get_contents('db/products.json'), true);
$featured_products = array_slice($products, 0, 4);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fashion Store - Home</title>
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

    <section class="hero">
        <div class="container">
            <h1>Welcome to Fashion Store</h1>
            <p>Discover beautiful fashion pieces for every occasion</p>
            <a href="shop.php" class="btn">Shop Now</a>
        </div>
    </section>

    <section class="container">
        <h2 style="text-align: center; margin: 40px 0; font-size: 32px; color: #5a4a4a;">Featured Products</h2>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                </div>
                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
            </div>
            <?php endforeach; ?>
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
