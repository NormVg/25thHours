<?php
session_start();

$products = json_decode(file_get_contents('db/products.json'), true);
$categories = array_unique(array_column($products, 'category'));

$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

$filtered_products = $products;

if ($search) {
    $filtered_products = array_filter($filtered_products, function($product) use ($search) {
        return stripos($product['name'], $search) !== false || stripos($product['description'], $search) !== false;
    });
}

if ($category !== 'all') {
    $filtered_products = array_filter($filtered_products, function($product) use ($category) {
        return $product['category'] === $category;
    });
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Fashion Store</title>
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
        <h1 style="text-align: center; margin: 40px 0; font-size: 36px; color: #5a4a4a;">Shop All Products</h1>
        
        <div class="filters">
            <form method="GET" action="shop.php">
                <div class="filter-group">
                    <label for="search">Search Products:</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name or description...">
                </div>
                <div class="filter-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category">
                        <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo ucfirst(htmlspecialchars($cat)); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn">Filter Products</button>
            </form>
        </div>

        <div class="products-grid">
            <?php if (empty($filtered_products)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #999;">
                    <h3>No products found matching your criteria.</h3>
                    <a href="shop.php" class="btn">View All Products</a>
                </div>
            <?php else: ?>
                <?php foreach ($filtered_products as $product): ?>
                <div class="product-card" data-category="<?php echo htmlspecialchars($product['category']); ?>">
                    <div class="product-image">
                        <img src="images/<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                    </div>
                    <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                    <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div style="margin-bottom: 10px;">
                        <span style="background-color: #ffb3d1; color: white; padding: 4px 8px; border-radius: 10px; font-size: 12px;">
                            <?php echo ucfirst(htmlspecialchars($product['category'])); ?>
                        </span>
                    </div>
                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-secondary">View Details</a>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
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
