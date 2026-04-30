<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->firstName) && !empty($data->lastName)) {
    $fName = $conn->real_escape_string($data->firstName);
    $lName = $conn->real_escape_string($data->lastName);
    $phone = $conn->real_escape_string($data->phone);
    $user = $conn->real_escape_string($data->username);
    $pass = $conn->real_escape_string($data->password);

    // เพิ่มข้อมูลลงตาราง customers
    $sql = "INSERT INTO customers (firstName, lastName, phone, username, password) 
            VALUES ('$fName', '$lName', '$phone', '$user', '$pass')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "เพิ่มข้อมูลลูกค้าสำเร็จ"]);
    } else {
        echo json_encode(["status" => "error", "message" => "เกิดข้อผิดพลาด: " . $conn->error]);
    }
}
$conn->close();
?>