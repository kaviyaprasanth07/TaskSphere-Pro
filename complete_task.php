<?php
session_start();
include("config/db.php");

/* 🔐 Security check */
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    /* Get task */
    $task = mysqli_query($conn,
    "SELECT * FROM tasks WHERE id=$id AND user_id=$user_id");

    if(mysqli_num_rows($task) > 0)
    {
        $row = mysqli_fetch_assoc($task);
        $task_title = $row['title'];

        /* Update status */
        mysqli_query($conn,
        "UPDATE tasks SET status='Completed' WHERE id=$id AND user_id=$user_id");

        /* 🔔 Notification */
        mysqli_query($conn,
        "INSERT INTO notifications (user_id, message)
        VALUES ('$user_id', '🎯 Task Completed: $task_title')");

        header("Location: view_tasks.php");
        exit();
    }
    else
    {
        echo "Task not found!";
    }
}
?>