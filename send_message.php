<?php
header("Content-Type: application/json");
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

$sender_id = $data['sender_id'] ?? 0;
$receiver_id = $data['receiver_id'] ?? 0;
$patient_id = $data['patient_id'] ?? 0;
$message = $data['message'] ?? '';
$is_doctor_sender = $data['is_doctor_sender'] ?? 0;

if (!$sender_id || !$receiver_id || !$patient_id || !$message) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

$stmt = $conn->prepare("
    INSERT INTO messages (sender_id, receiver_id, patient_id, message, is_doctor_sender) 
    VALUES (?, ?, ?, ?, ?)
");
$stmt->bind_param("iiiis", $sender_id, $receiver_id, $patient_id, $message, $is_doctor_sender);
$success = $stmt->execute();

if ($success) {
    echo json_encode([
        "status" => "success",
        "id" => $conn->insert_id,
        "sender_id" => $sender_id,
        "receiver_id" => $receiver_id,
        "patient_id" => $patient_id,
        "message" => $message,
        "is_doctor_sender" => (bool)$is_doctor_sender,
        "sent_at" => date("Y-m-d H:i:s")
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to send message"]);
}
