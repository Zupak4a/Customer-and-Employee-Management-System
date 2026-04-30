<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'condb.php';

// ดึงข้อมูลจากตารางพนักงาน (ตรวจสอบชื่อตารางใน SQL ของคุณด้วย)
$sql = "SELECT emp_id, username, role FROM employees";
$result = $conn->query($sql);

$employees = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
}

echo json_encode($employees);
$conn->close();
?>