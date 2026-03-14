<?php
$host = "localhost";
$username = "root";
$password = "root";
$database = "student_management";

$conn = new mysqli($host, $username, $password, $database);

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>