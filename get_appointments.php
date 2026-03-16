<?php
header("Content-Type: application/json");
include "includes/config.php";

$sql = "
    SELECT 
        a.id,
        a.patient_id,
        p.full_name AS patient_name,
        a.appointment_date,
        a.appointment_time,
        a.status,
        a.notes
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
";

$result = $conn->query($sql);

$appointments = [];

while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

echo json_encode($appointments);
$conn->close();
