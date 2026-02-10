<?php
session_start();
require_once '../database/config.php';

if(!isset($_GET['id'])){
    header("Location: orders.php");
    exit;
}

$order_id = (int)$_GET['id'];

// حذف الطلب من قاعدة البيانات
mysqli_query($db, "DELETE FROM orders WHERE id=$order_id");

header("Location: orders.php");
exit;
