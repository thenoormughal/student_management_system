<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['id'],$data['name'],$data['email'],$data['course'],$data['phone'])){
    $id = $conn->real_escape_string($data['id']);
    $name = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $course = $conn->real_escape_string($data['course']);
    $phone = $conn->real_escape_string($data['phone']);

    $sql = "UPDATE students SET name='$name', email='$email', course='$course', phone='$phone' WHERE id='$id'";

    if($conn->query($sql)){
        echo json_encode(["status"=>true,"message"=>"Student updated successfully"]);
    }else{
        echo json_encode(["status"=>false,"message"=>"Database update failed"]);
    }
}else{
    echo json_encode(["status"=>false,"message"=>"All fields required"]);
}

$conn->close();
?>