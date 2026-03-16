<?php
header("Content-Type: application/json");
include 'includes/config.php';

/* 1️⃣ Read JSON input */
$data = json_decode(file_get_contents("php://input"), true);
$fullName = $data['full_name'] ?? '';

if (empty($fullName)) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient full name is required"
    ]);
    exit;
}

/* 2️⃣ Get patient info from patients table */
$stmt = $conn->prepare(
    "SELECT id, full_name, phone, email, case_type, surgery_date, medical_history
     FROM patients 
     WHERE full_name = ?"
);
$stmt->bind_param("s", $fullName);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient not found"
    ]);
    exit;
}

$patient = $result->fetch_assoc();

/* 3️⃣ Fetch images from dental_images table */
$stmt2 = $conn->prepare(
    "SELECT id, image_path, uploaded_at,ai_remarks
     FROM dental_images
     WHERE full_name = ?
     ORDER BY uploaded_at DESC"
);
$stmt2->bind_param("s", $fullName);
$stmt2->execute();
$result2 = $stmt2->get_result();

$images = [];

while ($row = $result2->fetch_assoc()) {
    $images[] = [
        "id" => $row['id'],
        "image_path" => $row['image_path'],
        "uploaded_at" => $row['uploaded_at'],
        "ai_remarks" => $row['ai_remarks']
    ];
}

/* 4️⃣ Final response */
echo json_encode([
    "status" => "success",
    "patient_id" => $patient['id'],
    "patient_name" => $patient['full_name'],   // matches Android model
    "phone" => $patient['phone'],
    "email" => $patient['email'],
    "case_type" => $patient['case_type'] ?? "General Checkup",
    "surgery_date" => $patient['surgery_date'] ?? "Not Scheduled",
    "medical_history" => $patient['medical_history'] ?? "No medical history recorded",
    "images" => $images
]);

$conn->close();
?>