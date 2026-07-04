<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

/* check admin */
$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM users WHERE id=$user_id"));

if($user['role'] != 'admin')
{
    echo "Access Denied!";
    exit();
}

/* stats */
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM users"))['c'];

$totalTasks = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM tasks"))['c'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) as c FROM tasks WHERE status='Completed'"))['c'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body{font-family:Arial;background:#f4f4f4;margin:0;}
        .topbar{background:#111;color:white;padding:15px;}
        .cards{text-align:center;margin-top:30px;}
        .card{
            display:inline-block;
            width:200px;
            padding:20px;
            margin:10px;
            background:white;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.2);
        }
        table{width:90%;margin:auto;margin-top:30px;border-collapse:collapse;}
        th,td{padding:10px;border:1px solid #ccc;text-align:center;}
    </style>
</head>

<body>

<div class="topbar">
    👑 ADMIN DASHBOARD
</div>

<div class="cards">

    <div class="card">
        <h3>Users</h3>
        <h2><?php echo $totalUsers; ?></h2>
    </div>

    <div class="card">
        <h3>Tasks</h3>
        <h2><?php echo $totalTasks; ?></h2>
    </div>

    <div class="card">
        <h3>Completed</h3>
        <h2><?php echo $completed; ?></h2>
    </div>

</div>

<h3 style="text-align:center;">All Tasks</h3>

<table>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Title</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM tasks ORDER BY id DESC");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['user_id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td>
        <a href="delete_task.php?id=<?php echo $row['id']; ?>">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>