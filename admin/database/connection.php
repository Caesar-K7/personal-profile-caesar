<?php
$server = "localhost";
$name = "root";
$pass = "";
$db = "personal-profile-caesar";

$conn = new mysqli($server,$name,$pass,$db);

if($conn->connect_error){
    die("connection failed: " . $conn->connect_error);
}