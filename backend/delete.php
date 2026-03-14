<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['id'])){
    $id = $conn->real_escape_string($data['id']);

    $sql = "DELETE FROM students WHERE id='$id'";
    if($conn->query($sql)){
        echo json_encode(["status"=>true,"message"=>"Student deleted successfully"]);
    }else{
        echo json_encode(["status"=>false,"message"=>"Database delete failed"]);
    }
}else{
    echo json_encode(["status"=>false,"message"=>"ID required"]);
}

$conn->close();
?>