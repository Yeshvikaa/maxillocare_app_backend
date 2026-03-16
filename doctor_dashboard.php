<?php
header("Content-Type: application/json");
include 'includes/config.php';

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);
$email = $data['email'] ?? '';

// Validation
if (empty($email)) {
    echo json_encode([
        "status" => "error",
        "message" => "Email is required"
    ]);
    exit;
}

/* 1️⃣ Verify doctor */
$doctorQuery = $conn->prepare(
    "SELECT full_name FROM users WHERE email = ? AND role = 'doctor'"
);
$doctorQuery->bind_param("s", $email);
$doctorQuery->execute();
$doctorResult = $doctorQuery->get_result();

if ($doctorResult->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Doctor not found or unauthorized"
    ]);
    exit;
}

$doctor = $doctorResult->fetch_assoc();
$doctorName = $doctor['full_name'];

/* 2️⃣ Get ALL patients */
$patientQuery = $conn->prepare(
    "SELECT full_name FROM users WHERE role = 'patient'"
);
$patientQuery->execute();
$patientResult = $patientQuery->get_result();

$patients = [];
while ($row = $patientResult->fetch_assoc()) {
    $patients[] = $row['full_name'];
}

$totalPatients = count($patients);

/* 3️⃣ Final response */
echo json_encode([
    "status" => "success",
    "doctor_name" => $doctorName,
    "total_patients" => $totalPatients,
    "patients" => $patients
]);

$conn->close();
?>
