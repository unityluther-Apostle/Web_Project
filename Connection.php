<?php
$server = "localhost";  
$username = "root";
$pass = "";            
$dbname = "test";
$port =3307;
// Connect to the database
$conn = mysqli_connect($server, $username, $pass, $dbname,$port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error()); // Removed $conn from the function
} else {
    echo "<h1>Connection successful!</h1>";
}
?>

