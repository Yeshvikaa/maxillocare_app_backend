<?php
header("Content-Type: application/json");
include "includes/config.php";

$data = json_decode(file_get_contents("php://input"), true);

$patient_id = $data['patient_id'] ?? null;
$patient_name = $data['patient_name'] ?? null;
$doctor_name = $data['doctor_name'] ?? null;
$appointment_date = $data['appointment_date'] ?? null;
$appointment_time = $data['appointment_time'] ?? null;
$notes = $data['notes'] ?? null;
$status = $data['status'] ?? "pending";

if (!$patient_id || !$appointment_date || !$appointment_time) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields"
    ]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO appointments
    (patient_id, patient_name, doctor_name, appointment_date, appointment_time, notes, status)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "issssss",
    $patient_id,
    $patient_name,
    $doctor_name,
    $appointment_date,
    $appointment_time,
    $notes,
    $status
);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Appointment created",
        "appointment_id" => $conn->insert_id
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>