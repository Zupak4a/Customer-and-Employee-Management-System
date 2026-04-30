<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

// รับข้อมูล JSON ที่ส่งมาจาก axios.post
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->customer_id)) {
    $id = $conn->real_escape_string($data->customer_id);

    // คำสั่งลบข้อมูลโดยระบุ customer_id
    $sql = "DELETE FROM customers WHERE customer_id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // เพิ่ม "status" => "success" เพื่อให้ Vue ตรวจสอบได้
        echo json_encode([
            "status" => "success",
            "message" => "ลบข้อมูลลูกค้าเรียบร้อยแล้ว"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "ไม่สามารถลบข้อมูลได้: " . $conn->error
        ]);
    }
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "ส่งข้อมูลไม่ถูกต้อง (ไม่พบ ID)"
    ]);
}

$conn->close();
?>