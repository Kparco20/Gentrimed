<?php
$servername = "localhost";
$username = "gentrimed.it";   // default for XAMPP
$password = "p@ssw0rd1";       // default is empty
$dbname = "gentrimed_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
