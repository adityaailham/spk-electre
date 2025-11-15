<?php
session_start();
$_SESSION = array(); // Kosongkan array session
session_destroy(); // Hancurkan session
header("Location: login.php");
exit();
?>