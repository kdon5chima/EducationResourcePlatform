<?php
$password = '1234567'; // CHANGE THIS PASSWORD
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
echo $hashed_password;
?>