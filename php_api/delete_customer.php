<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");


$data = json_decode(file_get_contents("php://input"));

if (!empty($data->customer_id)) {
    $id = $conn->real_escape_string($data->customer_id);


    $sql = "DELETE FROM customers WHERE customer_id = '$id'";

    if ($conn->query($sql) === TRUE) {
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