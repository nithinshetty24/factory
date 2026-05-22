<?php
session_start();

$bid=$_SESSION['bid'];
$facid=$_SESSION['facid'];
$data=$_SESSION['product'];
$total=$_SESSION['total'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* buyer details */
$sqlb="select * from buyer where bid='$bid'";
$rsb=mysql_query($sqlb);
$b=mysql_fetch_array($rsb);

$address=$b['address'];

/* product prices */
$sql="select * from product_price where facid='$facid'";
$rs=mysql_query($sql);
$p=mysql_fetch_array($rs);

$products="";

/* jaggery */
if(@$data['jaggery']['select']==1)
{
    $qty=$data['jaggery']['qty'];
    $price=$p['jaggery_price'];
    $sub=$qty*$price;

    $products.="Jaggery($qty)-$sub, ";

    mysql_query("update product_stock set jaggery_qty=jaggery_qty-$qty where facid='$facid'");
}

/* sugar */
if(@$data['sugar']['select']==1)
{
    $qty=$data['sugar']['qty'];
    $price=$p['sugar_price'];
    $sub=$qty*$price;

    $products.="Sugar($qty)-$sub, ";

    mysql_query("update product_stock set sugar_qty=sugar_qty-$qty where facid='$facid'");
}

/* molasses */
if(@$data['molasses']['select']==1)
{
    $qty=$data['molasses']['qty'];
    $price=$p['molasses_price'];
    $sub=$qty*$price;

    $products.="Molasses($qty)-$sub, ";

    mysql_query("update product_stock set molasses_qty=molasses_qty-$qty where facid='$facid'");
}

/* bagasse */
if(@$data['bagasse']['select']==1)
{
    $qty=$data['bagasse']['qty'];
    $price=$p['bagasse_price'];
    $sub=$qty*$price;

    $products.="Bagasse($qty)-$sub";

    mysql_query("update product_stock set bagasse_qty=bagasse_qty-$qty where facid='$facid'");
}

/* save order */
mysql_query("insert into orders(bid,facid,products,total,odate,address)
values('$bid','$facid','$products','$total',curdate(),'$address')");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>

    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:#f4fff7;
        }

        header{
            background:#14532d;
            color:white;
            padding:18px 30px;
            font-size:24px;
            font-weight:bold;
        }

        .box{
            width:700px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:12px;
            border:1px solid #ddd;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        h2{
            text-align:center;
            color:#14532d;
            margin-top:0;
            margin-bottom:25px;
        }

        .row{
            padding:14px 0;
            border-bottom:1px solid #eee;
            font-size:17px;
            line-height:1.8;
        }

        b{
            color:#14532d;
            display:inline-block;
            width:180px;
        }

        .btn{
            display:block;
            margin-top:25px;
            text-align:center;
            background:#14532d;
            color:white;
            text-decoration:none;
            padding:14px;
            border-radius:8px;
            font-size:16px;
            font-weight:bold;
        }

        footer{
            margin-top:50px;
            background:#14532d;
            color:white;
            text-align:center;
            padding:12px;
        }
    </style>
</head>

<body>

<header>
    Order Confirmation
</header>

<div class="box">

    <h2>Purchase Successful</h2>

    <div class="row"><b>Buyer ID:</b> <?php echo $bid; ?></div>
    <div class="row"><b>Buyer Name:</b> <?php echo $b['name']; ?></div>
    <div class="row"><b>Email:</b> <?php echo $b['email']; ?></div>
    <div class="row"><b>Phone:</b> <?php echo $b['phone']; ?></div>
    <div class="row"><b>Delivery Address:</b> <?php echo $address; ?></div>
    <div class="row"><b>Factory ID:</b> <?php echo $facid; ?></div>
    <div class="row"><b>Products:</b> <?php echo $products; ?></div>
    <div class="row"><b>Total Amount:</b> <?php echo $total; ?></div>
    <div class="row"><b>Order Date:</b> <?php echo date("d-m-Y"); ?></div>

    <a href="public1.php" class="btn">back</a>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>