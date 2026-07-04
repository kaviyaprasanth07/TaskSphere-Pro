<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])) exit;

$user_id = (int)$_SESSION['user_id'];

mysqli_query($conn,"
UPDATE notifications
SET is_read = 1
WHERE user_id = $user_id
");
?>