<!DOCTYPE html>
<html>
<head>
<title>TaskSphere Pro - Smart Productivity SaaS</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#0f172a;
    color:white;
}

/* NAVBAR */
nav{
    display:flex;
    justify-content:space-between;
    padding:20px 50px;
    background:#111827;
}

nav h2{
    color:#00d4ff;
}

nav a{
    color:white;
    margin-left:20px;
    text-decoration:none;
}

/* HERO */
.hero{
    text-align:center;
    padding:100px 20px;
}

.hero h1{
    font-size:50px;
}

.hero span{
    color:#00d4ff;
}

/* BUTTON */
.btn{
    padding:12px 25px;
    background:#00d4ff;
    border:none;
    border-radius:8px;
    color:black;
    font-weight:bold;
    cursor:pointer;
}

/* FEATURES */
.features{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    padding:50px;
}

.card{
    background:#1f2937;
    padding:20px;
    border-radius:12px;
    text-align:center;
}

/* FOOTER */
footer{
    text-align:center;
    padding:20px;
    background:#111827;
    margin-top:50px;
}
</style>
</head>

<body>

<nav>
    <h2>TaskSphere Pro</h2>
    <div>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
</nav>

<div class="hero">
    <h1>Manage Tasks Like a <span>Startup</span></h1>
    <p>Smart SaaS Productivity Platform with AI-like task tracking</p>
    <a href="register.php"><button class="btn">Get Started</button></a>
</div>

<div class="features">

    <div class="card">
        <h3>📊 Smart Dashboard</h3>
        <p>Track tasks like a real SaaS system</p>
    </div>

    <div class="card">
        <h3>⏰ Deadline Alerts</h3>
        <p>Never miss important tasks</p>
    </div>

    <div class="card">
        <h3>🔔 Notifications</h3>
        <p>Real-time user updates</p>
    </div>

</div>

<footer>
    © 2026 TaskSphere Pro - SaaS Project
</footer>

</body>
</html>