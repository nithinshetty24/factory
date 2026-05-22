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

width:1200px;
margin:70px;
border-radius:10px;
height:absolute;
background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius:22.5px;


    box-shadow: 0 15px 35px yellow;
    border: 1px solid rgba(255, 255, 255, 0.3);

}
table{
  border-collapse:collapse;
  border:1px solid black;
  
  
 
}
th{
color:red;
background: #9be82f;
 border:1px solid black;
}
td{
  color: #100f12;;
   border:1px solid black;
  
   
  
  
}

tr{
  background: #f1c51687;
 
  

}
tr:hover{
  background: #3aa0d6;
  box-shadow:0 7px 25px rgba(0,0,0.3);
 
  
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
<?php include "head2.php"?>
<?php
echo"
<center><div class=box><h2>Employee Details</h2>
<center><table border=0>
<tr><th width=200>Employee Name<n/th>
<th width=200>Location</th>
<th width=200>Contact Number</th>
<th width=200>E-mail Adrress</th>
<th width=200>Aadhar Number</th>
<th width=200>Pincode</th>
<th width=200>Bank Account Number</th>
<th width=200>Bank Name</th>
</tr>"
?>
<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from emp";
$rss=mysql_query($sql1);

while($r=mysql_fetch_array($rss)){


echo"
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
echo"</table>
</div>

<footer><span>Sugarcane factory</span></footer>";
?>
</body>
</html>
