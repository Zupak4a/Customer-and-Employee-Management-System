<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

// คำสั่งดึงข้อมูลจากตาราง customers[cite: 2]
$sql = "SELECT customer_id, firstName, lastName, phone, username FROM customers";
$result = $conn->query($sql);

$customers = array();

// ตรวจสอบว่ามีข้อมูลหรือไม่ด้วย num_rows ของ mysqli
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

// ส่งออกเป็น JSON เพื่อให้ Vue.js นำไปแสดงผล
echo json_encode($customers);

// ปิดการเชื่อมต่อด้วย close() ของ mysqli
$conn->close();
?>