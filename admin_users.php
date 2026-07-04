<?php
session_start();
include("config/db.php");

/* 🔐 ADMIN CHECK */
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin')
{
    header("Location: login.php");
    exit();
}

/* 👥 ALL USERS */
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");

/* 📊 LOGIN LOGS */
$logs = mysqli_query($conn, "
    SELECT login_logs.*, users.name, users.email
    FROM login_logs
    JOIN users ON users.id = login_logs.user_id
    ORDER BY login_logs.login_time DESC
    LIMIT 20
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>

<style>
body{
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

.box{
    width:90%;
    margin:auto;
    margin-top:30px;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    padding:10px;
    border:1px solid #333;
    text-align:center;
}

th{
    background:#111827;
    color:#00d4ff;
}

.card{
    background:#1f2937;
    padding:15px;
    border-radius:10px;
}
</style>
</head>

<body>

<h2 style="text-align:center;color:#00d4ff;">👑 Admin Dashboard - Users</h2>

<div class="box">

<!-- USERS -->
<div class="card">
<h3>Registered Users</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php while($u = mysqli_fetch_assoc($users)) { ?>
<tr>
    <td><?php echo $u['id']; ?></td>
    <td><?php echo $u['name']; ?></td>
    <td><?php echo $u['email']; ?></td>
    <td><?php echo $u['role']; ?></td>
</tr>
<?php } ?>

</table>
</div>

<br>

<!-- LOGIN LOGS -->
<div class="card">
<h3>Recent Login Activity</h3>

<table>
<tr>
    <th>User</th>
    <th>Email</th>
    <th>Login Time</th>
</tr>

<?php while($l = mysqli_fetch_assoc($logs)) { ?>
<tr>
    <td><?php echo $l['name']; ?></td>
    <td><?php echo $l['email']; ?></td>
    <td><?php echo $l['login_time']; ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>