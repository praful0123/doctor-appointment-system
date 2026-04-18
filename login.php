<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

// Database connection
$conn = new mysqli("localhost", "root", "", "doctor_app");

// Get JSON data from Vue.js
$data = json_decode(file_get_contents("php://input"));

if ($data) {
    $email = $data->email;
    $password = $data->password;

    // Login ke liye SELECT query honi chahiye, INSERT nahi
    $result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Login success response
        echo json_encode(["success" => true, "data" => $user]);
    } else {
        // Login fail response
        echo json_encode(["success" => false, "message" => "Invalid Credentials"]);
    }
}
