<?php
$servername = "localhost"; 
$username = "root";
$password = "yourpassword";
$dbname = "inventory";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "Connected successfully using MySQLi!";

?>