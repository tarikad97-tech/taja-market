<?php
session_start();
require_once '../database/config.php';

// التأكد أن المستخدم مسجل دخول كـ admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login-admin.php");
    exit;
}

$user_id = $_SESSION['user_id']; // خزننا id المستخدم عند تسجيل الدخول

// ===== رفع صورة جديدة =====
if (isset($_POST['update_image'])) {
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $ext = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $new_name = "profile_".$user_id.".".$ext;
        $target_dir = "../";
        $target_file = $target_dir.$new_name;

        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_file)) {
            // تحديث مسار الصورة في قاعدة البيانات
            $stmt = $db->prepare("UPDATE users SET image = ? WHERE id = ?");
            $stmt->bind_param("si", $target_file, $user_id);
            $stmt->execute();
            $stmt->close();
            $msg = "Profile image updated successfully!";
        } else {
            $msg = "Failed to upload image.";
        }
    } else {
        $msg = "No image selected.";
    }
}

// ===== جلب بيانات المستخدم =====
$stmt = $db->prepare("SELECT name, email, image FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/admin.css">
<style>
.profile-card {
    max-width: 500px;
    margin: 100px auto 50px;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
.profile-card img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 20px;
    border: 3px solid #ff9d00;
}
.profile-card h3 {
    margin-bottom: 10px;
}
.profile-card p {
    color: #555;
}
.profile-card input[type="file"] {
    margin-top: 10px;
}
.profile-card button {
    margin-top: 15px;
}
.msg {
    margin-bottom: 10px;
    color: green;
}
</style>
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


       
        



<div class="profile-card text-center">
    <?php if(isset($msg)) echo "<div class='msg'>{$msg}</div>"; ?>
    <img src="<?= htmlspecialchars($user['image']) ?>" alt="Profile Image">
    <h3><?= htmlspecialchars($user['name']) ?></h3>
    <p><?= htmlspecialchars($user['email']) ?></p>

    <form action="" method="post" enctype="multipart/form-data">
        <input type="file" name="profile_image" accept="image/*" required>
        <br>
        <button type="submit" name="update_image" class="btn btn-warning">Change Profile Image</button>
    </form>
</div>

</body>
</html>
