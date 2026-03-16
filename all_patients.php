<?php
header("Content-Type: application/json");
include 'includes/config.php';

// Query to fetch all patient names
$sql = "SELECT patient_name FROM dental_images";
$result = $conn->query($sql);

$patients = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $patients[] = $row;
    }

    echo json_encode([
        "status" => "success",
        "data" => $patients
    ]);
} else {
    echo json_encode([
        "status" => "success",
        "data" => []
    ]);
}

$conn->close();
?>
