<?php
// File: get_patient_appointments.php

header("Content-Type: application/json");
include 'includes/config.php';

// 2. Get patient name from POST or GET
$patient_name = '';
if (isset($_GET['patient_name'])) {
    $patient_name = $_GET['patient_name'];
} elseif (isset($_POST['patient_name'])) {
    $patient_name = $_POST['patient_name'];
}

if (empty($patient_name)) {
    echo json_encode([
        "success" => false,
        "message" => "Patient name is required"
    ]);
    exit();
}

// 3. Prepare SQL query to fetch appointments
$sql = "SELECT appointment_date, appointment_time, status 
        FROM appointments 
        WHERE patient_name = ? 
        ORDER BY appointment_date DESC, appointment_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $patient_name);
$stmt->execute();
$result = $stmt->get_result();

// 4. Fetch data
$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = [
        "appointment_date" => $row['appointment_date'],
        "appointment_time" => $row['appointment_time'],
        "status" => $row['status']
    ];
}

// 5. Return response
if (count($appointments) > 0) {
    echo json_encode($appointments); // <-- just return the array
} else {
    echo json_encode([]); // empty array if no appointments
}

$stmt->close();
$conn->close();
?>