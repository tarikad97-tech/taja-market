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
// جلب كل الطلبات
$sql = "SELECT * FROM orders ORDER BY id DESC";
$res = mysqli_query($db, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders - Admin</title>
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

<div class="card-box">
<h5>📋 Orders List</h5>
<table class="table table-hover align-middle">
<thead>
<tr>
<th>#</th>
<th>Customer</th>
<th>Phone</th>
<th>City</th>
<th>Total</th>
<th>Date</th>
<th>Status</th> <!-- العمود الجديد -->
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['customer_name']) ?></td>
<td><?= htmlspecialchars($row['phone']) ?></td>
<td><?= htmlspecialchars($row['city']) ?></td>
<td><?= number_format($row['total'],2) ?> DH</td>
<td><?= $row['created_at'] ?></td>
<td><?= htmlspecialchars($row['status']) ?></td>
<td>
    <a href="order-view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">View</a>
    <a href="order-delete.php?id=<?= $row['id'] ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this order?');">
       Delete
    </a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>

</body>
</html>
