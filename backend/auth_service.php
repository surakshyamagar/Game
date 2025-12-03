<?php
// auth_service.php
session_start();
header('Content-Type: application/json');

// 1) Connect to database
require 'db.php';

// 2) Get username and password from frontend (form-encoded)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// 3) Basic validation
if (trim($username) === '' || $password === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Username and password are required.'
    ]);
    $conn->close();
    exit;
}

// 4) Find user by username
$sql = "SELECT id, password_hash FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $passwordHash = $row['password_hash'];

    // 5) Check password
    if (password_verify($password, $passwordHash)) {
        $_SESSION['username'] = $username;

        echo json_encode([
            'status'  => 'success',
            'message' => 'Login successful.'
        ]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => 'Invalid username or password.'
        ]);
    }
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Invalid username or password.'
    ]);
}

$stmt->close();
$conn->close();
?>
