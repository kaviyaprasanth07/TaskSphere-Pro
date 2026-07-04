<?php
session_start();
include("config/db.php");

/* PHPMailer MANUAL INCLUDE (NO vendor needed) */
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$message = "";

/* ➕ INSERT TASK */
if(isset($_POST['add_task']))
{
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];

    /* INSERT TASK (NO CHANGE) */
    $insert_task = mysqli_query($conn,"
        INSERT INTO tasks (user_id, title, description, priority, status, deadline)
        VALUES ($user_id, '$title', '$description', '$priority', 'Pending', '$deadline')
    ");

    /* NOTIFICATION (NO CHANGE) */
    mysqli_query($conn,"
        INSERT INTO notifications (user_id, message, is_read, created_at)
        VALUES ($user_id, 'New task added: $title', 0, NOW())
    ");

    /* =========================
        EMAIL FIX (ONLY ADDITION)
    ========================== */
    if($insert_task)
    {
        $user_query = mysqli_query($conn,
            "SELECT name, email FROM users WHERE id=$user_id"
        );

        $user = mysqli_fetch_assoc($user_query);

        $email = $user['email'];
        $name  = $user['name'];

        if(!empty($email))
        {
            $subject = "📌 New Task Added - TaskSphere Pro";

            $message_body =
"Hello $name,

A new task has been added.

Title: $title
Description: $description
Priority: $priority
Deadline: $deadline

Please complete it on time.";

            try {
                $mail = new PHPMailer(true);

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'pprasanthkaviya4@gmail.com';
                $mail->Password = 'mnxphbddehxqrwqh';
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('pprasanthkaviya4@gmail.com', 'TaskSphere');
                $mail->addAddress($email);

                $mail->Subject = $subject;
                $mail->Body = $message_body;

                $mail->send();

                $message = "Task Added Successfully + Email Sent ✔";

            } catch (Exception $e) {
                $message = "Task Added ✔ (Email Failed ❌)";
            }
        }
        else {
            $message = "Task Added ✔ (No Email Found)";
        }
    }
    else {
        $message = "Task Insert Failed ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Task</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

.navbar{
    display:flex;
    justify-content:space-between;
    padding:15px;
    background:#111827;
}

.logo{color:#00d4ff;font-weight:bold;}

.nav-links a{
    margin-left:15px;
    color:white;
    text-decoration:none;
}

.container{
    width:40%;
    margin:auto;
    margin-top:50px;
    background:#111827;
    padding:25px;
    border-radius:15px;
}

h2{text-align:center;color:#00d4ff;}

input, textarea, select{
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:none;
}

button{
    width:100%;
    padding:12px;
    background:#00d4ff;
    border:none;
    font-weight:bold;
    cursor:pointer;
}

.msg{
    text-align:center;
    color:#00ff88;
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">TaskSphere Pro</div>

    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="add_task.php">Add Task</a>
        <a href="view_tasks.php">My Tasks</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

<h2>➕ Add Task</h2>

<?php if($message != "") echo "<div class='msg'>$message</div>"; ?>

<form method="POST">

    <input type="text" name="title" placeholder="Task Title" required>

    <textarea name="description" placeholder="Task Description" required></textarea>

    <select name="priority">
        <option>Low</option>
        <option>Medium</option>
        <option>High</option>
    </select>

    <input type="date" name="deadline" min="<?php echo date('Y-m-d'); ?>" required>

    <button type="submit" name="add_task">Add Task</button>

</form>

</div>

</body>
</html>