<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

$sql = "SELECT customer_id, firstName, lastName, phone, username FROM customers";
$result = $conn->query($sql);

$customers = array();

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

echo json_encode($customers);

// ปิดการเชื่อมต่อด้วย close() ของ mysqli
$conn->close();
?>