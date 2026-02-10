<?php
session_start();
require_once 'database/config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>


        <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TAJA Market</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-light">

<!-- Navbar -->
<nav class="navbar">
    <div class="container navbar-content">


        <!-- Logo -->
        <a href="index.php" class="logo-box">
            <span>TAJA MARKET</span>
            <img src="assets/images/download.jpg" alt="TAJA Market Logo">
            
        </a>

  <!-- Cart -->
        <a href="pages/cart.php" class="cart-btn">
            🛒
            <span class="cart-count">
    <?php echo array_sum($_SESSION['cart']); ?>
</span>

        </a>

    </div>
</nav>
<!-- ===== CATEGORY BAR ===== -->
<!-- ===== CATEGORY BAR ===== -->
<div class="category-bar">
    <div class="category-container">

        <a href="index.php" class="<?= !isset($_GET['cat']) ? 'active-cat' : '' ?>">All</a>

        <?php
        $catRes = mysqli_query($db, "SELECT * FROM categories ORDER BY name ASC");
        while ($cat = mysqli_fetch_assoc($catRes)) {
            $active = (isset($_GET['cat']) && $_GET['cat'] == $cat['id']) ? 'active-cat' : '';
        ?>
            <a class="<?= $active ?>" href="index.php?cat=<?= $cat['id']; ?>">
                <?= htmlspecialchars($cat['name']); ?>
            </a>
        <?php } ?>

    </div>
</div>




<!-- Products -->
<div class="container mt-4">
 <div class="row g-4">
    <?php
   
   if (isset($_GET['cat'])) {
    $catId = (int)$_GET['cat'];
    $sql = "SELECT * FROM products WHERE category_id = $catId";
} else {
    $sql = "SELECT * FROM products";
}

    $res = mysqli_query($db, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        $images = !empty($row['image_1']) ? $row['image_1'] : 'https://via.placeholder.com/300';
    ?>
    <div class="col-md-4">
        <div class="taja-card h-100 position-relative">
            <a href="pages/product.php?id=<?php echo $row['id']; ?>">
                <img src="<?php echo $images; ?>" class="taja-card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
            </a>
            <!-- زر الإضافة للسلة دائري -->
            <a href="pages/add-to-cart.php?id=<?php echo $row['id']; ?>" class="taja-btn-cart">
               <i class="fa-solid fa-cart-plus"></i>
            </a>

            <div class="taja-card-body d-flex flex-column ">
                <h5 class="taja-card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                <p class="taja-card-text mb-3"> <?php echo number_format($row['price'], 2); ?> DH</p>
                

                 <a href="pages/product.php?id=<?php echo $row['id']; ?> "  class="taja-btn-buy mt-auto text-center" >
                 Buy Now </a>
                
                
              
            </div>
        </div>
    </div>
    <?php } ?>
</div>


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

    
    
    
    
    
    
   