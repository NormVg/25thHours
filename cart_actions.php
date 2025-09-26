<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? '';
$product_id = (int)($_POST['product_id'] ?? 0);

if ($action === 'add') {
    $quantity = (int)($_POST['quantity'] ?? 1);
    
    if ($product_id > 0 && $quantity > 0) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
    
    header('Location: cart.php');
    exit;
}

if ($action === 'update') {
    $quantity = (int)($_POST['quantity'] ?? 0);
    
    if ($product_id > 0) {
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    
    header('Location: cart.php');
    exit;
}

if ($action === 'remove') {
    if ($product_id > 0) {
        unset($_SESSION['cart'][$product_id]);
    }
    
    header('Location: cart.php');
    exit;
}

header('Location: index.php');
exit;
?>
