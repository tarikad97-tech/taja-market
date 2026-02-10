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
// جلب جميع الفئات
$categories = mysqli_query($db, "SELECT * FROM categories");

// فحص إذا تم اختيار فلتر الفئة
$filter_cat = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// جلب المنتجات
$sql = "SELECT products.*, categories.name AS category_name 
        FROM products 
        LEFT JOIN categories ON products.category_id = categories.id";

if($filter_cat){
    $sql .= " WHERE category_id = $filter_cat";
}

$sql .= " ORDER BY id DESC";

$res = mysqli_query($db, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products - Admin</title>
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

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

        <  <li>
            <a href="http://localhost/taja-market/index.php">
              <i class="fa-solid fa-eye"></i>
                <span>Show Your Store</span>
            </a>
        </li>






    </ul>
</div>




<div class="content">
<h1 class="text-center mb-4">🛒 Products</h1>

<!-- فلترة حسب الفئة -->
<form method="GET" class="mb-3 d-flex align-items-center gap-2">
    <select name="category_id" class="form-control" style="max-width:200px;">
        <option value="0">All Categories</option>
        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $cat['id'] ?>" <?= ($filter_cat==$cat['id'])?'selected':'' ?>>
                <?= htmlspecialchars($cat['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button class="btn btn-primary">Filter</button>
</form>

<table class="table table-striped table-bordered align-middle">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Image 1</th>
            <th>Image 2</th>
            <th>Image 3</th>
            <th>Image 4</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td><?= number_format($row['price'],2) ?> DH</td>
            <td><?= $row['stock'] ?></td>
            <td>
                <?php if($row['image_1']): ?>
                    <img src="../<?= $row['image_1'] ?>" width="60">
                <?php endif; ?>
            </td>
            <td>
                <?php if($row['image_2']): ?>
                    <img src="../<?= $row['image_2'] ?>" width="60">
                <?php endif; ?>
            </td>
            <td>
                <?php if($row['image_3']): ?>
                    <img src="../<?= $row['image_3'] ?>" width="60">
                <?php endif; ?>
            </td>
            <td>
                <?php if($row['image_4']): ?>
                    <img src="../<?= $row['image_4'] ?>" width="60">
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['category_name']) ?></td>
            <td>
                <a href="edit-product.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                <button onclick="deleteProduct(<?= $row['id'] ?>)" class="btn btn-sm btn-danger">Delete</button>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

</div>

<script>
function deleteProduct(id){
    if(!confirm("Are you sure you want to delete this product?")) return;

    fetch("delete_product.php?id="+id)
    .then(r=>r.json())
    .then(d=>{
        alert(d.msg);
        if(d.status){
            location.reload();
        }
    });
}
</script>

</body>
</html>
