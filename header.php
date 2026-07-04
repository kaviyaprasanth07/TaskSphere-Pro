<?php
if(!isset($_SESSION)) session_start();
?>
<!DOCTYPE html>
<html>
<head>
<style>
body{
    margin:0;
    font-family:Segoe UI;
}

/* TOP NAVBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:#111827;
    position:sticky;
    top:0;
    z-index:1000;
}

/* LOGO */
.logo a{
    color:#00d4ff;
    font-weight:bold;
    font-size:18px;
    text-decoration:none;
}

/* LINKS */
.nav-links a{
    color:white;
    margin-left:15px;
    text-decoration:none;
    padding:8px 12px;
    border-radius:8px;
    transition:0.3s;
}

.nav-links a:hover{
    background:#1f2937;
}

/* ACTIVE LINK (optional upgrade) */
.nav-links a.active{
    background:#00d4ff;
    color:#000;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="topbar">

    <div class="logo">
        <a href="dashboard.php">
            TaskSphere Pro
        </a>
    </div>

    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="add_task.php">Add Task</a>
        <a href="view_tasks.php">My Tasks</a>
        <a href="logout.php">Logout</a>
    </div>

</div>

</body>
</html>