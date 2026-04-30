<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

// นับจำนวนลูกค้าทั้งหมด
$sql_customers = "SELECT COUNT(*) as total FROM customers";
$res_customers = $conn->query($sql_customers);
$total_customers = $res_customers->fetch_assoc()['total'];

// นับจำนวนพนักงาน (Admin/Staff)
$sql_employees = "SELECT COUNT(*) as total FROM employees";
$res_employees = $conn->query($sql_employees);
$total_employees = $res_employees->fetch_assoc()['total'];

// ส่งข้อมูลกลับเป็น JSON
echo json_encode([
    "total_customers" => $total_customers,
    "total_employees" => $total_employees,
    "db_status" => "Connected"
]);

$conn->close();
?>