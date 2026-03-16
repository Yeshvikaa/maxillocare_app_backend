<?php
header("Content-Type: application/json");
include 'includes/config.php';

$result = $conn->query("SELECT id, title, questionnaire_type, questions FROM questionnaires");

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = [
        "id" => $row['id'],
        "title" => json_decode($row['title']),
        "questionnaire_type" => $row['questionnaire_type'],
        "questions" => json_decode($row['questions'])
    ];
}

echo json_encode($data);
$conn->close();
?>
