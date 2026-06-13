<?php
// Password yang mau kamu pakai
$pass_asli = "admin123";
$hash = password_hash($pass_asli, PASSWORD_DEFAULT);

echo "Copy hash ini ke database kamu: <br><br> <b>" . $hash . "</b>";
?>