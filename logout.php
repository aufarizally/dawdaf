<?php
session_start();
session_destroy();
$_SESSION['success'] = 'Anda telah logout!';
header('Location: login.php');
exit();
?>