<?php
session_start();

$facid = $_SESSION['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* fetch trader sales for this factory */
$sql = "select * from trader_sale where factory_id='$facid'";
$rs = mysql_query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trader Sales History</title>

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
            padding:18px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        h2{
            margin:0;
        }

        .main{
            flex:1;
        }

        .back{
            display:inline-block;
            margin:20px 30px;
            text-decoration:none;
            background:#14532d;
            color:white;
            padding:10px 20px;
            border-radius:6px;
            font-weight:bold;
        }

        .container{
            width:95%;
            margin:10px auto 30px;
            background:white;
            border-radius:12px;
            overflow:hidden;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th{
            background:#198754;
            color:white;
            padding:15px;
            text-align:center;
        }

        td{
            padding:14px;
            text-align:center;
            border-bottom:1px solid #eee;
        }

        tr:hover{
            background:#f8fff9;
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
    <h2>Trader Sales History</h2>
    <div>Factory ID : <?php echo $facid; ?></div>
</header>

<div class="main">

    <a href="facwel1.php" class="back">Back</a>

    <div class="container">

        <table>
            <tr>
                <th>Sale ID</th>
                <th>Trader ID</th>
                <th>Products</th>
                <th>Total</th>
                <th>Address</th>
                <th>Date</th>
            </tr>

            <?php
            while($r = mysql_fetch_array($rs))
            {
            ?>
            <tr>
                <td><?php echo $r['sale_id']; ?></td>
                <td><?php echo $r['trader_id']; ?></td>
                <td><?php echo $r['products']; ?></td>
                <td><?php echo $r['total']; ?></td>
                <td><?php echo $r['address']; ?></td>
                <td><?php echo $r['sale_date']; ?></td>
            </tr>
            <?php
            }
            ?>

        </table>

    </div>

</div>

<footer>
    Sugarcane Factory Management Portal
</footer>

</body>
</html>             