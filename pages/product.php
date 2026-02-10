<?php
session_start();
require_once '../database/config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* =========================
   Handle Add To Cart / Buy Now
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = (int)$_POST['product_id'];
    $qty = max(1, (int)$_POST['qty']);

    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 0;
    }

    $_SESSION['cart'][$product_id] += $qty;

    if (isset($_POST['buy_now'])) {
        header("Location: checkout.php");
        exit;
    }

    if (isset($_POST['add_to_cart'])) {
        header("Location: product.php?id=".$product_id);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TAJA Market</title>

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="bg-light">

<!-- ================= NAVBAR ================= -->
<nav class="navbar">
    <div class="container navbar-content">

        <a href="../index.php" class="logo-box">
            <span>TAJA MARKET</span>
            <img src="../assets/images/download.jpg">
        </a>

        <a href="cart.php" class="cart-btn">
            🛒
            <span class="cart-count">
                <?php echo array_sum($_SESSION['cart']); ?>
            </span>
        </a>

    </div>
</nav>


<!-- ================= PRODUCT PAGE ================= -->
<div class="container product-page mt-4">
<div class="row g-4">

<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$stmt = $db->prepare("
SELECT products.*, categories.name AS category_name
FROM products
LEFT JOIN categories ON products.category_id = categories.id
WHERE products.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0){
    echo "<p>Product not found</p>";
    exit;
}

$row = $res->fetch_assoc();

$images = [
    !empty($row['image_1']) ? '../'.$row['image_1'] : 'https://via.placeholder.com/300',
    !empty($row['image_2']) ? '../'.$row['image_2'] : 'https://via.placeholder.com/300',
    !empty($row['image_3']) ? '../'.$row['image_3'] : 'https://via.placeholder.com/300',
    !empty($row['image_4']) ? '../'.$row['image_4'] : 'https://via.placeholder.com/300'
];
?>

<!-- ===== LEFT IMAGES ===== -->
<div class="col-md-4">
    <div class="product-images">

        <div class="product-thumbs mb-2">
            <?php foreach($images as $img): ?>
                <img src="<?= $img ?>" onclick="changeImage(this)">
            <?php endforeach; ?>
        </div>

        <div class="product-main">
            <img id="mainImage" src="<?= $images[0] ?>">
        </div>

    </div>
</div>


<!-- ===== CENTER INFO ===== -->
<div class="col-md-5">

<h3><?= htmlspecialchars($row['name']) ?></h3>

<div class="mb-2">⭐⭐⭐⭐☆</div>

<p><?= htmlspecialchars($row['description']) ?></p>
<p>Category: <?= htmlspecialchars($row['category_name']) ?></p>

<h4 class="text23">
<?= number_format($row['price'],2) ?> DH
</h4>










<form method="post">

<input type="hidden" name="product_id" value="<?= $row['id'] ?>">



<div class="d-grid gap-2">

<button type="submit" name="buy_now" class="btn2">
 Buy Now
</button>

</div>

</form>


</div>


<!-- ===== RIGHT BUY BOX ===== -->
<div class="col-md-3 text-center">

<div class="seller-box">

<ul>
<li>🚚 Free shipping</li>
<li>📦 Fast delivery</li>
</ul>

<hr>

<form method="post">

<input type="hidden" name="product_id" value="<?= $row['id'] ?>">

<div class="mb-2">
<b>Quantity</b><br>

<button type="button" onclick="qtyMinus()" class="btn222">-</button>

<input type="text" name="qty" id="qty" value="1"
style="width:60px;text-align:center;">

<button type="button" onclick="qtyPlus()" class="btn111 ">+</button>

<br>
<small><?= $row['stock'] ?> available</small>
</div>

<div class="d-grid gap-2">



<button type="submit" name="add_to_cart" class="btn425">
🛒 Add To Cart
</button>

</div>

</form>

</div>
</div>

</div>
</div>


<!-- ================= JS ================= -->
<script>

function changeImage(img){
    document.getElementById("mainImage").src = img.src;
}

function qtyPlus(){
    let q = document.getElementById("qty");
    let max = <?= (int)$row['stock'] ?>;
    if(parseInt(q.value) < max){
        q.value = parseInt(q.value) + 1;
    }
}

function qtyMinus(){
    let q = document.getElementById("qty");
    if(parseInt(q.value) > 1){
        q.value = parseInt(q.value) - 1;
    }
}

</script>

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
