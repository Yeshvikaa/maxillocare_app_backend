<?php
header("Content-Type: application/json");
include 'includes/config.php';

$data = json_decode(file_get_contents("php://input"), true);

$patient_id = $data['patient_id'] ?? '';
$questionnaire_id = $data['questionnaire_id'] ?? '';
$responses = $data['responses'] ?? [];

if (!$patient_id || !$questionnaire_id || empty($responses)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid input"
    ]);
    exit;
}

$stmt = $conn->prepare(
    "INSERT INTO questionnaire_responses
     (patient_id, questionnaire_id, responses)
     VALUES (?, ?, ?)"
);

$responsesJson = json_encode($responses);
$stmt->bind_param("iis", $patient_id, $questionnaire_id, $responsesJson);

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Response submitted"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Submission failed"
    ]);
}

$conn->close();
