<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "doctor_app");

$data = json_decode(file_get_contents("php://input"));

if ($data) {
    $user_id = $data->user_id;
    $doctor_name = $data->doctor_name;
    $date = $data->date;
    $time = $data->time;

    $sql = "INSERT INTO appointments (user_id, doctor_name, date, time) VALUES ('$user_id', '$doctor_name', '$date', '$time')";

    if ($conn->query($sql)) {
        echo json_encode(["message" => "Appointment Booked!"]);
    } else {
        echo json_encode(["message" => "Booking failed"]);
    }
}
