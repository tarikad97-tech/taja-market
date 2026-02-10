<?php
session_start();
require_once '../database/config.php';

header('Content-Type: application/json');

if (!isset($_GET['id'], $_GET['type'])) {
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$id = intval($_GET['id']);
$type = $_GET['type'];

if (!isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id] = 0;
}

$max = 10;

// تحديث الكمية
if ($type === 'plus') {
    if ($_SESSION['cart'][$id] < $max) {
        $_SESSION['cart'][$id]++;
    }
} elseif ($type === 'minus') {
    $_SESSION['cart'][$id]--;
    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

// حساب المجموع الكلي
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $idsList = implode(',', array_map('intval', $ids));
    $res = mysqli_query($db, "SELECT * FROM products WHERE id IN ($idsList)");
    while ($row = mysqli_fetch_assoc($res)) {
        $qty = $_SESSION['cart'][$row['id']];
        $total += $row['price'] * $qty;
    }
}

$qty = $_SESSION['cart'][$id] ?? 0;

echo json_encode(['qty' => $qty, 'total' => number_format($total,2)]);
