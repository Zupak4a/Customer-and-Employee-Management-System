<?php
include 'condb.php';
header('Content-Type: application/json');

// รับข้อมูลที่ส่งมาจาก Vue (axios.post)
$data = json_decode(file_get_contents("php://input"));

// ตรวจสอบว่ามีข้อมูลส่งมาครบถ้วน
if (!empty($data->customer_id) && !empty($data->firstName)) {
    $id = $conn->real_escape_string($data->customer_id);
    $fName = $conn->real_escape_string($data->firstName);
    $lName = $conn->real_escape_string($data->lastName);
    $phone = $conn->real_escape_string($data->phone);
    $user = $conn->real_escape_string($data->username);

    // คำสั่ง Update ข้อมูลตาม ID
    $sql = "UPDATE customers SET 
            firstName = '$fName', 
            lastName = '$lName', 
            phone = '$phone', 
            username = '$user' 
            WHERE customer_id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // ส่งผลลัพธ์กลับเป็น JSON รูปแบบที่ Vue รอรับอยู่
        echo json_encode([
            "status" => "success", 
            "message" => "แก้ไขข้อมูลลูกค้าเรียบร้อยแล้ว"
        ]);
    } else {
        echo json_encode([
            "status" => "error", 
            "message" => "ไม่สามารถแก้ไขได้: " . $conn->error
        ]);
    }
} else {
    // กรณีข้อมูลส่งมาไม่ครบ
    echo json_encode([
        "status" => "error", 
        "message" => "ข้อมูลไม่ครบถ้วน (ID หรือชื่อหาย)"
    ]);
}

$conn->close();
?>