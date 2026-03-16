<?php
header("Content-Type: application/json");
include 'config.php';

$patientId = $_GET['patient_id'] ?? 0;

if (!$patientId) {
    echo json_encode(["status" => "error", "message" => "Patient ID required"]);
    exit;
}

$stmt = $conn->prepare("
    SELECT m.*, u.full_name as sender_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE m.patient_id = ?
    ORDER BY m.sent_at ASC
");
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        "id" => (int)$row['id'],
        "sender_id" => (int)$row['sender_id'],
        "receiver_id" => (int)$row['receiver_id'],
        "patient_id" => (int)$row['patient_id'],
        "message" => $row['message'],
        "is_read" => (bool)$row['is_read'],
        "is_doctor_sender" => (bool)$row['is_doctor_sender'],
        "sent_at" => $row['sent_at']
    ];
}

echo json_encode($messages);
