<?php
session_start();
session_destroy();
$msg='Wrong username or password. Try again';
header("Location:index.php?msg=".$msg);
?>