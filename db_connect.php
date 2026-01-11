<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "db_inventaris_ta"; 


$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die(json_encode(array("message" => "Koneksi database gagal: " . $conn->connect_error)));
}


header("Content-Type: application/json; charset=UTF-8");

?>