<?php
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../index.php");
    exit;
}

$id = (int)$_GET['id'];

if ($id <= 0) {
    header("Location: ../index.php");
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$max = 10; // الحد الأقصى للكمية

if (isset($_SESSION['cart'][$id])) {
    if ($_SESSION['cart'][$id] < $max) {
        $_SESSION['cart'][$id]++;
    }
} else {
    $_SESSION['cart'][$id] = 1;
}

header("Location: ../index.php");
exit;

