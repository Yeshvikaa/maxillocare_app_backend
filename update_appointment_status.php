<?php
header("Content-Type: application/json");
include "includes/config.php";

$id = $_GET['id'] ?? null;
$data = json_decode(file_get_contents("php://input"), true);
$status = $data['status'] ?? null;

if (!$id || !$status) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing parameters"
    ]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE appointments
    SET status = ?
    WHERE id = ?
");

$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Appointment status updated"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
