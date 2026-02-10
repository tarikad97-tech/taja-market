<?php
session_start();
require_once '../database/config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$total = 0;
$products = [];

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $ids = array_map('intval', $ids);
    $idsList = implode(',', $ids);

    $sql = "SELECT * FROM products WHERE id IN ($idsList)";
    $res = mysqli_query($db, $sql);

    while ($row = mysqli_fetch_assoc($res)) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🛒 Cart - TAJA Market</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/cart.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="container navbar-content">
        <a href="../index.php" class="logo-box">
            <span>TAJA MARKET</span>
            <img src="../assets/images/download.jpg" alt="TAJA Market Logo">
        </a>
    </div>
</nav>

<!-- PAGE CONTENT -->
<div class="page-content container mt-4">
    <div class="row">

        <!-- LEFT: CART ITEMS -->
        <div class="col-9">

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="alert alert-info">
                    🛒 Your cart is empty. Start shopping now!
                </div>
            <?php else: ?>

                <?php foreach ($products as $row): 
                    $qty = $_SESSION['cart'][$row['id']];
                    $sub = $row['price'] * $qty;
                    $total += $sub;
                ?>

                <div class="cart-12 d-flex align-items-center p-3 mb-3 bg-white rounded shadow-sm" id="product-<?= $row['id'] ?>">

                    <!-- IMAGE -->
                    <img 
                        src="<?php echo !empty($row['image_1']) ? '../'.$row['image_1'] : 'https://via.placeholder.com/150'; ?>"
                        alt="<?php echo htmlspecialchars($row['name']); ?>"
                        class="cart-img"
                    >

                    <!-- INFO -->
                    <div class="cart-info flex-grow-1 ms-3">
                        <h5><?php echo htmlspecialchars($row['name']); ?></h5>
                        <p class="cart-price"><?php echo number_format($row['price'], 2); ?> DH</p>

                        <!-- QTY -->
                        <div class="d-flex align-items-center">
                            <button onclick="updateQty(<?= $row['id'] ?>,'minus')" class="btn btn-sm btn-outline-secondary">-</button>
                            <input type="text" id="qty-<?= $row['id'] ?>" class="cart-qty mx-2 text-center" value="<?php echo $qty; ?>" readonly>
                            <button onclick="updateQty(<?= $row['id'] ?>,'plus')" class="btn btn-sm btn-outline-secondary">+</button>
                        </div>
                    </div>

                    <!-- REMOVE -->
                    <a href="remove-to-cart.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-remove">
                        🗑 Remove
                    </a>

                </div>

                <?php endforeach; ?>

                <div class="cart-foot fs-5 fw-bold">
                    Total: <span id="totalBox"><?php echo number_format($total, 2); ?> DH</span>
                </div>

            <?php endif; ?>

        </div>

        <!-- RIGHT: ORDER SUMMARY -->
        <div class="col-3">
            <div class="order-summary bg-white p-3 rounded shadow-sm">
                <h5>Summary</h5>

                <?php if (!empty($_SESSION['cart'])): ?>
                    <div class="summary-row d-flex justify-content-between">
                        <span>Items total</span>
                        <span id="summaryTotal"><?php echo number_format($total, 2); ?> DH</span>
                    </div>

                    <div class="summary-row d-flex justify-content-between">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>

                    <hr>

                    <div class="summary-row total d-flex justify-content-between fw-bold">
                        <span>Estimated total</span>
                        <span id="totalBox2"><?php echo number_format($total, 2); ?> DH</span>
                    </div>

                    <a href="checkout.php" class="btn btn-primary w-100 mt-3 fw-bold">Checkout</a>
                <?php else: ?>
                    <p>No items to summarize.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>
<!-- FOOTER -->
<footer class="footer">
    <div class="footer-container">
        <div>
            <h5>TAJA MARKET</h5>
            <p>أفضل متجر إلكتروني لبيع المنتجات بجودة عالية وأسعار مناسبة.</p>
        </div>
        <div>
            <h5>Quick Links</h5>
            <ul>
                <li><a href="../index.php">Home</a></li>
                <li><a href="cart.php">Cart</a></li>
             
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


<!-- AJAX UPDATE QTY -->
<script>
function updateQty(id,type){
    fetch("update-cart.php?id="+id+"&type="+type)
    .then(r=>r.json())
    .then(d=>{
        if(d.qty === 0){
            let elem = document.getElementById("product-"+id);
            if(elem) elem.remove();
        } else {
            document.getElementById("qty-"+id).value = d.qty;
        }
        document.getElementById("totalBox").innerHTML = d.total + " DH";
        document.getElementById("totalBox2").innerHTML = d.total + " DH";
        let summary = document.getElementById("summaryTotal");
        if(summary) summary.innerHTML = d.total + " DH";
    });
}
</script>


</body>
</html>
