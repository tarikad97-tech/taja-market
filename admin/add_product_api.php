<?php
require_once '../database/config.php';

$name = $_POST['name'];
$desc = $_POST['description'];
$price = $_POST['price'];
$stock = $_POST['stock'];
$cat = $_POST['category_id'];

$imgs = [];

for($i=1;$i<=4;$i++){
    if(!empty($_FILES["image_$i"]['name'])){
        $file = time().$_FILES["image_$i"]['name'];
        move_uploaded_file($_FILES["image_$i"]['tmp_name'], "../assets/images/".$file);
        $imgs[$i] = "assets/images/".$file;

    
    }else{
        $imgs[$i] = null;
    }
}

mysqli_query($db,"
INSERT INTO products(name,description,price,stock,category_id,image_1,image_2,image_3,image_4)
VALUES('$name','$desc','$price','$stock','$cat',
'{$imgs[1]}','{$imgs[2]}','{$imgs[3]}','{$imgs[4]}')
");

echo json_encode([
    "status"=>true,
    "msg"=>"✅ Product added successfully"
]);
