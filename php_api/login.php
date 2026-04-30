<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

$data = json_decode(file_get_contents("php://input"));

if (!empty($data->username) && !empty($data->password)) {
    $user = $conn->real_escape_string($data->username);
    $pass = $conn->real_escape_string($data->password);

    // ตรวจสอบข้อมูลจากตาราง employees
    $sql = "SELECT emp_id, emp_name, role FROM employees WHERE username = '$user' AND password = '$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // ส่งสถานะความสำเร็จและ Role กลับไปให้ Vue.js
        echo json_encode([
            "status" => "success",
            "message" => "เข้าสู่ระบบสำเร็จ",
            "user" => [
                "name" => $row['emp_name'],
                "role" => $row['role']
            ]
        ]);
    } else {
        echo json_encode(["status" => "error", "message" => "Username หรือ Password ไม่ถูกต้อง"]);
    }
}
$conn->close();
?>