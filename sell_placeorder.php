<?php
session_start();

$facid = $_SESSION['sell_facid'];
$trader_id = $_SESSION['sell_trader_id'];
$product = $_SESSION['sell_product'];
$product_name = $_SESSION['sell_product_name'];
$qty = $_SESSION['sell_qty'];
$price = $_SESSION['sell_price'];
$total = $_SESSION['sell_total'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);


$sqlt = "select * from trader where trader_id='$trader_id'";
$rst = mysql_query($sqlt);
$t = mysql_fetch_array($rst);

$address = $t['address'];
$phone=$t['phone'];

$products = $product_name . "(" . $qty . ")-" . $total;

if($product=="jaggery")
{
    mysql_query("update product_stock set jaggery_qty=jaggery_qty-$qty where facid='$facid'");
}
else if($product=="sugar")
{
    mysql_query("update product_stock set sugar_qty=sugar_qty-$qty where facid='$facid'");
}
else if($product=="molasses")
{
    mysql_query("update product_stock set molasses_qty=molasses_qty-$qty where facid='$facid'");
}
else if($product=="bagasse")
{
    mysql_query("update product_stock set bagasse_qty=bagasse_qty-$qty where facid='$facid'");
}


mysql_query("insert into trader_sale(factory_id,trader_id,products,total,sale_date,address,phone)
values('$facid','$trader_id','$products','$total',curdate(),'$address','$phone')");
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell Success</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
    color:#14532d;
}

header{
    background:#14532d;
    color:white;
    padding:20px 35px;
    font-size:24px;
    font-weight:bold;
}

.box{
    width:650px;
    margin:45px auto;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#14532d;
}

.row{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #ddd;
}

.btn{
    display:block;
    margin-top:25px;
    text-align:center;
    background:#14532d;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:8px;
}

footer{
    margin-top:40px;
    background:#14532d;
    color:white;
    text-align:center;
    padding:14px;
}
</style>
</head>

<body>

<header>Sell Confirmation</header>

<div class="box">

<h2>Product Sold Successfully</h2>

<div class="row">
    <b>Trader ID</b>
    <span><?php echo $trader_id; ?></span>
</div>

<div class="row">
    <b>Trader Name</b>
    <span><?php echo $t['trader_name']; ?></span>
</div>

<div class="row">
    <b>Address</b>
    <span><?php echo $t['address']; ?></span>
</div>

<div class="row">
    <b>Phone</b>
    <span><?php echo $t['phone']; ?></span>
</div>

<div class="row">
    <b>Factory ID</b>
    <span><?php echo $facid; ?></span>
</div>

<div class="row">
    <b>Product</b>
    <span><?php echo $products; ?></span>
</div>

<div class="row">
    <b>Total Amount</b>
    <span><?php echo $total; ?></span>
</div>

<div class="row">
    <b>Sell Date</b>
    <span><?php echo date("d-m-Y"); ?></span>
</div>

<a href="facwel1.php" class="btn">Back to Dashboard</a>

</div>

<footer>
Sugar Factory Management System
</footer>

</body>
</html>