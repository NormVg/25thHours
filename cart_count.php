<?php
session_start();

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$count = array_sum($cart);

echo $count;
?>
