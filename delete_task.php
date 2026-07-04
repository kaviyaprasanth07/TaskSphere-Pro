<?php
session_start();
include("config/db.php");

/* 🔐 Check login */
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* 📌 Check if ID is passed */
if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    /* 🔍 Check if task belongs to this user */
    $check = "SELECT * FROM tasks WHERE id=$id AND user_id=$user_id";
    $result = mysqli_query($conn, $check);

    if(mysqli_num_rows($result) > 0)
    {
        /* 🗑 Delete task safely */
        $delete = "DELETE FROM tasks WHERE id=$id AND user_id=$user_id";
        mysqli_query($conn, $delete);

        header("Location: view_tasks.php");
        exit();
    }
    else
    {
        echo "<h3 style='color:red;'>❌ Task not found or access denied!</h3>";
    }
}
else
{
    echo "<h3 style='color:red;'>❌ Invalid request!</h3>";
}
?>