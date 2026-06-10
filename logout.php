<?php
session_start();
session_unset();
session_destroy();
header("Location: homeuser.php");
exit;
?>