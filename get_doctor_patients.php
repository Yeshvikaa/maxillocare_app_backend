<?php
header('Content-Type: application/json');
include "includes/config.php";

$doctor_name = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $doctor_name = $data['doctor_name'] ?? '';
} else {
    $doctor_name = $_GET['doctor_name'] ?? '';
}

if (empty($doctor_name)) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT DISTINCT p.id, p.full_name, p.email, p.phone
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        WHERE a.doctor_name = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $doctor_name);
$stmt->execute();
$result = $stmt->get_result();

$patients = [];

while ($row = $result->fetch_assoc()) {
    $patients[] = [
        "id" => intval($row['id']),
        "full_name" => $row['full_name'],
        "email" => $row['email'],
        "phone" => $row['phone']
    ];
}

echo json_encode($patients);
?>