<?php
header("Content-Type: application/json");
include 'includes/config.php';

$response = array();

$sql = "SELECT id, full_name, email FROM users WHERE role = 'doctor'";
$result = mysqli_query($conn, $sql);

if ($result) {

    $doctors = array();

    while ($row = mysqli_fetch_assoc($result)) {
        $doctors[] = $row;
    }

    $response["success"] = true;
    $response["doctors"] = $doctors;

} else {
    $response["success"] = false;
    $response["message"] = "Failed to fetch doctors";
}

echo json_encode($response);
mysqli_close($conn);
?>