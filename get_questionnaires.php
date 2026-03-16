<?php
header("Content-Type: application/json");
include 'includes/config.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {
    echo json_encode(["status" => "error", "message" => "ID required"]);
    exit;
}

$stmt = $conn->prepare(
    "SELECT id, title, questionnaire_type, questions
     FROM questionnaires WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Not found"]);
    exit;
}

$row = $result->fetch_assoc();

echo json_encode([
    "id" => $row['id'],
    "title" => json_decode($row['title']),
    "questionnaire_type" => $row['questionnaire_type'],
    "questions" => json_decode($row['questions'])
]);

$conn->close();
