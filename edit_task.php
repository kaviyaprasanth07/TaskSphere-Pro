<?php
session_start();
include("config/db.php");

/* CHECK LOGIN */
if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* GET TASK ID */
if(!isset($_GET['id']))
{
    echo "Invalid request!";
    exit();
}

$id = intval($_GET['id']);

/* FETCH TASK (ONLY USER'S OWN TASK) */
$sql = "SELECT * FROM tasks WHERE id=$id AND user_id=$user_id";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 0)
{
    echo "Task not found or unauthorized access!";
    exit();
}

$row = mysqli_fetch_assoc($result);

/* UPDATE TASK */
if(isset($_POST['update']))
{
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $priority = $_POST['priority'];
    $deadline = $_POST['deadline'];

    $update = "UPDATE tasks SET 
                title='$title',
                description='$description',
                priority='$priority',
                deadline='$deadline'
               WHERE id=$id AND user_id=$user_id";

    if(mysqli_query($conn, $update))
    {
        echo "<script>
                alert('Task updated successfully!');
                window.location='view_tasks.php';
              </script>";
    }
    else
    {
        echo "Error updating task!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

/* CARD DESIGN */
.box{
    width:420px;
    margin:70px auto;
    padding:25px;
    border-radius:15px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(15px);
    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* TITLE */
h2{
    text-align:center;
    color:#00d4ff;
}

/* INPUTS */
input, textarea, select{
    width:95%;
    padding:10px;
    margin:10px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

/* BUTTON */
button{
    width:100%;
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
</style>
</head>

<body>

<div class="box">

<h2>✏ Edit Task</h2>

<form method="POST">

    <input type="text" name="title" 
           value="<?php echo $row['title']; ?>" 
           required>

    <textarea name="description" required><?php echo $row['description']; ?></textarea>

    <select name="priority">
        <option value="High" <?php if($row['priority']=="High") echo "selected"; ?>>High</option>
        <option value="Medium" <?php if($row['priority']=="Medium") echo "selected"; ?>>Medium</option>
        <option value="Low" <?php if($row['priority']=="Low") echo "selected"; ?>>Low</option>
    </select>

    <input type="date" name="deadline" 
           value="<?php echo $row['deadline']; ?>">

    <button type="submit" name="update">Update Task</button>

</form>

</div>

</body>
</html>