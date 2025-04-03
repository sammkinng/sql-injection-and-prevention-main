<?php

// Database connection details
$server   = "localhost";       
$username = "root";           
$password = "Strong@1234";               
$database = "mydatabase";      

// Connect to MySQL database
$conn = new mysqli($server, $username, $password, $database);


$uname = $_GET['uname'];
$pass = $_GET['pass'];
if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}

// echo 'connect succes';

$sql = "SELECT * FROM login_details WHERE username = '$uname' AND password = '$pass'";
$result = mysqli_query($conn, $sql);
$check = mysqli_fetch_array($result);

if(isset($check)){
	echo '<h1>Connection is successful</h1>';
}
else {
	echo '<h1>Connection failed.</h1><p>Wrong user credentials</p>';
}

?>
