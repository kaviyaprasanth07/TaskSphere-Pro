<?php
include("config/db.php");

$today = date('Y-m-d');

/* GET ALL PENDING TASKS WITH DEADLINE */
$sql = "SELECT * FROM tasks WHERE status='Pending'";
$result = mysqli_query($conn, $sql);

while($task = mysqli_fetch_assoc($result))
{
    $task_id = $task['id'];
    $user_id = $task['user_id'];

    if(empty($task['deadline'])) continue;

    $deadline = $task['deadline'];
    $diff = (strtotime($deadline) - strtotime($today)) / 86400;

    // GET USER
    $user = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT name, email FROM users WHERE id=$user_id"
    ));

    $email = $user['email'];
    $name = $user['name'];

    if(empty($email)) continue;

    /* =========================
        🟡 REMINDER EMAIL (2–3 DAYS BEFORE)
    ========================== */
    if(($diff == 2 || $diff == 3) && $task['reminder_sent'] == 0)
    {
        $subject = "⏰ Task Reminder - Due in $diff days";

        $message =
"Hello $name,

Your task is due soon.

Task: ".$task['title']."
Deadline: ".$deadline."

Please complete it on time.";

        mail($email, $subject, $message, "From: taskspherepro@gmail.com");

        // MARK REMINDER SENT
        mysqli_query($conn,
        "UPDATE tasks SET reminder_sent=1 WHERE id=$task_id");
    }

    /* =========================
        🔴 TODAY DUE TASK
    ========================== */
    if($diff == 0)
    {
        $subject = "🚨 Task Due Today";

        $message =
"Hello $name,

Your task is due TODAY.

Task: ".$task['title']."
Please complete it immediately.";

        mail($email, $subject, $message, "From: taskspherepro@gmail.com");
    }

    /* =========================
        ⚠ OVERDUE TASK
    ========================== */
    if($diff < 0)
    {
        $subject = "⚠ OVERDUE TASK ALERT";

        $message =
"Hello $name,

Your task is OVERDUE.

Task: ".$task['title']."
Deadline was: ".$deadline."

Please complete it ASAP.";

        mail($email, $subject, $message, "From: taskspherepro@gmail.com");
    }
}
?>