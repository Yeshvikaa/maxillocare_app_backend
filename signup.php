<?php
header("Content-Type: application/json");
include 'includes/config.php';

$data = json_decode(file_get_contents("php://input"), true);

$full_name = $data['full_name'] ?? '';
$email     = $data['email'] ?? '';
$phone     = $data['phone'] ?? '';
$password  = $data['password'] ?? '';
$role      = $data['role'] ?? 'patient';

if (empty($full_name) || empty($email) || empty($phone) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Email already registered"
    ]);
    exit;
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$conn->begin_transaction();

try {

    // Insert into users
    $stmt = $conn->prepare(
        "INSERT INTO users (full_name, email, phone, password, role)
         VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param(
        "sssss",
        $full_name,
        $email,
        $phone,
        $hashed_password,
        $role
    );

    if (!$stmt->execute()) {
        throw new Exception("User signup failed");
    }

    // 🔥 Get inserted user id
    $user_id = $stmt->insert_id;

    // If patient → insert into patients with user_id
    if ($role === 'patient') {

        $patientStmt = $conn->prepare(
            "INSERT INTO patients (user_id, full_name, phone, email)
             VALUES (?, ?, ?, ?)"
        );

        $patientStmt->bind_param(
            "isss",
            $user_id,
            $full_name,
            $phone,
            $email
        );

        if (!$patientStmt->execute()) {
            throw new Exception("Patient table insert failed");
        }

        $patientStmt->close();
    }

    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Account created successfully",
        "user_id" => $user_id   // 🔥 RETURN THIS
    ]);

} catch (Exception $e) {

    $conn->rollback();

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

$stmt->close();
$conn->close();
?>