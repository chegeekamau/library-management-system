<?php
$host = "127.0.0.1";
$user = "root";
$password = "";
$database = "library_db";
$port = 3306;

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>