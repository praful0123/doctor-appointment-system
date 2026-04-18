<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

// Database naam wahi rakhein jo phpMyAdmin mein hai (doctor_app)
$conn = new mysqli("localhost", "root", "", "doctor_app");

if (isset($_GET['user_id'])) {
    $user_id = $_GET['user_id'];

    // User ID ke hisaab se appointments nikalein
    $sql = "SELECT * FROM appointments WHERE user_id = '$user_id' ORDER BY id DESC";
    $result = $conn->query($sql);

    $appointments = [];
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }

    echo json_encode($appointments);
} else {
    echo json_encode(["message" => "User ID missing"]);
}
