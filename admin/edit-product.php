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
// جلب id المنتج
if(!isset($_GET['id'])){
    header("Location: product.php");
    exit;
}

$id = (int)$_GET['id'];

// جلب بيانات المنتج
$res = mysqli_query($db, "SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($res);
if(!$product){
    die("Product not found");
}

// جلب الفئات
$cats = mysqli_query($db, "SELECT * FROM categories");

// معالجة الفورم عند الإرسال
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    $imgs = [
        'image_1' => $product['image_1'],
        'image_2' => $product['image_2'],
        'image_3' => $product['image_3'],
        'image_4' => $product['image_4'],
    ];

    // معالجة الصور الجديدة إذا تم رفعها
    for($i=1;$i<=4;$i++){
        $imgField = "image_$i";
        if(!empty($_FILES[$imgField]['name'])){
            $file = time()."_".$_FILES[$imgField]['name'];
            move_uploaded_file($_FILES[$imgField]['tmp_name'], "../assets/images/".$file);
            $imgs[$imgField] = "assets/images/".$file;
        }
    }

    // تحديث قاعدة البيانات
    $sql = "UPDATE products SET
            name='$name',
            description='$desc',
            price='$price',
            stock='$stock',
            category_id='$category_id',
            image_1='{$imgs['image_1']}',
            image_2='{$imgs['image_2']}',
            image_3='{$imgs['image_3']}',
            image_4='{$imgs['image_4']}'
            WHERE id=$id";

    mysqli_query($db, $sql);

    $msg = "✅ Product updated successfully";
    // تحديث بيانات المنتج بعد التعديل
    $res = mysqli_query($db, "SELECT * FROM products WHERE id=$id");
    $product = mysqli_fetch_assoc($res);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product - Admin</title>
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
<h1 class="text-center mb-4">✏️ Edit Product</h1>

<?php if(isset($msg)): ?>
    <div class="alert alert-success"><?= $msg ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="bg-white p-3 rounded shadow-sm">

    <div class="row g-2 mb-2">
        <div class="col-md-4">
            <input class="form-control" name="name" value="<?= htmlspecialchars($product['name']) ?>" placeholder="Product Name" required>
        </div>
        <div class="col-md-4">
            <input class="form-control" name="price" value="<?= $product['price'] ?>" placeholder="Price" type="number" step="0.01" required>
        </div>
        <div class="col-md-4">
            <input class="form-control" name="stock" value="<?= $product['stock'] ?>" placeholder="Stock" type="number" required>
        </div>
    </div>

    <div class="row g-2 mb-2">
        <div class="col-12">
            <textarea class="form-control" name="description" placeholder="Description"><?= htmlspecialchars($product['description']) ?></textarea>
        </div>
    </div>

    <div class="row g-2 mb-2">
        <?php for($i=1;$i<=4;$i++): 
            $imgField = "image_$i";
        ?>
        <div class="col-md-3 text-center">
            <?php if($product[$imgField]): ?>
                <img src="../<?= $product[$imgField] ?>" width="100" class="mb-1"><br>
            <?php endif; ?>
            <input type="file" class="form-control" name="<?= $imgField ?>" accept="image/*">
        </div>
        <?php endfor; ?>
    </div>

    <div class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="category_id" class="form-control" required>
                <?php
                while($cat = mysqli_fetch_assoc($cats)){
                    $selected = $cat['id']==$product['category_id'] ? "selected" : "";
                    echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <button class="btn btn-success w-100">Update Product</button>
</form>

</div>
</body>
</html>
