<?php

$conn = new mysqli("localhost", "root", "", "beauty_salon_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $service_id = $_POST['service_id'];
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];

    $sql = "INSERT INTO appointments 
    (full_name, email, phone, service_id, appointment_date, appointment_time) 
    VALUES ('$name', '$email', '$phone', '$service_id', '$date', '$time')";

    if ($conn->query($sql) === TRUE) {
        echo "Appointment booked successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>