<?php
session_start();
require_once '../database/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['em']);
    $password = trim($_POST['pas']);

    if (empty($email) || empty($password)) {
        die("Please fill all fields.");
    }

    // Prepared statement
    $stmt = $db->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {

        if (password_verify($password, $row['password_hash'])) {

            if ($row['role'] === 'admin') {

                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name']    = $row['name'];
                $_SESSION['email']   = $row['email'];
                $_SESSION['role']    = $row['role'];

                header("Location: home.php");
                exit;

            } else {
                echo "⛔ Access denied. Not admin.";
            }

        } else {
            echo "❌ Wrong password.";
        }

    } else {
        echo "❌ Email not found.";
    }
}
?>
