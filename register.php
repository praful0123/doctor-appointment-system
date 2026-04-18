<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "doctor_app"); // Naam 'doctor_app' hi rehne dein

$data = json_decode(file_get_contents("php://input"));

if ($data) {
    $name = $data->name;
    $email = $data->email;
    $password = $data->password;

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "User Registered Successfully"]);
    } else {
        echo json_encode(["message" => "Error: " . $conn->error]);
    }
}
