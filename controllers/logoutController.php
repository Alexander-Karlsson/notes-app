<?php 
session_start();
session_destroy();
header('Location: /notes-app/login.php');
exit();
?>