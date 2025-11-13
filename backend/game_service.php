<?php
// game_service.php
session_start();

$action     = $_GET['action']     ?? ''; // new or chck send from frontend
$ans        = $_GET['ans']        ?? '';
$difficulty = $_GET['difficulty'] ?? 'easy'; // default easy

if ($action === 'new') {
    // Create a question based on difficulty
    $a = 0;
    $b = 0;
    $op = '+';
    $correct = 0;

    switch ($difficulty) {
        case 'easy':
            // small numbers, only +
            $a = rand(1, 10);
            $b = rand(1, 10);
            $op = '+';
            $correct = $a + $b;
            break;

        case 'medium':
            // bigger numbers, + or -
            $a = rand(5, 20);
            $b = rand(1, 15);
            $ops = ['+', '-'];
            $op = $ops[array_rand($ops)];
            if ($op === '+') {
                $correct = $a + $b;
            } else {
                $correct = $a - $b;
            }
            break;

        case 'hard':
            // mix of +, - and *
            $a = rand(2, 12);
            $b = rand(2, 12);
            $ops = ['+', '-', '*'];
            $op = $ops[array_rand($ops)];
            if ($op === '+') {
                $correct = $a + $b;
            } elseif ($op === '-') {
                $correct = $a - $b;
            } else {
                $correct = $a * $b;
            }
            break;

        default:
            // fallback to easy
            $a = rand(1, 10);
            $b = rand(1, 10);
            $op = '+';
            $correct = $a + $b;
    }

    // Save correct answer and difficulty in session array... so later user send answer.... compare to anser php gave 
    $_SESSION['correct']    = $correct;
    $_SESSION['difficulty'] = $difficulty;

    // Send question text to frontend
    echo json_encode([ // converts PHP array to JSON string.
        'question' => "$a $op $b = ?"
    ]);
    exit;
}

if ($action === 'check') {
    // Read correct answer and score from session
    // check value (php given above) of left ... either present or not in arry right side
    $correct = $_SESSION['correct'] ?? 0;
    $score   = $_SESSION['score']   ?? 0;

    // Convert answer to integer
    $ans = intval($ans);

    if ($ans === $correct) {
        $score++;
        $_SESSION['score'] = $score;
        echo json_encode([
            'message' => "Correct!",
            'score'   => $score
        ]);
    } else {
        echo json_encode([
            'message' => "Wrong! Correct answer: $correct",
            'score'   => $score
        ]);
    }
    exit;
}
?>
