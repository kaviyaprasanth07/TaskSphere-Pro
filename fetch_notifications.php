<?php
session_start();
include("config/db.php");

header('Content-Type: application/json');

if(!isset($_SESSION['user_id']))
{
    echo json_encode([
        "status"=>"error",
        "unread"=>0,
        "data"=>[]
    ]);
    exit();
}

$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT id, message, is_read
        FROM notifications
        WHERE user_id=$user_id
        ORDER BY id DESC
        LIMIT 50";

$result = mysqli_query($conn,$sql);

$data = [];
$unread = 0;

while($row = mysqli_fetch_assoc($result))
{
    if($row['is_read'] == 0) $unread++;
    $data[] = $row;
}

echo json_encode([
    "status"=>"success",
    "unread"=>$unread,
    "data"=>$data
]);
?>