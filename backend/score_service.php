<?php
// score_service.php
session_start();
header('Content-Type: application/json');

// 1) Connect to database
require 'db.php';

// 2) Read data from POST (from game.html)
$username   = $_POST['username']   ?? 'unknown';
$score      = isset($_POST['score']) ? (int)$_POST['score'] : 0;
$difficulty = $_POST['difficulty'] ?? 'unknown';

// 3) If score is 0 or less, do NOT save
if ($score <= 0) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Score 0 cannot be saved. Please get some points first.'
    ]);
    $conn->close();
    exit;
}

// 4) Insert record into scores table
$sql = "INSERT INTO scores (username, difficulty, score) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $username, $difficulty, $score);

if ($stmt->execute()) {
    echo json_encode([
        'status'  => 'success',
        'message' => 'Score saved successfully!'
    ]);
} else {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Error saving score: ' . $conn->error
    ]);
}

$stmt->close();
$conn->close();
?>
