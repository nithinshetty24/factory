<?php

$tname   = $_POST['tname'];
$phone   = $_POST['phone'];
$address = $_POST['address'];

session_start();
$facid = $_SESSION['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$password = substr($phone, 0, 6);

$sql2 = "insert into trader(trader_name, phone, address, factory_id, status, password)
         values('$tname','$phone','$address','$facid','Pending','$password')";

if(!mysql_query($sql2))
{
    die("Registration Failed: " . mysql_error());
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Trader Added Successful</title>

<style>
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#f6fff8;
}

header{
    background:#14532d;
    color:white;
    padding:18px 40px;
    font-size:24px;
    font-weight:bold;
}

.box{
    width:520px;
    margin:80px auto;
    background:white;
    padding:35px;
    border-radius:10px;
    border:1px solid #ddd;
    text-align:center;
}

h2{
    color:#14532d;
}

.detail{
    background:#f4fff7;
    padding:18px;
    border-radius:8px;
    margin-top:20px;
    line-height:2;
    font-size:18px;
}

.pending{
    color:#b45309;
    font-weight:bold;
    margin-top:20px;
}

a{
    display:inline-block;
    margin-top:25px;
    background:#14532d;
    color:white;
    text-decoration:none;
    padding:12px 25px;
    border-radius:6px;
}

footer{
    position:fixed;
    bottom:0;
    width:100%;
    background:#14532d;
    color:white;
    text-align:center;
    padding:12px;
}
</style>
</head>

<body>

<header>Sugar Factory Portal</header>

<div class="box">
    <h2>Trader Added Successful</h2>

    <p>Trader login details:</p>

    <div class="detail">
        <b>Username:</b> <?php echo $phone; ?><br>
        <b>Password:</b> <?php echo $password; ?>
    </div>

    <p class="pending">Wait for Admin Approval</p>

    <a href="facwel1.php">Back</a>
</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>