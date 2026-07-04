<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id'])) exit;

$user_id = (int)$_SESSION['user_id'];
$id = (int)$_POST['id'];

mysqli_query($conn,"
UPDATE notifications
SET is_read = 1
WHERE id = $id AND user_id = $user_id
");
?>