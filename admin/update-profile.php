<?php
session_start();
require_once '../database/config.php';

// التحقق من تسجيل الدخول كأدمن
if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: login-admin.php");
    exit;
}

// التحقق من رفع صورة
if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0){

    $file = $_FILES['profile_image'];
    $allowed = ['jpg','jpeg','png','gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        $_SESSION['error'] = "Invalid file type. Only JPG, PNG, GIF allowed.";
        header("Location: profile.php");
        exit;
    }

    // إنشاء اسم فريد للصورة
    $newName = 'profile_'.time().'.'.$ext;
    $uploadDir = '../';
    $uploadPath = $uploadDir . $newName;

    // رفع الصورة
    if(move_uploaded_file($file['tmp_name'], $uploadPath)){
        // تحديث قاعدة البيانات
        $stmt = $db->prepare("UPDATE users SET image=? WHERE role='admin' LIMIT 1");
        $stmt->bind_param("s", $uploadPath);
        $stmt->execute();

        // تحديث صورة البروفايل في الجلسة (Navbar)
        $_SESSION['profile_image'] = $uploadPath;

        $_SESSION['success'] = "Profile image updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to upload image.";
    }

} else {
    $_SESSION['error'] = "No image uploaded.";
}

// إعادة التوجيه لصفحة البروفايل
header("Location: profile.php");
exit;
?>
