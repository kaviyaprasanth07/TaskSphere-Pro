<?php
session_start();
include("config/db.php");

/* CHECK OTP SESSION */
if(!isset($_SESSION['otp_verified']) || !isset($_SESSION['reset_email']))
{
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

$error = "";

if(isset($_POST['reset']))
{
    $password = trim($_POST['password']);

    if(strlen($password) < 6)
    {
        $error = "❌ Password must be at least 6 characters!";
    }
    else
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        /* UPDATE PASSWORD */
        mysqli_query($conn, "
            UPDATE users 
            SET password='$hashed',
                otp_code=NULL,
                otp_expiry=NULL
            WHERE email='$email'
        ");

        /* CLEAR SESSION */
        session_destroy();

        echo "<script>
            alert('✅ Password Reset Successful!');
            window.location='login.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<style>
body{background:#0b1220;color:white;font-family:Segoe UI;}
.box{width:350px;margin:100px auto;padding:20px;background:rgba(255,255,255,0.1);border-radius:15px;text-align:center;}
input,button{width:90%;padding:10px;margin:10px;border-radius:8px;border:none;}
button{background:#00d4ff;font-weight:bold;cursor:pointer;}
.error{color:red;}
</style>
</head>
<body>

<div class="box">

<h2>🔐 Reset Password</h2>

<form method="POST">
    <input type="password" name="password" placeholder="Enter new password" required>
    <button type="submit" name="reset">Reset</button>
</form>

<div class="error">
    <?php echo $error; ?>
</div>

</div>

</body>
</html>