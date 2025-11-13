<?php
// score_service.php
session_start();

// 1) Read data from POST/html/gamepage
$username   = $_POST['username']   ?? 'unknown';
$score      = isset($_POST['score']) ? (int)$_POST['score'] : 0;
$difficulty = $_POST['difficulty'] ?? 'unknown';

// 2) If score is 0 or less, do NOT save
if ($score <= 0) {
    echo json_encode([
        'status'  => 'error',
        'message' => 'Score 0 cannot be saved. Please get some points first.'
    ]);
    exit;
}

// 3) File where we store all scores as JSON cretae
$file = 'scores.txt';

// 4) Start with an empty list (array) and hols all score records
$allScores = [];

// display all records if there
// If file already exists, load existing scores
if (file_exists($file)) {
    $json = file_get_contents($file);             // read text from file
    $allScores = json_decode($json, true) ?? []; // JSON text -> PHP array
}

// 5) Create one new score record
$newRecord = [
    'username'   => $username,
    'difficulty' => $difficulty,
    'score'      => $score,
    'time'       => date("Y-m-d H:i:s")
];

// 6) Add this record to the end of the list
$allScores[] = $newRecord; //[ ]push to end new one to old one

// 7) Save back to file (scorec.tetx) as  JSON 
file_put_contents($file, json_encode($allScores, JSON_PRETTY_PRINT));

// 8) Reply to frontend
echo json_encode([
    'status'  => 'success',
    'message' => 'Score saved successfully!'
]);
?>
