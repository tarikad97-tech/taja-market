<?php
session_start();
require_once '../database/config.php';



if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-admin.php");
    exit;
}


$user_id = $_SESSION['user_id'];

$stmt = $db->prepare("SELECT name, email, image FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found";
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit;
}

$id = (int)$_GET['id'];

/* ===== Get Order ===== */
$sql = "SELECT * FROM orders WHERE id = $id";
$res = mysqli_query($db, $sql);

if (mysqli_num_rows($res) == 0) {
    echo "Order not found";
    exit;
}

$order = mysqli_fetch_assoc($res);

/* ===== Update Status ===== */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    mysqli_query($db, "UPDATE orders SET status='$status' WHERE id=$id");
    header("Location: orders.php?id=".$id);
    exit;
}

/* ===== Get Items ===== */
$sqlItems = "
SELECT oi.*, p.name 
FROM order_items oi
JOIN products p ON oi.product_id = p.id
WHERE oi.order_id = $id
";
$resItems = mysqli_query($db, $sqlItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order #<?= $id ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar11">
  <div class="container">
    <a href="home.php" class="navbar-1212">
<img src="<?= htmlspecialchars($user['image']) ?>" alt="Profile" class="profile-img">
<span>Welcome <?= htmlspecialchars($_SESSION['name']) ?></span>

    </a>
    <ul class="navbar1212">
      <li class="na13">
        <a href="#" class="nav-lk">Settings ▾</a>
        <div class="dropdownmenu">
          <a class="dropdownitem" href="profile.php">Profile</a>
          <a class="dropdownitem" href="logout.php">Logout</a>
        </div>
      </li>
    </ul>
  </div>
</nav>

<!-- ===== SIDEBAR ===== -->
<div class="menu">
    <ul>

       
        <li>
            <a href="home.php" class="active">
                <i class="fa-solid fa-house"></i>
            <span>Home</span>
            </a>
        </li>

        <li>
            <a href="orders.php">
                <i class="fa-solid fa-list-check"></i>
                <span>Orders</span>
            </a>
        </li>

        <li>
            <a href="product.php">
               <i class="fa-solid fa-box"></i>
                <span>Product</span>
            </a>
        </li>

        <li>
            <a href="add-product.php">
        <i class="fa-solid fa-plus"></i>
                <span>Add Product</span>
            </a>
        </li>

         <li>
            <a href="http://localhost/taja-market/index.php">
              <i class="fa-solid fa-eye"></i>
                <span>Show Your Store</span>
            </a>
        </li>






    </ul>
</div>


        


<div class="content">

<h4>🧾 Order #<?= $order['id'] ?></h4>

<div class="card p-3 mb-4">
<p><b>Name:</b> <?= htmlspecialchars($order['customer_name']) ?></p>
<p><b>Phone:</b> <?= $order['phone'] ?></p>
<p><b>City:</b> <?= $order['city'] ?></p>
<p><b>Address:</b> <?= $order['address'] ?></p>
<p><b>Date:</b> <?= $order['created_at'] ?></p>
</div>

<h5>Products</h5>

<table class="table table-bordered">
<thead>
<tr>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Subtotal</th>
</tr>
</thead>

<tbody>
<?php while($item = mysqli_fetch_assoc($resItems)): ?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= number_format($item['unit_price'],2) ?> DH</td>
<td><?= $item['quantity'] ?></td>
<td><?= number_format($item['subtotal'],2) ?> DH</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>

<h4 class="text-end">Total: <?= number_format($order['total'],2) ?> DH</h4>

<hr>

<form method="post" class="mt-3">
<label><b>Status</b></label>
<select name="status" class="form-control w-25">
<option value="en_attente" <?= $order['status']=='en_attente'?'selected':'' ?>>En attente</option>
<option value="validee" <?= $order['status']=='validee'?'selected':'' ?>>Validée</option>
<option value="annulee" <?= $order['status']=='annulee'?'selected':'' ?>>Annulée</option>
<option value="livree" <?= $order['status']=='livree'?'selected':'' ?>>Livrée</option>
</select>

<button class="btn btn-success mt-2">Update Status</button>
</form>

</div>

</body>
</html>
