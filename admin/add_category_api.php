<?php
require_once '../database/config.php';

$name = $_POST['name'] ?? '';

if(empty($name)){
    echo json_encode(["status"=>false,"msg"=>"Category name required"]);
    exit;
}

mysqli_query($db, "INSERT INTO categories(name) VALUES('$name')");
echo json_encode(["status"=>true,"msg"=>"✅ Category added successfully"]);
