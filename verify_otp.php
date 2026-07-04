<?php
session_start();
include("config/db.php");

$message = "";

/* CHECK SESSION FROM FORGOT PASSWORD */
if(!isset($_SESSION['reset_email']))
{
    header("Location: forgot_password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if(isset($_POST['verify']))
{
    $otp = trim($_POST['otp']);

    /* GET USER DATA */
    $sql = "SELECT * FROM users 
            WHERE email='$email' 
            AND otp_code='$otp'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $row = mysqli_fetch_assoc($result);

        /* CHECK EXPIRY */
        if($row['otp_expiry'] >= date("Y-m-d H:i:s"))
        {
            /* SET SESSION (IMPORTANT) */
            $_SESSION['otp_verified'] = true;
            $_SESSION['reset_email'] = $email;

            /* OPTIONAL: CLEAR OTP AFTER SUCCESS */
            mysqli_query($conn, "
                UPDATE users 
                SET otp_code=NULL,
                    otp_expiry=NULL
                WHERE email='$email'
            ");

            header("Location: reset_password.php");
            exit();
        }
        else
        {
            $message = "❌ OTP Expired!";
        }
    }
    else
    {
        $message = "❌ Invalid OTP!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

.box{
    width:360px;
    margin:100px auto;
    padding:25px;
    border-radius:15px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(15px);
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
    margin-top:10px;
    color:#ff4d4d;
}
</style>
</head>

<body>

<div class="box">

<h2>🔐 Verify OTP</h2>

<p>OTP sent to:</p>
<b><?php echo $email; ?></b>

<form method="POST">

    <input type="text" name="otp" placeholder="Enter 6-digit OTP" required>

    <button type="submit" name="verify">Verify OTP</button>

</form>

<div class="msg">
    <?php echo $message; ?>
</div>

</div>

</body>
</html>