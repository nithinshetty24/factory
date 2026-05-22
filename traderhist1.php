<?php
session_start();



$trader_id = $_SESSION['trader_id'];
$date = $_POST['date'];


$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql = "select * from trader_sale 
        where trader_id='$trader_id' 
        and sale_date='$date'";

$rs = mysql_query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Selected Date Buying History</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
}

header{
    background:#14532d;
    color:white;
    padding:18px;
    text-align:center;
}

.box{
    width:1000px;
    margin:40px auto;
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
    padding:13px;
    border:1px solid #c8e6c9;
    text-align:center;
}

th{
    background:#2e7d32;
    color:white;
}

tr:nth-child(even){
    background:#f1f8e9;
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
    <h1>Buying History By Date</h1>
</header>

<div class="box">
    <h2>Buying History on <?php echo $date; ?></h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Factory ID</th>
            <th>Products</th>
            <th>Total Amount</th>
            <th>Address</th>
            <th>Date</th>
        </tr>

        <?php
        if(mysql_num_rows($rs) > 0)
        {
            while($row = mysql_fetch_array($rs))
            {
        ?>
        <tr>
            <td><?php echo $row['sale_id']; ?></td>
            <td><?php echo $row['factory_id']; ?></td>
            <td><?php echo $row['products']; ?></td>
            <td><?php echo $row['total']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['sale_date']; ?></td>
        </tr>
        <?php
            }
        }
        else
        {
        ?>
        <tr>
            <td colspan="6">No buying history found for this date</td>
        </tr>
        <?php
        }
        ?>
    </table>

    <div class="back">
        <a href="traderhist.php">Back</a>
    </div>
</div>

</body>
</html>