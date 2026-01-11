<?php

include 'db_connect.php'; 

$data = json_decode(file_get_contents("php://input"));

if(isset($data->category_name) && !empty($data->category_name)) {
    
    $name = $conn->real_escape_string($data->category_name);
    $desc = isset($data->description) ? $conn->real_escape_string($data->description) : "";

    $sql = "INSERT INTO Categories (category_name, description) VALUES ('$name', '$desc')";

    if ($conn->query($sql) === TRUE) {

        http_response_code(201); 
        echo json_encode(array("message" => "Kategori berhasil ditambahkan.", "id" => $conn->insert_id));
    } else {
   
        http_response_code(500); 
        echo json_encode(array("message" => "Gagal menambahkan kategori."));
    }
} else {

    http_response_code(400); 
    echo json_encode(array("message" => "Nama kategori wajib diisi."));
}

$conn->close(); 
?>