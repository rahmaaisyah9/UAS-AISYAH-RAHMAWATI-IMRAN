<?php
// File: inventaris-api-php/update_item.php
include 'db_connect.php'; 

// Ambil ID dari URL (Query Parameter)
$item_id = isset($_GET['id']) ? (int)$_GET['id'] : die(json_encode(array("message" => "Item ID tidak ditemukan.")));

// Ambil data JSON untuk update
$data = json_decode(file_get_contents("php://input"));

// Jika tidak ada data yang dikirim, hentikan proses
if(empty((array)$data)) {
    http_response_code(400);
    die(json_encode(array("message" => "Data untuk update tidak ditemukan.")));
}

$set_parts = array();

if(isset($data->item_name)) {
    $set_parts[] = "item_name = '" . $conn->real_escape_string($data->item_name) . "'";
}
if(isset($data->description)) {
    $set_parts[] = "description = '" . $conn->real_escape_string($data->description) . "'";
}
if(isset($data->stock_quantity)) {
    $set_parts[] = "stock_quantity = " . (int)$data->stock_quantity;
}

$sql = "UPDATE Items SET " . implode(", ", $set_parts) . " WHERE item_id = $item_id";

if (!empty($set_parts) && $conn->query($sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        http_response_code(200); 
        echo json_encode(array("message" => "Barang dengan ID $item_id berhasil diperbarui."));
    } else {
        http_response_code(200); 
        echo json_encode(array("message" => "Tidak ada perubahan data, atau ID tidak ditemukan."));
    }
} else if (empty($set_parts)) {
    http_response_code(400);
    echo json_encode(array("message" => "Tidak ada field yang valid untuk diperbarui."));
}
 else {
    http_response_code(500); 
    echo json_encode(array("message" => "Gagal memperbarui barang.", "error" => $conn->error));
}

$conn->close(); 
?>