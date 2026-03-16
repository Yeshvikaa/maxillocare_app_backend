<?php
header("Content-Type: application/json");
include 'includes/config.php';

$response = [];

$sql = "SELECT id, full_name, phone, email FROM patients";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        $response[] = $row;
    }

    echo json_encode($response);

} else {
    echo json_encode([]);
}

$conn->close();
?>
