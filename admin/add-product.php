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
?>

<!-- البقية تبقى كما هي -->


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product - Admin</title>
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
<!-- ===== فورم إضافة Category ===== -->
<h3 class="mb-3 mt-4">🏷 Add New Category</h3>


<form id="categoryForm" class="bg-white p-3 rounded shadow-sm mb-4">
  <div class="row g-2">
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Category Name" required>
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary w-100">Add Category</button>
    </div>
  </div>
  <div id="catMsg" class="mt-2"></div>
</form>

<h3 class="mb-3">➕ Add New Product</h3>

<form id="productForm" class="bg-white p-3 rounded shadow-sm mb-4" enctype="multipart/form-data">

  <div class="row g-2">

    <div class="col-md-4">
      <input class="form-control" name="name" placeholder="Product name" required>
    </div>

    <div class="col-md-4">
      <input class="form-control" name="price" placeholder="Price" type="number" step="0.01" required>
    </div>

    <div class="col-md-4">
      <input class="form-control" name="stock" placeholder="Stock" type="number" required>
    </div>

    <div class="col-12">
      <textarea class="form-control" name="description" placeholder="Description"></textarea>
    </div>

    <div class="col-md-3">
      <input class="form-control" type="file" name="image_1" accept="image/*" required>
    </div>
    <div class="col-md-3">
      <input class="form-control" type="file" name="image_2" accept="image/*">
    </div>
    <div class="col-md-3">
      <input class="form-control" type="file" name="image_3" accept="image/*">
    </div>
    <div class="col-md-3">
      <input class="form-control" type="file" name="image_4" accept="image/*">
    </div>

    <!-- اختيار الفئة -->
    <div class="col-md-4">
      <select name="category_id" class="form-control" required>
        <option value="">Select Category</option>
        <?php
        // جلب الفئات من قاعدة البيانات
        $cats = mysqli_query($db, "SELECT * FROM categories");
        while($cat = mysqli_fetch_assoc($cats)){
            echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-3">
      <button type="submit" class="btn btn-success w-100">Add Product</button>
    </div>

  </div>

  <div id="msg" class="mt-2"></div>

</form>


</div>

<script>
const form = document.getElementById("productForm");

form.addEventListener("submit",function(e){
  e.preventDefault();
  let fd = new FormData(this);

  fetch("add_product_api.php",{ method:"POST", body:fd })
  .then(r=>r.json())
  .then(d=>{
    document.getElementById("msg").innerHTML =
      `<div class="alert ${d.status?'alert-success':'alert-danger'}">${d.msg}</div>`;
    if(d.status) form.reset();
  });
});
</script>
<script>
const categoryForm = document.getElementById("categoryForm");

categoryForm.addEventListener("submit", function(e){
    e.preventDefault();
    let fd = new FormData(this);

    fetch("add_category_api.php", {
        method: "POST",
        body: fd
    })
    .then(res => res.json())
    .then(data => {
        const catMsg = document.getElementById("catMsg");
        if(data.status){
            catMsg.innerHTML = `<div class="alert alert-success">${data.msg}</div>`;
            // إعادة تحميل قائمة الفئات في فورم المنتج
            loadCategories();
            categoryForm.reset();
        }else{
            catMsg.innerHTML = `<div class="alert alert-danger">${data.msg}</div>`;
        }
    });
});

// تحديث قائمة الفئات
function loadCategories(){
    fetch("get_categories.php")
    .then(res => res.json())
    .then(data => {
        const select = document.querySelector("select[name='category_id']");
        select.innerHTML = `<option value=''>Select Category</option>`;
        data.forEach(cat => {
            const option = document.createElement("option");
            option.value = cat.id;
            option.textContent = cat.name;
            select.appendChild(option);
        });
    });
}

// تحميل الفئات عند فتح الصفحة
loadCategories();

</script>

</body>
</html>
