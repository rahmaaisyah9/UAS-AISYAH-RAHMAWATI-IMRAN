<?php

include 'db_connect.php'; 


$sql = "SELECT i.*, c.category_name, s.supplier_name
        FROM Items i
        JOIN Categories c ON i.category_id = c.category_id
        JOIN Suppliers s ON i.supplier_id = s.supplier_id
        ORDER BY i.item_id DESC";

$result = $conn->query($sql);

$items = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $items[] = $row; 
    }
    http_response_code(200); 
} else {
    http_response_code(200); 
}

echo json_encode($items);

$conn->close(); 
?>