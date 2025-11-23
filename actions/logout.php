<?php
// if (session_status() == PHP_SESSION_NONE) {
//     session_start();
// }
session_start();

// Unset all of the session variables.
// $_SESSION = array();

session_destroy();

header('Location: /tour-and-travel/index.php');
exit();