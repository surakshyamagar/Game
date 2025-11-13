<?php
// auth_service.php
session_start();

// 1) Get username and password sent from frontend (via POST form / fetch)
$username = $_POST['username'] ?? ''; // php array holds dtda from frontend automatically
$password = $_POST['password'] ?? '';

// 2) File where registered users are stored
$file = 'users.txt';

// 3) If file does not exist, no one is registered yet
if (!file_exists($file)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'No users registered yet.'
    ]);
    exit;
}

// 4) Load users from file (JSON -> PHP array)
$users = json_decode(file_get_contents($file), true) ?? [];

// 5) Check if this username exists AND password is correct
if (isset($users[$username]) && password_verify($password, $users[$username])) {
    $_SESSION['username'] = $username;   // store user in session
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid credentials!'
    ]);
}
?>
