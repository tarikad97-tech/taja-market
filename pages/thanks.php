<?php
session_start();

// مسح السلة بعد نجاح الطلب
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAJA Market - Order Success</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar">
    <div class="container navbar-content">
        <!-- Logo -->
        <a href="../index.php" class="logo-box"> 
            <span>TAJA MARKET</span>
            <img src="../assets/images/download.jpg" alt="TAJA Market Logo">
        </a>

        <!-- Cart -->
        <a href="cart.php" class="cart-btn">
            🛒
            <span class="cart-count">0</span>
        </a>
    </div>
</nav>

<div class="container mt-5 text-center">
    <h2 class="text-success">✅ Order Sent Successfully</h2>
    <p>Thank you for your order.</p>
    <a href="../index.php" class="btn btn-primary">Back to Shop</a>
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

