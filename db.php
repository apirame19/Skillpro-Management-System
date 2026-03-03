<?php
$host = "localhost";
$user = "root";      // change if needed
$pass = "";          // db password
$dbname = "skillpro";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
