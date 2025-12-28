<?php
// config.php
$servername = "localhost";
$username = "root"; // your DB username
$password = "";     // your DB password
$database = "internshipfinder";

$conn = new mysqli($servername, $username, $password, $database);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}
?>
