<?php
$hostname = "localhost";
$db_user  = "root";
$db_pass  = "";          // keep your password if you set one
$db_name  = "lib_hehe";  // <-- your actual DB name

$db_conn = mysqli_connect($hostname, $db_user, $db_pass, $db_name);

// if connection fails, stop and show error
if (!$db_conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
