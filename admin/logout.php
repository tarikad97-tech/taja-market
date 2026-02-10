<?php
session_start();

// حذف جميع بيانات السيشن
session_unset();
session_destroy();

// إعادة التوجيه لصفحة تسجيل الدخول
header("Location: login-admin.php");
exit;
?>
