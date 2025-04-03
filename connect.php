<?php
function connect() {
    $server   = "localhost";
    $username = "root";
    $password = "Strong@1234";
    $database = "mydatabase";

    $conn = new mysqli($server, $username, $password, $database);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>
