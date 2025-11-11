<?php
// $servername = "localhost";
// $username = "root";
// $password = "";
// $dbname = "student_db";

// $conn = new mysqli($servername, $username, $password, $dbname);

// if ($conn->connect_error) {
//     die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
// }


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8mb4");

