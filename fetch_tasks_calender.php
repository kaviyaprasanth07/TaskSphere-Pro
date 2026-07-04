<?php
include("config/db.php");

$result = mysqli_query($conn, "SELECT * FROM tasks");

$events = [];

while($row = mysqli_fetch_assoc($result))
{
    $color = "blue";

    if($row['status'] == "Completed") {
        $color = "green";
    }
    else if($row['status'] == "Pending") {
        $color = "orange";
    }
    else if($row['status'] == "Overdue") {
        $color = "red";
    }

    $events[] = [
        "title" => $row['task_name'],
        "start" => $row['deadline'],
        "color" => $color
    ];
}

echo json_encode($events);
?>