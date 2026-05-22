<?php
session_start();

if(!isset($_SESSION['facid']))
{
    header("location:factorylogin.php");
    exit();
}

$facid=$_SESSION['facid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql2="select * from facreg where facid='$facid'";
$rsss=mysql_query($sql2);
$re=mysql_fetch_array($rsss);

$sql1="select count(*) from fareg where facid='$facid'";
$rss=mysql_query($sql1);
$r=mysql_fetch_array($rss);
?>

<!DOCTYPE html>
<html>
<head>
<title>Factory Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

/* BODY FLEX (for footer bottom) */
body{
    font-family:Arial, sans-serif;
    background:#f8faf9;
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:#14532d;
    position:fixed;
    padding:20px;
}

.logo{
    color:white;
    font-size:20px;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#e7f8ed;
    text-decoration:none;
    padding:10px;
    margin-bottom:10px;
    border-radius:5px;
}

.sidebar a:hover{
    background:#166534;
}

/* MAIN FLEX */
.main{
    margin-left:220px;
    display:flex;
    flex-direction:column;
    flex:1;
}

/* TOPBAR */
.topbar{
    background:white;
    padding:15px 30px;
    border-bottom:1px solid #ddd;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.left h2{
    color:#14532d;
    margin-bottom:3px;
}

.owner{
    color:#555;
    font-size:14px;
}

.date{
    color:#555;
    font-size:15px;
}

/* CONTENT */
.container{
    padding:25px;
    flex:1;
}

/* STATS */
.stats{
    display:flex;
    gap:20px;
    margin-bottom:25px;
}

.box{
    background:white;
    border:1px solid #ddd;
    padding:20px;
    flex:1;
    display:flex;
    gap:10px;
    align-items:center;
}

.box i{
    color:#15803d;
    font-size:25px;
}

/* CARDS */
.cards{
    display:flex;
    gap:20px;
}

.card{
    background:white;
    border:1px solid #ddd;
    padding:20px;
    flex:1;
}

.card i{
    font-size:25px;
    color:#15803d;
}

.card a{
    display:inline-block;
    margin-top:10px;
    background:#14532d;
    color:white;
    padding:8px 15px;
    text-decoration:none;
}

.card a:hover{
    background:#166534;
}

/* FOOTER FIXED BOTTOM */
footer{
    text-align:center;
    padding:20px;
    color:#555;
    margin-top:auto;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo"><i class="fa fa-industry"></i> Factory</div>

    <a href="farmerreg.php"><i class="fa fa-user-plus"></i> Add Farmer</a>
    <a href="viewfar1.php?tf=<?php echo $facid; ?>"><i class="fa fa-users"></i> View Farmer</a>
    <a href="new_supply.php"><i class="fa fa-truck"></i> Add Supply</a>
    <a href="payment.php"><i class="fa fa-money-bill"></i> Payment</a>
    <a href="neww.html"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="left">
            <h2>Factory Dashboard</h2>
            <p class="owner"><?php echo $re[1]; ?></p>
        </div>

        <div class="date">
            <?php echo date("d M Y"); ?>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="container">

        <!-- STATS -->
        <div class="stats">
            <div class="box">
                <i class="fa fa-users"></i>
                <div>
                    <h3><?php echo $r[0]; ?></h3>
                    <p>Total Farmers</p>
                </div>
            </div>

            
        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <i class="fa fa-industry"></i>
                <h3>Production</h3>
                <p>Manage factory production</p>
                <a href="production1.php">Open</a>
            </div>

            <div class="card">
                <i class="fa fa-cart-shopping"></i>
                <h3>Sell Product</h3>
                <p>Sell products to traders</p>
                <a href="factory_sell.php">Sell</a>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    <footer>
        Sugarcane Factory Management System
    </footer>

</div>

</body>
</html>