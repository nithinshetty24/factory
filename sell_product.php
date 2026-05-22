<?php
session_start();



$facid = $_SESSION['facid'];
$tid = $_GET['tid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$tq = mysql_query("SELECT * FROM trader WHERE trader_id='$tid' AND factory_id='$facid'");
$t = mysql_fetch_array($tq);


$sq = mysql_query("SELECT * FROM product_stock WHERE facid='$facid'");
$s = mysql_fetch_array($sq);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell Product</title>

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
    display:flex;
    justify-content:space-between;
}

.container{
    width:500px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
    color:#14532d;
    margin-bottom:10px;
}

.stock{
    font-size:14px;
    margin-bottom:15px;
}

select, input{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

button{
    width:100%;
    padding:12px;
    background:#14532d;
    color:white;
    border:none;
    border-radius:8px;
    margin-top:20px;
    font-size:16px;
}

.back{
    color:white;
    text-decoration:none;
    background:red;
    padding:6px 12px;
    border-radius:5px;
}

footer{
    margin-top:40px;
    background:#14532d;
    color:white;
    text-align:center;
    padding:10px;
}
</style>
</head>

<body>

<header>
    <h2>Sell Product</h2>
    <a class="back" href="factory_sell.php">Back</a>
</header>

<div class="container">

<h2>Trader Details</h2>
<p><b>ID:</b> <?php echo $t['trader_id']; ?></p>
<p><b>Name:</b> <?php echo $t['trader_name']; ?></p>

<hr>

<h2>Available Stock</h2>
<div class="stock">Jaggery: <?php echo $s['jaggery_qty']; ?> Quintal</div>
<div class="stock">Sugar: <?php echo $s['sugar_qty']; ?> Quintal</div>
<div class="stock">Molasses: <?php echo $s['molasses_qty']; ?> Quintal</div>
<div class="stock">Bagasse: <?php echo $s['bagasse_qty']; ?> Quintal</div>

<hr>

<form method="post" action="sell_review.php">

<input type="hidden" name="facid" value="<?php echo $facid; ?>">
<input type="hidden" name="trader_id" value="<?php echo $tid; ?>">

<label>Select Product</label>
<select name="product">
    <option value="jaggery">Jaggery</option>
    <option value="sugar">Sugar</option>
    <option value="molasses">Molasses</option>
    <option value="bagasse">Bagasse</option>
</select>

<label>Enter Quantity</label>
<input type="number" name="qty" required placeholder="Enter quantity">

<button type="submit">Proceed</button>

</form>

</div>

<footer>
2026 Sugar Factory Management System
</footer>

</body>
</html>