<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "ho-telyu";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database Error");
}
?>