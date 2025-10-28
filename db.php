<?php
// db.php
$host = "sql100.yzz.me";   // usually localhost in XAMPP
$user = "yzzme_40267404";        // default MySQL user
$pass = "BMAPP000";            // default empty password in XAMPP
$db   = "yzzme_40267404_bmapp123";  // create this database in phpMyAdmin

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode([
        "success" => false,
        "message" => "Database connection failed: " . $conn->connect_error
    ]));
}
?>
