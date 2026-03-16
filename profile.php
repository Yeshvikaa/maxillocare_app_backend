<?php
header("Content-Type: application/json");
include 'includes/config.php';

// Get patient_id from GET request (optional)
$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;

// If no patient_id provided, fetch logged-in user based on a token (optional)
// For now, we'll just fetch by ID if provided
if($patient_id > 0) {
    $stmt = $conn->prepare("SELECT id, full_name, email, phone, role FROM users WHERE id = ?");
    $stmt->bind_param("i", $patient_id);
} else {
    // Example: return first patient in table (or your own ID logic)
    $stmt = $conn->prepare("SELECT id, full_name, email, phone, role FROM users WHERE role='patient' LIMIT 1");
}

$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo json_encode($user);
} else {
    echo json_encode(["error" => "User not found"]);
}

$stmt->close();
$conn->close();
?>
