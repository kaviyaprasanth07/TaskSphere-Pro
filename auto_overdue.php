<?php
include("config/db.php");

/* 🔥 AUTO MARK OVERDUE TASKS */
mysqli_query($conn,"
UPDATE tasks
SET status='Overdue'
WHERE status='Pending'
AND deadline < CURDATE()
");
?>