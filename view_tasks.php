<?php
session_start();
include("header.php");
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

/* 📋 FETCH TASKS */
$result = mysqli_query($conn,"
SELECT * FROM tasks 
WHERE user_id=$user_id 
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Tasks</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

.container{
    width:90%;
    margin:auto;
    margin-top:40px;
}

h2{
    color:#00d4ff;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th{
    background:#111827;
    padding:12px;
}

td{
    background:#1e293b;
    padding:12px;
    text-align:center;
}

tr:hover td{
    background:#334155;
}

.completed{ color:#00ff88; font-weight:bold; }
.pending{ color:orange; font-weight:bold; }
.overdue{ color:red; font-weight:bold; }

a{
    color:#00d4ff;
    text-decoration:none;
}
a:hover{
    color:#00ffcc;
}
</style>

</head>

<body>

<div class="container">

<h2>📋 My Tasks</h2>

<table>

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Deadline</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['deadline']; ?></td>

    <!-- ✅ STATUS LOGIC -->
    <td>
        <?php
        $today = date("Y-m-d");

        if($row['status'] == "Completed") {
            echo "<span class='completed'>✔ Completed</span>";
        }
        elseif(!empty($row['deadline']) && $row['deadline'] < $today) {
            echo "<span class='overdue'>🚨 Overdue</span>";
        }
        else {
            echo "<span class='pending'>🟢 On Time</span>";
        }
        ?>
    </td>

    <td>
        <a href="edit_task.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_task.php?id=<?php echo $row['id']; ?>">Delete</a> |
        <a href="complete_task.php?id=<?php echo $row['id']; ?>">Done</a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>