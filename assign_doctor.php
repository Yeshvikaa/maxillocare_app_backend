<?php
header("Content-Type: application/json");
include 'includes/config.php';

$response = array();

$patient_id = $_POST['patient_id'] ?? null;
$doctor_id = $_POST['doctor_id'] ?? null;

if (!$patient_id || !$doctor_id) {
    $response["success"] = false;
    $response["message"] = "Missing patient_id or doctor_id";
    echo json_encode($response);
    exit();
}

$sql = "INSERT INTO patient_doctor (patient_id, doctor_id) 
        VALUES ('$patient_id', '$doctor_id')";

if (mysqli_query($conn, $sql)) {
    $response["success"] = true;
    $response["message"] = "Doctor assigned successfully";
} else {
    $response["success"] = false;
    $response["message"] = "Database error: " . mysqli_error($conn);
}

echo json_encode($response);
mysqli_close($conn);
?>