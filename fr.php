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
h2{
  color:maroon;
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
th{
color:red;
}
td{
  color:blue;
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
h1{
  color: #e84040;
}


</style>
</head>
<body background="sugar.jpg">
<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from facreg order by facid DESC LIMIT 1";
$rss=mysql_query($sql1);
$r=mysql_fetch_array($rss);
$t=$r[8];
$t+=1;

$fn=$_POST['fname'];
$fon=$_POST['foname'];
$fll=$_POST['fl'];
$pinn=$_POST['pin'];
$sq=$_POST['sqf'];
$ftt=$_POST['ft'];

$fot=$_POST['ot'];
$fct=$_POST['ct'];

$pass=substr($fon,0,3);
$pass1=$pass.$t;
$st='Inactive';


$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql="INSERT INTO facreg VALUES('$fn','$fon','$fll','$pinn','$sq','$ftt','$fot','$fct','$t','$pass1','$st')";
$rs=mysql_query($sql);






echo "<header>E-Factory 
                Sugarcane Management System</header>
    <div class=navbar>
  <a href=neww.html>Home</a>
</div>
<center><div class=box><h1>Factory Details</h1>
<center><table border=2>
<tr>
<th width=200>Factory Id</th>
<th width=200>Factory Name</th>
<th width=200>Factory Owner Name</th>
<th width=200>Factory Location</th>
<th width=200>Factory Pincode</th>
<th width=200>Factory Sqfeet</th>
<th width=200>Factory type</th>
<th width=200>Factory Opening Time</th>
<th width=200>Factory Closing Time</th>
</tr>"
?>
<?php
echo"
<tr>
<td>$t</td>
<td>$fn</td>
<td>$fon</td>
<td>$fll</td>
<td>$pinn</td>
<td>$sq</td>
<td>$ftt</td>
<td>$fot</td>
<td>$fct</td>
</tr>";


echo"</table>
<h2>Factory Registered Successfully...</h2>
<h2>Your ID=$t</h2>
<h2>Your Password=$pass1</h2>
</div>


<footer><span>Sugarcane factory</span></footer>";
?>
</body>
</html>
