<?php 
$servername = "localhost";
$dbUsername = "rovo123";
$dbPassword = "123456789";
$dbName = "rovo_login";

$conn = mysqli_connect($servername, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " .mysqli_connect_error());
}