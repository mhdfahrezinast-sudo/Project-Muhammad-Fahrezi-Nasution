<?php
$host = "localhost";
$user = "root";
$pass = "WkFxLWtsDbaBC7Gt";
$db = "ho-telyu";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Database Error");
}
?>