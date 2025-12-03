<?php
// register_service.php
header('Content-Type: application/json');

// 1) Connect to database
require 'db.php';

// 2) Read JSON body from frontend
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// 3) Get username & password
$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

// 4) Basic validation
if ($username === '' || $password === '') {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Username and password are required.'
    ]);
    exit;
}

// 5) Check if username already exists
$sql = "SELECT id FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Username already taken
    echo json_encode([
        'status'  => 'error',
        'message' => 'Username already exists. Please choose another one.'
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// 6) Hash password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// 7) Insert new user
$insertSql = "INSERT INTO users (username, password_hash) VALUES (?, ?)";
$insertStmt = $conn->prepare($insertSql);
$insertStmt->bind_param("ss", $username, $passwordHash);

if ($insertStmt->execute()) {
    echo json_encode([
        'status'  => 'success',
        'message' => 'Registration successful! Please login.'
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Error saving user: ' . $conn->error
    ]);
}

$insertStmt->close();
$conn->close();
?>
