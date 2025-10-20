<?php
$servername = "localhost";
$username = "root";   // change if your MySQL user is different
$password = "";       // enter your MySQL password if set
$dbname = "workout_tracker";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
