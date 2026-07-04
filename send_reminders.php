<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("config/db.php");

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

echo "<h2>Task Reminder System</h2>";

$twoDaysLater = date('Y-m-d', strtotime('+2 days'));

$sql = "
SELECT
    tasks.id,
    tasks.title,
    tasks.deadline,
    tasks.reminder_sent,
    users.name,
    users.email
FROM tasks
INNER JOIN users
ON tasks.user_id = users.id
WHERE tasks.status='Pending'
AND tasks.reminder_sent=0
AND tasks.deadline <= '$twoDaysLater'
";

$result = mysqli_query($conn, $sql);

if(!$result)
{
    die("SQL Error: " . mysqli_error($conn));
}

echo "Rows found: " . mysqli_num_rows($result) . "<br><br>";

if(mysqli_num_rows($result) == 0)
{
    echo "No pending tasks need reminders.";
    exit();
}

while($row = mysqli_fetch_assoc($result))
{
    $taskId   = $row['id'];
    $title    = $row['title'];
    $deadline = $row['deadline'];
    $name     = $row['name'];
    $email    = $row['email'];

    echo "Processing Task: <b>$title</b><br>";

    $mail = new PHPMailer(true);

    try
    {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        // SAME EMAIL USED IN OTP
        $mail->Username   = 'pprasanthkaviya4@gmail.com';

        // SAME APP PASSWORD USED IN OTP
        $mail->Password   = 'epcs tdwx lcqn edqk';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom(
            'pprasanthkaviya4@gmail.com',
            'TaskSphere Pro'
        );

        $mail->addAddress($email, $name);

        $mail->isHTML(true);

        $mail->Subject = "⏰ Task Deadline Reminder";

        $mail->Body = "
        <h3>Hello $name 👋</h3>

        <p>Your task deadline is approaching.</p>

        <p><b>Task:</b> $title</p>

        <p><b>Deadline:</b> $deadline</p>

        <p>Please complete this task before the deadline.</p>

        <br>

        <p>Regards,<br>
        TaskSphere Pro Team</p>
        ";

        $mail->send();

        mysqli_query($conn,"
        UPDATE tasks
        SET reminder_sent = 1
        WHERE id = $taskId
        ");

        echo "✅ Reminder sent successfully to $email<br><br>";
    }
    catch(Exception $e)
    {
        echo "❌ Mail Error: " . $mail->ErrorInfo . "<br><br>";
    }
}

echo "<hr>";
echo "Reminder process completed.";

?>