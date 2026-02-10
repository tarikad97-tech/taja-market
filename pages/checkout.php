<?php
session_start();
require_once '../database/config.php';

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$total = 0;
$products = [];

$ids = array_keys($_SESSION['cart']);
$idsList = implode(',', array_map('intval', $ids));

$sql = "SELECT * FROM products WHERE id IN ($idsList)";
$res = mysqli_query($db, $sql);

while($row = mysqli_fetch_assoc($res)){
    $products[] = $row;
    $qty = $_SESSION['cart'][$row['id']];
    $total += $row['price'] * $qty;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - TAJA Market</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<nav class="navbar">
    <div class="container navbar-content">
        <a href="../index.php" class="logo-box">
            <span>TAJA MARKET</span>
            <img src="../assets/images/download.jpg" alt="Logo">
        </a>
    </div>
</nav>

<div class="container mt-4">

    <!-- ===== Order Items ===== -->
    <div class="st5">
        <h5>Your Items</h5>

        <?php if(!empty($_SESSION['cart'])): 
            // جلب تفاصيل المنتجات من قاعدة البيانات
            $ids = array_keys($_SESSION['cart']);
            $ids = array_map('intval', $ids);
            $idsList = implode(',', $ids);
            $sql = "SELECT * FROM products WHERE id IN ($idsList)";
            $res = mysqli_query($db, $sql);
            
            $items = [];
            $total = 0;
            while($row = mysqli_fetch_assoc($res)){
                $qty = $_SESSION['cart'][$row['id']];
                $subtotal = $row['price'] * $qty;
                $total += $subtotal;
                $items[] = [
                    'name' => $row['name'],
                    'price' => $row['price'],
                    'qty' => $qty,
                    'subtotal' => $subtotal
                ];
            }
        ?>
        
        <ul class="list-group mb-3">
            <?php foreach($items as $item): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($item['name']) ?></strong><br>
                        <small><?= $item['qty'] ?> x <?= number_format($item['price'],2) ?> DH</small>
                    </div>
                    <span><?= number_format($item['subtotal'],2) ?> DH</span>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>
    </div>

    <!-- ===== Order Summary ===== -->
    <div class="st4">
        <h5>Order Summary</h5>

        <div class="st3">
            <span>Items total</span>
            <span><?= number_format($total,2); ?> DH</span>
        </div>

        <div class="st2">
            <span>Shipping</span>
            <span>Free</span>
        </div>

        <hr>

        <div class="st1">
            <span>Estimated total</span>
            <span><?= number_format($total,2); ?> DH</span>
        </div>
    </div>
        <h4 class="tz1">Customer Information</h4>

    <form action="add-to-checkout.php" method="post" class="bg-white p-3 rounded shadow-sm">
        <input class="tt1" type="text" name="customer_name" placeholder="Name" required>
        <input class="tt1" type="text" name="city" placeholder="City" required>
        <input class="tt1" type="tel" name="phone" placeholder="Phone" required>
        <input class="tt1" type="text" name="address" placeholder="Address" required>

        <button class="btntt1" type="submit" name="log">
           Confirm Order
        </button>
    </form>
</div>

<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div class="footer-container">

        <div>
            <h5>TAJA MARKET</h5>
            <p>أفضل متجر إلكتروني لبيع المنتجات بجودة عالية وأسعار مناسبة.</p>
        </div>

        <div>
            <h5>Quick Links</h5>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="pages/cart.php">Cart</a></li>
             
            </ul>
        </div>

        <div>
            <h5>Contact</h5>
            <ul>
                <li>Email: support@tajamarket.com</li>
                <li>Phone: +212 600000000</li>
                <li>Morocco</li>
            </ul>
        </div>

        <div>
            <h5>Follow Us</h5>
            <div class="footer-social">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        © <?php echo date("Y"); ?> TAJA MARKET - All Rights Reserved.
    </div>
</footer>

</body>
</html>
