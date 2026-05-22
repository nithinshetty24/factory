<?php
session_start();

if(!isset($_SESSION['trader_id']))
{
    header("Location: trader_login.php");
    exit();
}

$trader_id = $_SESSION['trader_id'];
$trader_name = $_SESSION['trader_name'];
$factory_id = $_SESSION['factory_id'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Trader Dashboard</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

header{
    background:#14532d;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

header h2{
    margin:0;
}

.logout{
    background:#dc2626;
    color:white;
    text-decoration:none;
    padding:8px 15px;
    border-radius:6px;
}

.main{
    flex:1;
    width:90%;
    margin:40px auto;
}

.welcome{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 15px rgba(0,0,0,0.12);
    margin-bottom:30px;
}

.welcome h3{
    color:#14532d;
    margin-top:0;
}

.cards{
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:25px;
}

.card{
    background:white;
    padding:30px;
    border-radius:14px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,0.12);
}

.card h3{
    color:#14532d;
}

.card p{
    color:#555;
}

.card a{
    display:inline-block;
    margin-top:15px;
    background:#16a34a;
    color:white;
    text-decoration:none;
    padding:10px 18px;
    border-radius:6px;
}

footer{
    background:#14532d;
    color:white;
    text-align:center;
    padding:12px;
}
</style>
</head>

<body>

<header>
    <h2>Trader Dashboard</h2>
    <a href="neww.html" class="logout">Logout</a>
</header>

<div class="main">

    <div class="welcome">
        <h3>Welcome, <?php echo $trader_name; ?></h3>
    </div>

    <div class="cards">

        <div class="card">
            <h3>View Prize</h3>
            <p>Check available factory products.</p>
            <a href="traderprice.php">Open</a>
        </div>

        <div class="card">
            <h3>My Purchases</h3>
            <p>View your buying history.</p>
            <a href="traderhist.php">Open</a>
        </div>

       

    </div>

</div>

<footer>
    © 2026 Factory Management System
</footer>

</body>
</html>