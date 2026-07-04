<?php
session_start();
include("config/db.php");

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    /* 🔍 GET USER */
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        /* 🔐 PASSWORD CHECK */
        if(password_verify($password, $row['password']))
        {
            /* ✅ SESSION */
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];

            /* 📊 LOGIN LOG */
            $user_id = $row['id'];
            mysqli_query($conn,
            "INSERT INTO login_logs (user_id) VALUES ('$user_id')");

            /* 🚀 ROLE BASED REDIRECT */
            if($row['role'] === "admin")
            {
                header("Location: admin/admin_dashboard.php");
                exit();
            }
            else if($row['role'] === "user")
            {
                header("Location: dashboard.php");
                exit();
            }
            else
            {
                echo "<script>alert('Invalid role assigned');</script>";
            }
        }
        else
        {
            echo "<script>alert('Incorrect password!');</script>";
        }
    }
    else
    {
        echo "<script>alert('User not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - TaskSphere</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background: linear-gradient(135deg,#0f172a,#1e293b,#0f172a);
    color:white;
}

.box{
    width:360px;
    margin:auto;
    margin-top:100px;
    padding:25px;
    border-radius:15px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    text-align:center;
}

h2{
    color:#00d4ff;
}

input{
    width:90%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

button{
    width:95%;
    padding:10px;
    background:#00d4ff;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#00aacc;
}

a{
    color:#00d4ff;
    text-decoration:none;
}

p{
    font-size:14px;
}
</style>
</head>

<body>

<div class="box">

<h2>🔐 Login</h2>

<form method="POST" autocomplete="off">

    <!-- 🛑 block autofill -->
    <input type="text" name="fakeuser" style="display:none">
    <input type="password" name="fakepass" style="display:none">

    <!-- 📧 EMAIL -->
    <input 
        type="email" 
        name="email" 
        placeholder="abc@gmail.com"
        autocomplete="off"
        required
    >

    <!-- 🔑 PASSWORD -->
    <input 
        type="password" 
        name="password" 
        placeholder="Enter your password"
        autocomplete="new-password"
        required
    >

    <!-- ✅ IMPORTANT FIX -->
    <button type="submit" name="login">Login</button>

</form>

<p>
    <a href="forgot_password.php">Forgot Password?</a>
</p>

<p>
    Don't have an account? <a href="register.php">Register</a>
</p>

</div>

</body>
</html>