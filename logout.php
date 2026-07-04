<?php
session_start();

/* Remove all session data */
session_unset();

/* Destroy session completely */
session_destroy();

/* Redirect to login page */
header("Location: login.php");
exit();
?>