<?php
session_start();

if(!isset($_SESSION['trader_id']))
{
    header("location:traderlogin.php");
    exit();
}

$facid = $_POST['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* get factory price */
$sqlp = "select * from product_price where facid='$facid'";
$rsp = mysql_query($sqlp);
$p = mysql_fetch_array($rsp);

/* get factory stock quantity */
$sqls = "select * from product_stock where facid='$facid'";
$rss = mysql_query($sqls);
$s = mysql_fetch_array($rss);

/* get factory name */
$sqlf = "select * from facreg where facid='$facid'";
$rsf = mysql_query($sqlf);
$f = mysql_fetch_array($rsf);
?>

<!DOCTYPE html>
<html>
<head>
<title>Factory Product Price</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
}

header{
    background:#14532d;
    color:white;
    padding:18px 40px;
    text-align:center;
}

.box{
    width:800px;
    margin:60px auto;
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

h2{
    color:#14532d;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:25px;
}

th,td{
    padding:14px;
    border:1px solid #c8e6c9;
    text-align:center;
}

th{
    background:#2e7d32;
    color:white;
}

.back{
    text-align:center;
    margin-top:25px;
}

.back a{
    background:#14532d;
    color:white;
    padding:10px 25px;
    text-decoration:none;
    border-radius:8px;
}
</style>
</head>

<body>

<header>
    <h1>Factory Product Price</h1>
</header>

<div class="box">
    <h2>Factory Name:<?php echo $f['fname']; ?></br> Product Details</h2>

    <table>
        <tr>
            <th>Product</th>
            <th>Price Per Quintal</th>
            <th>Available Quantity</th>
        </tr>

        <tr>
            <td>Jaggery</td>
            <td><?php echo $p['jaggery_price']; ?></td>
            <td><?php echo $s['jaggery_qty']; ?></td>
        </tr>

        <tr>
            <td>Sugar</td>
            <td><?php echo $p['sugar_price']; ?></td>
            <td><?php echo $s['sugar_qty']; ?></td>
        </tr>

        <tr>
            <td>Molasses</td>
            <td><?php echo $p['molasses_price']; ?></td>
            <td><?php echo $s['molasses_qty']; ?></td>
        </tr>

        <tr>
            <td>Bagasse</td>
            <td><?php echo $p['bagasse_price']; ?></td>
            <td><?php echo $s['bagasse_qty']; ?></td>
        </tr>
    </table>

    <div class="back">
        <a href="traderprice.php">Back</a>
    </div>
</div>

</body>
</html>