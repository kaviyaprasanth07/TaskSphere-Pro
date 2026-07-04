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
$name = $_SESSION['name'];

/* AUTO OVERDUE */
mysqli_query($conn,"
UPDATE tasks
SET status='Overdue'
WHERE user_id=$user_id
AND status='Pending'
AND deadline < CURDATE()
");

/* STATS */
$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as c FROM tasks WHERE user_id=$user_id
"))['c'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as c FROM tasks WHERE user_id=$user_id AND status='Pending'
"))['c'];

$completed = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as c FROM tasks WHERE user_id=$user_id AND status='Completed'
"))['c'];

$overdue = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) as c FROM tasks WHERE user_id=$user_id AND status='Overdue'
"))['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

/* SIDEBAR (YOUR STYLE CAN STAY SAME) */
.sidebar{
    width:240px;
    height:100vh;
    position:fixed;
    background:#0f172a;
    padding:20px;
}

.sidebar a{
    display:block;
    padding:12px;
    margin:8px 0;
    color:#fff;
    text-decoration:none;
    border-radius:8px;
}

.sidebar a:hover{
    background:#1e293b;
    color:#00d4ff;
}

/* MAIN */
.main{
    margin-left:260px;
    padding:20px;
}

/* TOPBAR */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px;
    background:#111827;
    border-radius:10px;
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
    margin-top:20px;
}

.card{
    background:#1f2937;
    padding:20px;
    border-radius:12px;
    text-align:center;
}

/* NOTIFICATION */
.notif-container{
    position:relative;
    cursor:pointer;
}

.badge{
    background:red;
    color:white;
    padding:3px 7px;
    border-radius:50%;
    font-size:12px;
    position:absolute;
    top:-8px;
    right:-8px;
    display:none;
}

#box{
    display:none;
    position:absolute;
    right:0;
    top:40px;
    width:300px;
    background:white;
    color:black;
    border-radius:10px;
    overflow:hidden;
    z-index:999;
}

#box p{
    margin:0;
    padding:10px;
    border-bottom:1px solid #eee;
    cursor:pointer;
    position:relative;
}

.dot{
    width:8px;
    height:8px;
    background:#3b82f6;
    border-radius:50%;
    position:absolute;
    right:10px;
    top:15px;
}

/* TOAST */
.toast{
    position:fixed;
    top:20px;
    right:20px;
    background:#fff;
    color:#000;
    padding:10px;
    border-left:5px solid #00d4ff;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 style="color:#00d4ff;">TaskSphere</h2>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_task.php">➕ Add Task</a>
    <a href="view_tasks.php">📋 My Tasks</a>
    <a href="profile.php">👤 Profile</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<!-- TOPBAR -->
<div class="topbar">
    <div>👋 Welcome, <?php echo $name; ?></div>

    <div class="notif-container" onclick="toggleNotifications()">
        🔔
        <span id="badge" class="badge">0</span>
        <div id="box"></div>
    </div>
</div>

<!-- CARDS -->
<div class="cards">
    <div class="card">Total<br><h2><?php echo $total; ?></h2></div>
    <div class="card">Pending<br><h2><?php echo $pending; ?></h2></div>
    <div class="card">Completed<br><h2><?php echo $completed; ?></h2></div>
    <div class="card">Overdue<br><h2><?php echo $overdue; ?></h2></div>
</div>

</div>

<script>

function loadNotifications()
{
    fetch("fetch_notifications.php")
    .then(res => res.json())
    .then(data => {

        let box = document.getElementById("box");
        let badge = document.getElementById("badge");

        box.innerHTML = "";

        if(data.status !== "success") return;

        // badge
        if(data.unread > 0){
            badge.style.display = "inline-block";
            badge.innerText = data.unread;
        } else {
            badge.style.display = "none";
        }

        // notifications
        data.data.forEach(n => {
            box.innerHTML += `
                <p onclick="markRead(${n.id})">
                    ${n.message}
                    ${n.is_read == 0 ? `<span class="dot"></span>` : ``}
                </p>
            `;
        });
    });
}

/* MARK READ (FIXED) */
function markRead(id)
{
    fetch("mark_read.php", {
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"id="+id
    })
    .then(() => loadNotifications());
}

/* TOGGLE */
function toggleNotifications()
{
    let box = document.getElementById("box");
    box.style.display = (box.style.display==="block")?"none":"block";

    if(box.style.display==="block")
        loadNotifications();
}

/* AUTO REFRESH */
setInterval(loadNotifications, 4000);
window.onload = loadNotifications;

</script>

</body>
</html>