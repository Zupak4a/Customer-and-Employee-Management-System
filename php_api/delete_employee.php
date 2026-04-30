<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
include 'condb.php';

$data = json_decode(file_get_contents("php://input"));

if (isset($data->emp_id)) {
    $id = $conn->real_escape_string($data->emp_id);
    
    // ตรวจสอบชื่อตารางและชื่อคอลัมน์ให้ตรงกับ Database labb ของคุณ
    $sql = "DELETE FROM employees WHERE emp_id = '$id'";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "ลบพนักงานเรียบร้อย"]);
    } else {
        echo json_encode(["status" => "error", "message" => $conn->error]);
    }
}
$conn->close();
?>