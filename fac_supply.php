<!DOCTYPE html>
<html>
<head>
<title>Factory Order History</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',Tahoma,sans-serif;
    background:#f6fff8;
    color:#14532d;
    padding-bottom:70px;
}

/* HEADER */
header{
    background:#14532d;
    color:white;
    padding:20px 40px;
    text-align:center;
    box-shadow:0 3px 12px rgba(0,0,0,0.2);
}

header h1{
    font-size:28px;
}

/* NAVBAR */
nav{
    background:white;
    padding:12px 40px;
    box-shadow:0 3px 12px rgba(0,0,0,0.08);
}

nav ul{
    list-style:none;
    display:flex;
    justify-content:center;
    gap:25px;
}

nav a{
    text-decoration:none;
    color:#14532d;
    font-weight:bold;
    padding:8px 18px;
    border-radius:20px;
    transition:0.3s;
}

nav a:hover{
    background:#dcfce7;
}

/* MAIN BOX */
.dashboard{
    max-width:1150px;
    margin:35px auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

/* WELCOME */
.welcome{
    background:#ecfdf5;
    color:#14532d;
    padding:20px;
    border-radius:14px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
    margin-bottom:25px;
    border-left:6px solid #16a34a;
}

/* TITLE */
.page-title{
    text-align:center;
    color:#14532d;
    margin-bottom:20px;
    font-size:26px;
}

/* TABLE */
.table-box{
    width:100%;
    overflow-x:auto;
    border-radius:14px;
    border:1px solid #bbf7d0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#14532d;
    color:white;
    padding:14px;
    font-size:14px;
    text-align:center;
}

td{
    padding:13px;
    border-bottom:1px solid #e5e7eb;
    color:#333;
    text-align:center;
    font-size:14px;
}

tr:nth-child(even){
    background:#f0fdf4;
}

tr:hover{
    background:#dcfce7;
}

/* NO DATA */
.no-data{
    text-align:center;
    padding:40px;
    color:#166534;
    font-size:24px;
}

/* BACK BUTTON */
.back-btn{
    display:inline-block;
    margin-top:25px;
    background:#14532d;
    color:white;
    padding:10px 25px;
    border-radius:25px;
    text-decoration:none;
    font-weight:bold;
}

.back-btn:hover{
    background:#166534;
}

/* FOOTER */
footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    background:#14532d;
    color:white;
    text-align:center;
    padding:15px;
    font-weight:bold;
}
</style>
</head>

<body>

<header>
    <h1>Factory Order History</h1>
</header>

<?php
session_start();

$facid=$_SESSION['facid'];
$rf=$facid;

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql1="select * from ohist where facid=$rf";
$sql2="select * from facreg where facid='$rf'";

$rs=mysql_query($sql2);
$rss=mysql_query($sql1);
$re=mysql_fetch_array($rs);
?>

<nav>
    <ul>
        <li><a href="facwel1.php">Home</a></li>
        <li><a href="farmerreg.php">Add Farmer</a></li>
        <li><a href="facfar.php">View Farmer</a></li>
    </ul>
</nav>

<div class="dashboard">

    <div class="welcome">
        Welcome, <?php echo $re[1]; ?> !
    </div>

    <?php
    if(mysql_num_rows($rss)==0)
    {
        echo "<div class='no-data'>No Order History Found</div>";
    }
    else
    {
        echo "
        <h2 class='page-title'>Order History</h2>

        <div class='table-box'>
        <table>
        <tr>
            <th>Order Id</th>
            <th>Farmer Id</th>
            <th>Factory Id</th>
            <th>Farmer Name</th>
            <th>Date</th>
            <th>Quantity</th>
            <th>Variety</th>
            <th>Price</th>
        </tr>";

        while($r=mysql_fetch_array($rss))
        {
            echo "
            <tr>
                <td>$r[0]</td>
                <td>$r[1]</td>
                <td>$r[2]</td>
                <td>$r[3]</td>
                <td>$r[4]</td>
                <td>$r[5]</td>
                <td>$r[6]</td>
                <td>$r[7]</td>
            </tr>";
        }

        echo "
        </table>
        </div>";
    }
    ?>

    <center>
        <a href="facwel1.php" class="back-btn">Back</a>
    </center>

</div>

<footer>
    Sugarcane Factory Management Portal
</footer>

</body>
</html>