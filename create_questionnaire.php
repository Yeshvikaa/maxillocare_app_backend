<?php
header("Content-Type: application/json");
include 'includes/config.php';

$data = json_decode(file_get_contents("php://input"), true);

$title = json_encode($data['title']);
$type = $data['questionnaire_type'];
$questions = json_encode($data['questions']);

$stmt = $conn->prepare(
    "INSERT INTO questionnaires (title, questionnaire_type, questions)
     VALUES (?, ?, ?)"
);

$stmt->bind_param("sss", $title, $type, $questions);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}

$stmt->close();
$conn->close();
?>
