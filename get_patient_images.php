<?php
header("Content-Type: application/json");
include 'includes/config.php';

/* 1️⃣ Read JSON input */
$data = json_decode(file_get_contents("php://input"), true);
$patientName = $data['patient_name'] ?? '';

if (empty($patientName)) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient name is required"
    ]);
    exit;
}

/* 2️⃣ Fetch images for this patient */
$query = $conn->prepare(
    "SELECT id, uploaded_at 
     FROM dental_images 
     WHERE patient_name = ?
     ORDER BY uploaded_at DESC"
);
$query->bind_param("s", $patientName);
$query->execute();
$result = $query->get_result();

$images = [];
while ($row = $result->fetch_assoc()) {
    $images[] = [
        "patient_id" => $row['id'],   // ✅ name changed here
        "uploaded_at" => $row['uploaded_at']
    ];
}

/* 3️⃣ Response */
echo json_encode([
    "status" => "success",
    "patient_name" => $patientName,
    "total_images" => count($images),
    "images" => $images
]);

$conn->close();
?>
