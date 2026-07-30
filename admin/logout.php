<?php
session_start();
session_destroy();
$msg='You have Successfuly Logged Out !';
header("Location:../index.php?msg=10");
?>