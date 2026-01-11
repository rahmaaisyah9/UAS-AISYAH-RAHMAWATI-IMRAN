<?php
// File: inventaris-api-php/create_item.php
include 'db_connect.php'; 


$data = json_decode(file_get_contents("php://input"));

if(isset($data->item_name) && isset($data->stock_quantity) && isset($data->category_id) && isset($data->supplier_id)) {
    

    $name = $conn->real_escape_string($data->item_name);
    $stock = (int)$data->stock_quantity; 
    $cat_id = (int)$data->category_id;
    $sup_id = (int)$data->supplier_id;
    $desc = isset($data->description) ? $conn->real_escape_string($data->description) : "";

    $date = isset($data->purchase_date) ? "'".$conn->real_escape_string($data->purchase_date)."'" : "NOW()";


    $sql = "INSERT INTO Items (item_name, description, stock_quantity, category_id, supplier_id, purchase_date) 
            VALUES ('$name', '$desc', $stock, $cat_id, $sup_id, $date)";

    if ($conn->query($sql) === TRUE) {
        http_response_code(201); 
        echo json_encode(array("message" => "Barang berhasil ditambahkan.", "id" => $conn->insert_id));
    } else {
        http_response_code(500); 
  
        echo json_encode(array("message" => "Gagal menambahkan barang.", "error" => $conn->error)); 
    }
} else {
    http_response_code(400); 
    echo json_encode(array("message" => "Input wajib (Nama, Stok, Kategori ID, Supplier ID) tidak lengkap."));
}

$conn->close(); 
?>