<?php
session_start();
require_once "../database/config.php";

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$name    = mysqli_real_escape_string($db, $_POST['customer_name']);
$city    = mysqli_real_escape_string($db, $_POST['city']);
$phone   = mysqli_real_escape_string($db, $_POST['phone']);
$address = mysqli_real_escape_string($db, $_POST['address'] ?? '');
$user_id = $_SESSION['user_id'] ?? NULL;

// حساب المجموع
$total = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
$res = mysqli_query($db, "SELECT * FROM products WHERE id IN ($ids)");

$products = [];
while ($row = mysqli_fetch_assoc($res)) {
    $qty = $_SESSION['cart'][$row['id']];
    $sub = $qty * $row['price'];
    $total += $sub;

    $row['qty'] = $qty;
    $row['sub'] = $sub;
    $products[] = $row;
}

// insert order
mysqli_query($db, "
INSERT INTO orders (user_id, customer_name, phone, address, city, total)
VALUES (".($user_id ?: "NULL").", '$name', '$phone', '$address', '$city', '$total')
");

$order_id = mysqli_insert_id($db);

// insert items
foreach ($products as $p) {
    mysqli_query($db, "
    INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal)
    VALUES ('$order_id','".$p['id']."','".$p['qty']."','".$p['price']."','".$p['sub']."')
    ");
}

// تفريغ السلة
unset($_SESSION['cart']);

header("Location: thanks.php");
exit;
