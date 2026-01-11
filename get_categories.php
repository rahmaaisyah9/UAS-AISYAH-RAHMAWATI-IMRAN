<?php
include 'db_connect.php'; 

$sql = "SELECT * FROM Categories";
$result = $conn->query($sql);

$categories = array();

if ($result->num_rows > 0) {

    while($row = $result->fetch_assoc()) {
        $categories[] = $row; 
    }
    http_response_code(200); 
    
} else {

    http_response_code(200); 

}

echo json_encode($categories);

$conn->close(); 
?>