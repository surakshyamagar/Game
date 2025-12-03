<?php
// db.php - database connection file

$host     = 'localhost';
$dbname   = 'bananaGame';
$user     = 'root';      // default XAMPP user
$password = '';          // default no password

// Create connection (MySQLi)
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode([
        'status'  => 'error',
        'message' => 'Database connection failed: ' . $conn->connect_error
    ]));
}
?>
