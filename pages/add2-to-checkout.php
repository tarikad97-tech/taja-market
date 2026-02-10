<?php
session_start();
require_once "../database/config.php";

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$total = 0;

$ids = implode(',', array_keys($_SESSION['cart']));
$sql = "SELECT * FROM products WHERE id IN ($ids)";
$res = mysqli_query($db, $sql);

$products = [];
while ($row = mysqli_fetch_assoc($res)) {
    $qty = $_SESSION['cart'][$row['id']];
    $row['qty'] = $qty;
    $row['sub'] = $qty * $row['price'];
    $total += $row['sub'];
    $products[] = $row;
}
?>
