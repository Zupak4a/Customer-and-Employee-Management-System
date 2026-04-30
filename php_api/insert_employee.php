<?php

include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");
$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username)) {
    $user = $conn->real_escape_string($data->username);
    $pass = $conn->real_escape_string($data->password);
    $sql = "INSERT INTO employees (username, password, role) VALUES ('$user', '$pass', 'admin')";
    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "เพิ่มสำเร็จ"]);
    }
}
$conn->close();
?>