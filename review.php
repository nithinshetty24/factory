<?php
session_start();

$facid=$_POST['facid'];
$data=$_POST['product'];

$_SESSION['facid']=$facid;
$_SESSION['product']=$data;

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql="select * from product_price where facid='$facid'";
$rs=mysql_query($sql);
$p=mysql_fetch_array($rs);

$total=0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Review</title>

    <style>
        html,body{
            height:100%;
            margin:0;
            font-family:Segoe UI;
            background:#f4fff7;
        }

        body{
            display:flex;
            flex-direction:column;
        }

        header{
            background:#14532d;
            color:white;
            padding:15px 25px;
            font-size:22px;
            font-weight:bold;
        }

        .box{
            width:700px;
            margin:30px auto;
            background:white;
            padding:25px;
            border-radius:10px;
            border:1px solid #ddd;
        }

        .item{
            background:#f9fff9;
            border:1px solid #d7e8d9;
            border-radius:10px;
            padding:18px;
            margin-bottom:18px;
            line-height:1.9;
        }

        .title{
            font-size:20px;
            font-weight:bold;
            color:#14532d;
            margin-bottom:10px;
            border-bottom:1px solid #ddd;
            padding-bottom:8px;
        }

        .row{
            font-size:16px;
            color:#333;
        }

        .label{
            font-weight:bold;
            color:#14532d;
            display:inline-block;
            width:140px;
        }

        .totalbox{
            margin-top:20px;
            padding:18px;
            background:#14532d;
            color:white;
            border-radius:10px;
            text-align:right;
            font-size:24px;
            font-weight:bold;
        }

        button{
            width:100%;
            padding:14px;
            margin-top:20px;
            border:none;
            border-radius:8px;
            background:#14532d;
            color:white;
            font-size:17px;
            cursor:pointer;
        }

        footer{
            margin-top:auto;
            background:#14532d;
            color:white;
            text-align:center;
            padding:12px;
        }
    </style>
</head>

<body>

<header>
    Order Review
</header>

<div class="box">

<?php
if(@$data['jaggery']['select']==1)
{
    $qty=$data['jaggery']['qty'];
    $price=$p['jaggery_price'];
    $sub=$qty*$price;
    $total+=$sub;

    echo "
    <div class='item'>
        <div class='title'>Jaggery</div>
        <div class='row'><span class='label'>Quantity:</span> $qty Quintal</div>
        <div class='row'><span class='label'>Price:</span> $price / Quintal</div>
        <div class='row'><span class='label'>Subtotal:</span> $sub</div>
    </div>";
}

if(@$data['sugar']['select']==1)
{
    $qty=$data['sugar']['qty'];
    $price=$p['sugar_price'];
    $sub=$qty*$price;
    $total+=$sub;

    echo "
    <div class='item'>
        <div class='title'>Sugar</div>
        <div class='row'><span class='label'>Quantity:</span> $qty Quintal</div>
        <div class='row'><span class='label'>Price:</span> $price / Quintal</div>
        <div class='row'><span class='label'>Subtotal:</span> $sub</div>
    </div>";
}

if(@$data['molasses']['select']==1)
{
    $qty=$data['molasses']['qty'];
    $price=$p['molasses_price'];
    $sub=$qty*$price;
    $total+=$sub;

    echo "
    <div class='item'>
        <div class='title'>Molasses</div>
        <div class='row'><span class='label'>Quantity:</span> $qty Quintal</div>
        <div class='row'><span class='label'>Price:</span> $price / Quintal</div>
        <div class='row'><span class='label'>Subtotal:</span> $sub</div>
    </div>";
}

if(@$data['bagasse']['select']==1)
{
    $qty=$data['bagasse']['qty'];
    $price=$p['bagasse_price'];
    $sub=$qty*$price;
    $total+=$sub;

    echo "
    <div class='item'>
        <div class='title'>Bagasse</div>
        <div class='row'><span class='label'>Quantity:</span> $qty Quintal</div>
        <div class='row'><span class='label'>Price:</span> $price / Quintal</div>
        <div class='row'><span class='label'>Subtotal:</span> $sub</div>
    </div>";
}

$_SESSION['total']=$total;
?>

<div class="totalbox">
    Total : <?php echo $total; ?>
</div>

<form method="post" action="placeorder.php">
    <button>Place Order</button>
</form>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>