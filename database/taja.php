<?php
 header("Content-Type: application/json");

 require_once "config.php";

 $sql = "SELECT * FROM products";
 $res = mysqli_query($db,$sql);
  
  $data = [];

if ($res) {
    while ($row = mysqli_fetch_assoc($res)) { 
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Query failed"
    ]);
}
?>




