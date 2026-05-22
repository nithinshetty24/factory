<?php
session_start();


$facid = $_POST['facid'];
$trader_id = $_POST['trader_id'];
$product = $_POST['product'];
$qty = $_POST['qty'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);


$sq = mysql_query("SELECT * FROM product_stock WHERE facid='$facid'");
$s = mysql_fetch_array($sq);


$pq = mysql_query("SELECT * FROM product_price WHERE facid='$facid'");
$p = mysql_fetch_array($pq);

$available = 0;
$price = 0;
$product_name = "";

if($product=="jaggery")
{
    $available = $s['jaggery_qty'];
    $price = $p['jaggery_price'];
    $product_name = "Jaggery";
}
else if($product=="sugar")
{
    $available = $s['sugar_qty'];
    $price = $p['sugar_price'];
    $product_name = "Sugar";
}
else if($product=="molasses")
{
    $available = $s['molasses_qty'];
    $price = $p['molasses_price'];
    $product_name = "Molasses";
}
else if($product=="bagasse")
{
    $available = $s['bagasse_qty'];
    $price = $p['bagasse_price'];
    $product_name = "Bagasse";
}

if($qty > $available)
{
    echo "<script>alert('Quantity not available'); window.history.back();</script>";
    exit();
}

$total = $qty * $price;

$_SESSION['sell_facid'] = $facid;
$_SESSION['sell_trader_id'] = $trader_id;
$_SESSION['sell_product'] = $product;
$_SESSION['sell_product_name'] = $product_name;
$_SESSION['sell_qty'] = $qty;
$_SESSION['sell_price'] = $price;
$_SESSION['sell_total'] = $total;
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell Review</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
}

header{
    background:#14532d;
    color:white;
    padding:15px 25px;
}

.box{
    width:500px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    color:#14532d;
    text-align:center;
}

.row{
    display:flex;
    justify-content:space-between;
    padding:10px;
    border-bottom:1px solid #ddd;
}

.btn{
    display:block;
    text-align:center;
    background:#14532d;
    color:white;
    padding:12px;
    text-decoration:none;
    border-radius:8px;
    margin-top:20px;
}

.back{
    display:block;
    text-align:center;
    background:#dc2626;
    color:white;
    padding:12px;
    text-decoration:none;
    border-radius:8px;
    margin-top:10px;
}
</style>
</head>

<body>

<header>
    <h2>Review Sale</h2>
</header>

<div class="box">

<h2>Sale Details</h2>

<div class="row">
    <b>Product</b>
    <span><?php echo $product_name; ?></span>
</div>

<div class="row">
    <b>Quantity</b>
    <span><?php echo $qty; ?> Quintal</span>
</div>

<div class="row">
    <b>Price Per Quintal</b>
    <span><?php echo $price; ?></span>
</div>

<div class="row">
    <b>Total Amount</b>
    <span><?php echo $total; ?></span>
</div>

<a class="btn" href="sell_placeorder.php">Confirm Sale</a>
<a class="back" href="javascript:history.back()">Back</a>

</div>

</body>
</html>