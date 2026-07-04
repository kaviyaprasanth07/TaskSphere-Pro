<?php
session_start();
include("config/db.php");

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /* 🔍 CHECK ADMIN USER ONLY */
    $sql = "SELECT * FROM users WHERE email='$email' AND role='admin'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        /* 🔐 PASSWORD CHECK */
        if(password_verify($password, $row['password']))
        {
            /* ✅ SESSION */
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            /* 📊 LOG LOGIN */
            mysqli_query($conn,
            "INSERT INTO login_logs (user_id) VALUES ('$row[id]')");

            /* 🚀 REDIRECT */
            header("Location: admin_users.php");
            exit();
        }
        else
        {
            echo "<script>alert('Incorrect password!');</script>";
        }
    }
    else
    {
        echo "<script>alert('Access denied! Not an admin account.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login - TaskSphere</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background: linear-gradient(135deg,#020617,#0f172a,#111827);
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:380px;
    padding:30px;
    border-radius:15px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

h2{
    color:#00d4ff;
    margin-bottom:20px;
}

input{
    width:90%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

button{
    width:95%;
    padding:12px;
    background:#ff3b3b;
    border:none;
    border-radius:8px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#e60000;
}

.note{
    font-size:12px;
    color:#aaa;
    margin-top:10px;
}
</style>
</head>

<body>

<div class="box">

<h2>👑 Admin Login</h2>

<form method="POST" autocomplete="off">

    <!-- 🛑 block autofill -->
    <input type="text" name="fakeuser" style="display:none">
    <input type="password" name="fakepass" style="display:none">

    <!-- 📧 EMAIL -->
    <input 
        type="email" 
        name="email" 
        placeholder="example: admin@gmail.com"
        autocomplete="off"
        required
    >

    <!-- 🔑 PASSWORD -->
    <input 
        type="password" 
        name="password" 
        placeholder="enter your password"
        autocomplete="new-password"
        required
    >

    <!-- ✅ FIX IMPORTANT -->
    <button type="submit" name="login">Login</button>

</form>

<div class="note">
    Only authorized admin accounts can access this panel
</div>

</div>

</body>
</html>