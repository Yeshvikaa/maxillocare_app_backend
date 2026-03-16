<?php
header('Content-Type: application/json');
include 'includes/config.php';

if (!isset($_GET['questionnaire_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Questionnaire ID required']);
    exit;
}

$questionnaire_id = intval($_GET['questionnaire_id']);

// Fetch questionnaire JSON to get questions
$qSql = "SELECT questions FROM questionnaires WHERE id = ?";
$qStmt = $conn->prepare($qSql);
$qStmt->bind_param("i", $questionnaire_id);
$qStmt->execute();
$qResult = $qStmt->get_result();
if (!$qRow = $qResult->fetch_assoc()) {
    echo json_encode(['status' => 'error', 'message' => 'Questionnaire not found']);
    exit;
}

$questions_json = json_decode($qRow['questions'], true);
$questions_map = [];
foreach ($questions_json as $q) {
    $questions_map[$q['id']] = [
        'en' => $q['en'] ?? '',
        'ta' => $q['ta'] ?? ''
    ];
}

// Fetch responses with patient names
$sql = "
    SELECT qr.id AS response_id, qr.responses, qr.created_at,
           p.id AS patient_id, p.full_name AS patient_name
    FROM questionnaire_responses qr
    LEFT JOIN patients p ON qr.patient_id = p.id
    WHERE qr.questionnaire_id = ?
    ORDER BY qr.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $questionnaire_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $raw_responses = json_decode($row['responses'], true);
    $responses = [];

    // Reorder: question first, then answer
    foreach ($raw_responses as $resp) {
        $qid = $resp['question_id'];
        $responses[] = [
            'question_id' => $qid,
            'question_en' => $questions_map[$qid]['en'] ?? '',
            'question_ta' => $questions_map[$qid]['ta'] ?? '',
            'answer' => $resp['answer'] ?? ''
        ];
    }

    $row['responses'] = $responses;
    $data[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $data]);
?>