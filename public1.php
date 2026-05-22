<?php

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql="select * from facreg";
$rs=mysql_query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Public Product Market</title>

    <style>
        body{
            margin:0;
            font-family:'Segoe UI',sans-serif;
            background:#f5fff7;
        }

        header{
            background:#14532d;
            color:white;
            padding:18px 50px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 3px 15px rgba(0,0,0,.15);
        }

        .left h1{
            margin:0;
            font-size:28px;
        }

        .left span{
            font-size:14px;
            opacity:.9;
        }

        .right{
            display:flex;
            align-items:center;
            gap:15px;
        }

        .right span{
            font-size:17px;
            font-weight:600;
            background:rgba(255,255,255,.15);
            padding:10px 18px;
            border-radius:30px;
        }

        .home-btn{
            background:white;
            color:#14532d;
            text-decoration:none;
            padding:10px 22px;
            border-radius:30px;
            font-weight:bold;
        }

        .hero{
            text-align:center;
            padding:55px 20px;
            background:linear-gradient(135deg,#dff7e4,#ffffff);
        }

        .hero h2{
            margin:0;
            color:#14532d;
            font-size:38px;
        }

        .hero p{
            color:#555;
            margin-top:12px;
            font-size:18px;
        }

        .container{
            width:92%;
            margin:40px auto;
        }

        .market-box{
            background:white;
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 5px 25px rgba(0,0,0,.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#198754;
            color:white;
            padding:18px;
            font-size:15px;
            text-align:center;
        }

        td{
            padding:18px;
            text-align:center;
            border-bottom:1px solid #eee;
            font-size:15px;
        }

        tr:hover{
            background:#f7fff8;
        }

        .price{
            color:#0f5132;
            font-weight:bold;
            font-size:16px;
        }

        .buy-btn{
            background:#14532d;
            color:white;
            text-decoration:none;
            padding:10px 22px;
            border-radius:30px;
            font-weight:bold;
            display:inline-block;
        }

        footer{
            margin-top:60px;
            background:#14532d;
            color:white;
            text-align:center;
            padding:18px;
            font-size:15px;
        }
    </style>
</head>

<body>

<header>
    <div class="left">
        <h1>Sugar Factory Marketplace</h1>
        
    </div>

    <div class="right">
        <span>Welcome </span>
        <a href="neww.html" class="home-btn">Home</a>
    </div>
</header>



<div class="container">
    <div class="market-box">

        <table>
            <tr>
                <th>Factory ID</th>
                <th>Factory Name</th>
                <th>Location</th>
                <th>Jaggery Price</th>
                <th>Sugar Price</th>
                <th>Molasses Price</th>
                <th>Bagasse Price</th>
               
            </tr>

            <?php
            while($r=mysql_fetch_array($rs))
            {
                $id=$r['facid'];

                $sql2="select * from product_price where Facid='$id'";
                $rs2=mysql_query($sql2);
                $p=mysql_fetch_array($rs2);
            ?>

            <tr>
                <td><?php echo $r['facid']; ?></td>
                <td><?php echo $r['fname']; ?></td>
                <td><?php echo $r['floc']; ?></td>

                <td class="price"><?php echo $p['jaggery_price']; ?></td>
                <td class="price"><?php echo $p['sugar_price']; ?></td>
                <td class="price"><?php echo $p['molasses_price']; ?></td>
                <td class="price"><?php echo $p['bagasse_price']; ?></td>

            </tr>

            <?php } ?>

        </table>

    </div>
</div>

<footer>
    2026 Sugar Factory Management Portal
</footer>

</body>
</html>