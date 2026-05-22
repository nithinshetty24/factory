<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    position:relative;
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    background-size:cover;
    display:block;
    min-height:100vh;
}

.box{
    margin:70px;
    background:rgba(255,255,255,0.9);
    padding:40px;
    border-radius:22.5px;
    box-shadow:0px 1px 35px yellow;
    border:1px solid rgba(255,255,255,0.3);
}

.box h1{
    text-align:center;
    color:#2e7d32;
    margin-bottom:25px;
    font-size:32px;
}

.table-container{
    width:100%;
    overflow-x:auto;
}

.col_table{
    width:93%;
    border-collapse:collapse;
    background-color:#ffffff;
    border-radius:8px;
    overflow:hidden;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
    font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
    min-width:1100px;
}

th{
    background-color:#2e7d32;
    color:#ffffff;
    padding:15px;
    text-align:left;
    font-weight:600;
    text-transform:uppercase;
    font-size:0.85rem;
    letter-spacing:0.5px;
}

td{
    padding:12px 15px;
    border-bottom:1px solid #e0e0e0;
    color:#333333;
    font-size:0.9rem;
    white-space:nowrap;
}

tr{
    background:#748bd587;
}

tr:nth-child(even){
    background-color:#f1f8e9;
}

tr:hover{
    background-color:#c8e6c9;
    transition:background-color 0.3s ease;
    cursor:pointer;
}

td img{
    transition:.3s;
}

td img:hover{
    transform:scale(1.1);
}

/* Tablet */
@media screen and (max-width:768px){
    .box{
        margin:20px;
        padding:20px;
    }

    .box h1{
        font-size:24px;
    }

    th,td{
        padding:10px;
        font-size:13px;
    }
}

/* Mobile */
@media screen and (max-width:480px){
    .box{
        margin:10px;
        padding:15px;
        border-radius:12px;
    }

    .box h1{
        font-size:20px;
    }

    th,td{
        font-size:12px;
        padding:8px;
    }

    td img{
        width:24px;
        height:24px;
    }
}
</style>
</head>

<body background="sugar.jpg">

<?php include "head2.php"; ?>

<?php
$id=$_GET['tf'];

echo "
<center>
<div class='box'>
<h1>Farmer Details</h1>

<div class='table-container'>
<table class='col_table'>

<tr>
<th>Farmer Id</th>
<th>Farmer Name</th>
<th>Address</th>
<th>Contact Number</th>
<th>Pincode</th>
<th>Number Of Acres</th>
<th>Bank Account Number</th>
<th>Bank Name</th>
<th>Status</th>
<th>FacID</th>
<th>Edit</th>
<th>Delete</th>
</tr>
";

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql1="select * from fareg where facid='$id'";
$rss=mysql_query($sql1);

while($r=mysql_fetch_array($rss))
{
echo "
<tr>
<td>$r[7]</td>
<td>$r[0]</td>
<td>$r[1]</td>
<td>$r[2]</td>
<td>$r[3]</td>
<td>$r[4]</td>
<td>$r[5]</td>
<td>$r[6]</td>
<td>$r[9]</td>
<td>$r[10]</td>

<td align='center'>
<a href='upfarmer2.php?fid=$r[7]'>
<img src='up2.png' height='30' width='30'>
</a>
</td>

<td align='center'>
<a href='dfar2.php?fid=$r[7]'>
<img src='del2.png' height='30' width='30'>
</a>
</td>
</tr>
";
}

echo "
</table>
</div>

</div>
</center>
";
?>

</body>
</html>