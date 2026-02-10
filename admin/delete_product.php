<?php
require_once '../database/config.php';
header("Content-Type: application/json");

if(!isset($_GET['id'])){
    echo json_encode(["status"=>false,"msg"=>"Missing ID"]);
    exit;
}

$id = (int)$_GET['id'];

$q = mysqli_query($db,"DELETE FROM products WHERE id=$id");

if($q){
    echo json_encode([
        "status"=>true,
        "msg"=>"✅ Product deleted successfully"
    ]);
}else{
    echo json_encode([
        "status"=>false,
        "msg"=>"❌ Delete failed"
    ]);
}
