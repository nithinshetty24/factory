<html>
<head>
<style>
body {
    margin: 0;
position:relative;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     background-size: cover;
display:block;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}


.box{
padding:40px;

width:absolute;
margin:70px;
border-radius:10px;
height:absolute;
background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius:22.5px;


    box-shadow: 0 15px 35px yellow;
    border: 1px solid rgba(255, 255, 255, 0.3);

}
.col_table{
  width:100%;
  border-collapse:collapse;
  background-color:#ffffff;
  border-radius:8px;
  overflow:hidden;
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
  font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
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
  
}

tr{
  background: #748bd587;

}
tr:nth-child(even){
  background-color:#f1f8e9;

}
tr:hover{
  background-color:#c8e6c9;
  transition:background-color 0.3s ease;
  cursor: pointer;
}
header {
  background: linear-gradient(90deg, #2e8b57, #9acd32); 
  padding: 20px;
  text-align: center;
  color: white;
  font-size: 24px;
  font-weight: bold;
  letter-spacing: 1px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}
footer {
  background-color: #006400;
  color: #f0f0f0;
  text-align: center;
  padding: 10px;
  font-size: 12px;
  position: fixed;
  bottom: 0;
  width: 100%;
}
.navbar {
  display: flex;
  justify-content: center;
  background-color: #006400; 
  position: relative;
  z-index: 1000;
}

.navbar a {
  color: #f0f0f0;
  padding: 14px 20px;
  text-decoration: none;
  font-weight: bold;
  display: block;
}

.navbar a:hover {
  background-color: #228b22; 
  color: #fff176;
}

.dropdown {
  position: relative;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #2e8b57;
  min-width: 160px;
  box-shadow: 0 8px 16px rgba(0,0,0,0.3);
  z-index: 9999;
}

.dropdown-content a {
  padding: 12px;
  color: white;
  display: block;
}

.dropdown-content a:hover {
  background-color: #006400;
}

.dropdown:hover .dropdown-content {
  display: block;
}


</style>
</head>
<body background="sugar.jpg">
<?php include "head3.php" ?>
<?php

echo "
    
<center><div class=box><h2>Factory Details</h2>
<center><div class=col_table><table>
<tr>
<th >Factory Id</th>
<th>Factory Name</th>
<th >Factory Owner Name</th>
<th >Factory Location</th>
<th >Factory Pincode</th>
<th >Factory Sqfeet</th>
<th >Factory type</th>
<th>Factory Opening Time</th>
<th>Factory Closing Time</th>
<th>Status</th>
<th colspan=2></th>

</tr>"
?>
<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from facreg";
$rss=mysql_query($sql1);

while($r=mysql_fetch_array($rss)){


echo"
<tr>
<td>$r[8]</td>
<td>$r[0]</td>
<td>$r[1]</td>
<td>$r[2]</td>
<td>$r[3]</td>
<td>$r[4]</td>
<td>$r[5]</td>
<td>$r[6]</td>
<td>$r[7]</td>
<td>$r[10]</td>
<td> <a href=upfac2.php?fid=$r[8]> <center><img src=up2.png height=30 width=30></img></a></td>
<td><a href=dfac2.php?fid=$r[8]><center><img src=del2.png height=30 width=30></img></a></td>
</tr>";
}
echo"</div></table>
</div>

";
?>
</body>
</html>
