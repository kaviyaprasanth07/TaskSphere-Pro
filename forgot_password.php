<?php
session_start();
include("config/db.php");

/* PHPMailer */
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = "";

if(isset($_POST['submit']))
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    /* CHECK EMAIL */
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0)
    {
        $user = mysqli_fetch_assoc($result);

        /* GENERATE OTP */
        $otp = rand(100000,999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        /* SAVE OTP IN DB */
        $update = "UPDATE users 
                   SET otp_code='$otp',
                       otp_expiry='$expiry'
                   WHERE email='$email'";

        mysqli_query($conn, $update);

        /* SESSION */
        $_SESSION['reset_email'] = $email;

        /* MAIL SETUP */
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;

            $mail->Username = 'pprasanthkaviya4@gmail.com';
            $mail->Password = 'epcstdwxlcqnedqk';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('pprasanthkaviya4@gmail.com', 'TaskSphere Pro');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = "OTP for Password Reset";

            $mail->Body = "
                <div style='font-family:Arial'>
                    <h2>🔐 Password Reset OTP</h2>
                    <p>Your OTP code is:</p>
                    <h1 style='color:#00d4ff'>$otp</h1>
                    <p>This OTP will expire in 10 minutes.</p>
                </div>
            ";

            /* FIXED */
            $mail->SMTPDebug = 0;

            $mail->send();

            header("Location: verify_otp.php");
            exit();

        } catch(Exception $e) {
            $message = "❌ Mail Error: " . $mail->ErrorInfo;
        }
    }
    else
    {
        $message = "❌ Email not registered!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>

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

h2{ color:#00d4ff; }

input,button{
    width:90%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
}

button{
    background:#00d4ff;
    font-weight:bold;
    cursor:pointer;
}

.msg{
    color:#ff4d4d;
}
</style>
</head>

<body>

<div class="box">

<h2>🔑 Forgot Password</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit" name="submit">Send OTP</button>
</form>

<div class="msg">
    <?php echo $message; ?>
</div>

</div>

</body>
</html>