<?php
include("config/db.php");

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    /* 💎 FORCE ROLE = USER (IMPORTANT) */
    $role = "user";

    /* 🔍 CHECK IF EMAIL EXISTS */
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check) > 0)
    {
        $message = "Email already exists!";
    }
    else
    {
        /* ➕ INSERT USER */
        $sql = "INSERT INTO users (name, email, password, role)
                VALUES ('$name', '$email', '$password', '$role')";

        mysqli_query($conn, $sql);

        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register - TaskSphere</title>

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

.msg{
    color:#ff4d4d;
    font-size:14px;
}
</style>
</head>

<body>

<div class="box">

<h2>📝 Register</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Enter Name" required>

    <input type="email" name="email" placeholder="Enter Email" required>

    <input type="password" name="password" placeholder="Enter Password" required>

    <button type="submit" name="register">Register</button>

</form>

<div class="msg">
    <?php echo $message; ?>
</div>

</div>

</body>
</html>