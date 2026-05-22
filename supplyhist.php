<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Farmer Order History</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(135deg,#edf7ed,#ffffff);
    min-height:100vh;
}

/* top bar */
.topbar{
    background:#2e7d32;
    color:white;
    padding:18px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 3px 12px rgba(0,0,0,.15);
}

.topbar h1{
    font-size:28px;
}

.actions{
    display:flex;
    align-items:center;
    gap:20px;
}

.actions img{
    width:45px;
    height:45px;
    border-radius:50%;
    border:2px solid white;
}

.actions a{
    text-decoration:none;
    color:white;
    font-weight:bold;
    background:rgba(255,255,255,.18);
    padding:10px 18px;
    border-radius:8px;
    transition:.3s;
}

.actions a:hover{
    background:white;
    color:#2e7d32;
}

/* search box */
.search-box{
    width:90%;
    margin:35px auto 20px;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.search-box form{
    display:flex;
    justify-content:center;
    gap:15px;
    flex-wrap:wrap;
}

.search-box input[type=date]{
    padding:12px 18px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    outline:none;
}

.search-box button{
    padding:12px 25px;
    border:none;
    border-radius:8px;
    background:#2e7d32;
    color:white;
    cursor:pointer;
    font-weight:600;
    transition:.3s;
}

.search-box button:hover{
    background:#1b5e20;
}

.reset-btn{
    text-decoration:none;
    background:#607d8b;
    color:white;
    padding:12px 25px;
    border-radius:8px;
    font-weight:600;
}

/* table container */
.box{
    width:95%;
    margin:auto;
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
}

.box h1{
    color:#2e7d32;
    margin-bottom:20px;
}

/* table */
.col_table{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#2e7d32;
    color:white;
    padding:15px;
    text-align:left;
    font-size:14px;
    text-transform:uppercase;
}

td{
    padding:14px;
    border-bottom:1px solid #ddd;
    font-size:14px;
}

tr:nth-child(even){
    background:#f1f8e9;
}

tr:hover{
    background:#dcedc8;
    transition:.3s;
}

/* buttons */
.bottom-btn{
    margin-top:25px;
}

.bottom-btn a{
    text-decoration:none;
    background:#2e7d32;
    color:white;
    padding:12px 25px;
    border-radius:8px;
    font-weight:bold;
}

.nodata{
    text-align:center;
    font-size:24px;
    color:#666;
    padding:50px;
}
</style>
</head>
<body>

<div class="topbar">
    <h1>🌾 ರೈತ</h1>
    <div class="actions">
        <img src="farm.jpg">
        <a href="neww.html">Logout</a>
    </div>
</div>

<?php
session_start();
$rf=$_SESSION['farmid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);



$sql1="select * from ohist where farid='$rf'";
$rss=mysql_query($sql1);
?>

<div class="search-box">
<form method="post" action="suppfar.php">
    <input type="date" name="dt" required>
    <button type="submit" name="search">Search</button>
    
</form>
</div>

<div class="box">
<h1>Order History</h1>

<?php
if(mysql_num_rows($rss)==0)
{
    echo "<div class='nodata'>No Supplied History</div>";
}
else
{
echo "
<div class='col_table'>
<table>
<tr>
    <th>Order ID</th>
    <th>Farmer ID</th>
    <th>Factory ID</th>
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

echo "</table></div>";
}
?>

<div class="bottom-btn">
    <a href="farmerwel.php">Back</a>
</div>

</div>

</body>
</html>