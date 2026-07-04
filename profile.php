<?php
session_start();
include("config/db.php");

if(!isset($_SESSION['user_id']))
{
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id");
$user = mysqli_fetch_assoc($result);

/* 🧠 PROFILE COMPLETION SCORE */
$score = 0;
if(!empty($user['name'])) $score += 20;
if(!empty($user['email'])) $score += 20;
if(!empty($user['phone'])) $score += 15;
if(!empty($user['location'])) $score += 15;
if(!empty($user['about'])) $score += 15;
if(!empty($user['image']) && $user['image'] != 'default.png') $score += 15;

/* EDIT MODE */
$edit = isset($_GET['edit']);

/* UPLOAD FOLDER */
if(!is_dir("uploads")){
    mkdir("uploads", 0777, true);
}

/* SAVE PROFILE */
if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $location = $_POST['location'];
    $about = $_POST['about'];

    $check = mysqli_query($conn,
    "SELECT id FROM users WHERE email='$email' AND id!=$user_id");

    if(mysqli_num_rows($check) > 0)
    {
        echo "<script>alert('Email already exists!');</script>";
    }
    else
    {
        $image = $user['image'] ?? 'default.png';

        if(!empty($_FILES['image']['name']))
        {
            $imgName = time() . "_" . basename($_FILES['image']['name']);
            $target = "uploads/" . $imgName;
            move_uploaded_file($_FILES['image']['tmp_name'], $target);
            $image = $imgName;
        }

        mysqli_query($conn,
        "UPDATE users SET 
            name='$name',
            email='$email',
            phone='$phone',
            location='$location',
            about='$about',
            image='$image'
         WHERE id=$user_id");

        $_SESSION['name'] = $name;

        header("Location: profile.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0b1220;
    color:white;
}

/* 🔥 NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 25px;
    background:#111827;
    position:sticky;
    top:0;
}

.navbar h2{
    color:#00d4ff;
    margin:0;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:15px;
    padding:8px 12px;
    border-radius:6px;
}

.navbar a:hover{
    background:#1f2937;
}

/* BOX */
.box{
    width:420px;
    margin:auto;
    margin-top:30px;
    padding:25px;
    border-radius:15px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    text-align:center;
}

/* IMAGE */
img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #00d4ff;
    margin-bottom:10px;
}

/* INPUT */
input, textarea{
    width:90%;
    padding:10px;
    margin:8px 0;
    border:none;
    border-radius:8px;
    outline:none;
}

textarea{
    height:80px;
    resize:none;
}

/* BUTTONS */
.btn{
    padding:10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

.edit-btn{
    background:#ffcc00;
    color:black;
    display:inline-block;
    margin-top:10px;
    text-decoration:none;
}

.save-btn{
    background:#00d4ff;
    width:95%;
}

/* VIEW TEXT */
.view-text{
    text-align:left;
    margin:8px 20px;
    color:#ddd;
}

/* PROGRESS BAR */
.progress{
    width:90%;
    margin:10px auto;
    background:#1f2937;
    height:12px;
    border-radius:10px;
    overflow:hidden;
}

.progress-bar{
    height:12px;
    background:linear-gradient(90deg,#00d4ff,#00ff88);
    width:<?php echo $score; ?>%;
}
</style>
</head>

<body>

<!-- 🔥 NAVBAR -->
<div class="navbar">
    <h2>TaskSphere</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_task.php">Add Task</a>
        <a href="view_tasks.php">Tasks</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<!-- PROFILE BOX -->
<div class="box">

<h2>👤 My Profile</h2>

<img src="uploads/<?php echo $user['image'] ?? 'default.png'; ?>">

<!-- PROGRESS -->
<div class="progress">
    <div class="progress-bar"></div>
</div>

<p style="color:#ccc;font-size:13px;">
    Profile Completion: <b><?php echo $score; ?>%</b>
</p>

<?php if(!$edit): ?>

    <div class="view-text">Name: <?php echo $user['name']; ?></div>
    <div class="view-text">Email: <?php echo $user['email']; ?></div>
    <div class="view-text">Phone: <?php echo $user['phone'] ?? '-'; ?></div>
    <div class="view-text">Location: <?php echo $user['location'] ?? '-'; ?></div>
    <div class="view-text">About: <?php echo $user['about'] ?? '-'; ?></div>

    <a class="btn edit-btn" href="profile.php?edit=1">✏ Edit Profile</a>

<?php else: ?>

<form method="POST" enctype="multipart/form-data">

    <input type="file" name="image">

    <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

    <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

    <input type="text" name="Mobilenumber" value="<?php echo $user['mobilenumber'] ?? ''; ?>">

    <input type="text" name="location" value="<?php echo $user['location'] ?? ''; ?>">

    <textarea name="about"><?php echo $user['about'] ?? ''; ?></textarea>

    <button class="btn save-btn" type="submit" name="save">
        💾 Save Changes
    </button>

</form>

<?php endif; ?>

</div>

</body>
</html>