<?php
// read_scores.php
header('Content-Type: application/json');

// 1) Connect to DB
require 'db.php';

// 2) Get all scores (latest first)
$entries = [];
$sqlEntries = "SELECT username, difficulty, score, created_at 
               FROM scores
               ORDER BY created_at DESC";
$result = $conn->query($sqlEntries);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $entries[] = [
            'username'   => $row['username'],
            'difficulty' => $row['difficulty'],
            'score'      => (int)$row['score'],
            // frontend expects field name "time"
            'time'       => $row['created_at']
        ];
    }
}

// 3) Build totals per username
$totals = [];
$sqlTotals = "SELECT username, SUM(score) AS total_score
              FROM scores
              GROUP BY username";
$resultTotals = $conn->query($sqlTotals);

if ($resultTotals) {
    while ($row = $resultTotals->fetch_assoc()) {
        $user = $row['username'];
        $totals[$user] = (int)$row['total_score'];
    }
}

$conn->close();

// 4) Send JSON back
echo json_encode([
    'entries' => $entries,
    'totals'  => $totals
]);
?>
