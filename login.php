<?php
require 'connect.php';

function login($uname, $pass) {
    $conn = connect();  // ✅ get the connection

    $sql = "SELECT * FROM login_details WHERE username = '$uname' AND password = '$pass'";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "<pre>Query Error: " . mysqli_error($conn) . "</pre>";
        return false;
    }

    $check = mysqli_fetch_array($result);

    if (isset($check)) {
        return true;
    } else {
        return false;
    }
}
?>
