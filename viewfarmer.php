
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


    box-shadow: 10px 15px 35px yellow;
    box-shadow: 0px 1px 35px yellow;

   

    border: 1px solid rgba(255, 255, 255, 0.3);

}
 .col_table{
  width:93%;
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
.header h4{
    color: #7d2e3a;     
font-size: 25px;
    letter-spacing: 1px;
    text-transform: uppercase;
}





</head>
</style>
<body background="sugar.jpg">
<?php include "head2.php"?>
<?php
echo"<center><div class=box> 
<h1>Farmer Details</h1><div class=col_table><table>
<tr><th>Farmer Id</th>
<th>Farmer Name</th>
<th >Address</th>
<th >Contact Number</th>
<th > Pincode</th>
<th >Number Of Acres</th>
<th >Bank Account Number</th>
<th >Bank Name</th>
<th>Status</th>

<th>
</th>
<th>
</th>
</tr>";

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from fareg";
$rss=mysql_query($sql1);

while($r=mysql_fetch_array($rss))
{
  echo"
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

<td> <a href=upfarmer2.php?fid=$r[7]> <center><img src=up2.png height=30 width=30></img></a></td>
<td><a href=dfar2.php?fid=$r[7]><center><img src=del2.png height=30 width=30></img></a></td>

</tr>";
}
echo"

</div></table></div >"



?>
</body>
</html>
