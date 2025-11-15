<?php
$servername = "localhost"; // Server name or IP address
$username = "root"; // MySQL username
$password = ""; // MySQL password
$dbname = "client"; // Database name
$port = 3307; 
// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);
// Check connection
if (!$conn) {
die("Connection failed: " . mysqli_connect_error());
}
?>