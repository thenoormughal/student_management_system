<?php
header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if(isset($data['name'],$data['email'],$data['course'],$data['phone'])){
    $name = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $course = $conn->real_escape_string($data['course']);
    $phone = $conn->real_escape_string($data['phone']);

    $sql = "INSERT INTO students (name,email,course,phone) VALUES ('$name','$email','$course','$phone')";

    if($conn->query($sql)){
        echo json_encode(["status"=>true,"message"=>"Student added successfully"]);
    }else{
        echo json_encode(["status"=>false,"message"=>"Database insert failed"]);
    }
}else{
    echo json_encode(["status"=>false,"message"=>"All fields required"]);
}

$conn->close();
?>