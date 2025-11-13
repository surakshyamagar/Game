<?php

session_start();

// read json string data from fronend
$data = json_decode(file_get_contents("php://input"), true); // file_get_contents("php://input") = read whatever jsonstring send to it ....json_decode(..., true) = takw jason text nad conver it to php array

// extract usernme nad pw , if missing empty
$username = $data['username'] ?? ''; 
$password = $data['password'] ?? '';

// check validation
if (empty($username)|| empty($password)){
    echo json_encode([ // sends json reply to frontend
        'status' => 'error',
        'message' => 'Please fill in both username and password.'
    ]);
    exit;
}

// 1. creats text differntly, {
//   "renu": "1234",
//   "sita": "1111"
// }
$file = 'users.txt';

// 2. Load existing users (if any) array
$users=[]; // ARRRAY
if (file_exists($file)){
    $fileTxt = file_get_contents($file);
    $users = json_decode($fileTxt, true) ?? []; // convert json string to php array
}

// 3 Check if username already exists
if (isset($users[$username])){
    echo json_encode([ // echo = sends output to browser/ frontend... and json_encode= php rrray to json string
         'status' => 'error',
        'message' => 'Username already exists. Please choose another.'
    ]);
    exit;
}

// Add new user
$users[$username] = password_hash($password, PASSWORD_DEFAULT);
// $users[$username] = $password; // in arry (users) = create new key (username) with value (pw)

// Save users back to file
file_put_contents($file, json_encode($users)); // convert arry to string nad save ib text

// Send success response to frontend
echo json_encode([
    'status' => 'success',
    'message' => 'User registered successfully!'
]);
?>