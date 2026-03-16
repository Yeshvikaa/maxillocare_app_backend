<?php
header("Content-Type: application/json");
include 'includes/config.php'; // DB connection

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

// Fetch only full_name
$stmt = $conn->prepare(
    "SELECT full_name 
     FROM users 
     WHERE email = ? AND role = 'patient'"
);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient not found"
    ]);
    exit;
}

$row = $result->fetch_assoc();

// Success (NAME ONLY)
echo json_encode([
    "status" => "success",
    "name" => $row['full_name']
]);

$stmt->close();
$conn->close();
?>
