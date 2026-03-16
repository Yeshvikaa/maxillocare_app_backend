<?php
header("Content-Type: application/json");
include 'includes/config.php';

/* 1️⃣ Check email */
$email = $_POST['email'] ?? '';

if (empty($email)) {
    echo json_encode([
        "status" => "error",
        "message" => "Email is required"
    ]);
    exit;
}

/* 2️⃣ Verify patient */
$userQuery = $conn->prepare(
    "SELECT full_name FROM users WHERE email = ? AND role = 'patient'"
);
$userQuery->bind_param("s", $email);
$userQuery->execute();
$userResult = $userQuery->get_result();

if ($userResult->num_rows === 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Patient not found"
    ]);
    exit;
}

$user = $userResult->fetch_assoc();
$patientName = $user['full_name'];

/* 3️⃣ Check image */
if (!isset($_FILES['image'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Image not provided"
    ]);
    exit;
}

/* 4️⃣ Save image */
$uploadDir = "uploads/dental_images/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$imageName = time() . "_" . basename($_FILES["image"]["name"]);
$imagePath = $uploadDir . $imageName;

if (!move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to upload image"
    ]);
    exit;
}

/* 5️⃣ Insert into dental_images table */
$insertQuery = $conn->prepare(
    "INSERT INTO dental_images (patient_email, patient_name, image_path)
     VALUES (?, ?, ?)"
);
$insertQuery->bind_param("sss", $email, $patientName, $imagePath);
$insertQuery->execute();

/* 6️⃣ Success response */
echo json_encode([
    "status" => "success",
    "message" => "Image uploaded successfully",
    "patient_name" => $patientName,
    "image_path" => $imagePath
]);

$conn->close();
?>
