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

width:800px;
margin:70px;
height:absolute;
border-radius:10px;
height:400px;
background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius:22.5px;


    box-shadow: 10px 15px 35px yellow;
    box-shadow: 0px 1px 35px yellow;

   

    border: 1px solid rgba(255, 255, 255, 0.3);

}
 th{
color:red;
}
.header h4{
    color: #2e7d32;     
font-size: 25px;
    letter-spacing: 1px;
    text-transform: uppercase;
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
  color: #f04949;
}

h2{
  color: #ecae12;
}


</head>
</style>
<body background="sugar.jpg">
<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from fareg order by farid DESC LIMIT 1";
$rs=mysql_query($sql1);
$r=mysql_fetch_array($rs);
$t=$r[7];
$t+=1;
$sta="Inactive";

$fn=$_POST['fname'];
$fll=$_POST['fl'];
$ph=$_POST['phno'];

$pinn=$_POST['pin'];
$sq=$_POST['acre'];
$ftt=$_POST['bano'];
$fot=$_POST['bn'];
$fpp=$_POST['fp'];
$rr=$_POST['facid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql="INSERT INTO fareg VALUES('$fn','$fll','$ph','$pinn','$sq','$ftt','$fot','$t','$fpp','$sta','$rr')";
$rs=mysql_query($sql);



echo "<header>E-Factory 
                Sugarcane Management System</header>
                <div class=navbar>
  <a href=facwel1.php>Home</a>
  
</div><center><div class=box> 
<h1>Farmer Details</h1><table border=2>

<tr>
<th>Farmer Id</th>
<th>Farmer Name</th>
<th>Address</th>
<th>Contact Number</th>
<th> Pincode</th>
<th>Number Of Acres</th>
<th>Bank Account Number</th>
<th>Bank Name</th>
<th>Factory Id</th>
</tr>
<tr>
<td>$t</td>
<td>$fn</td>
<td>$fll</td>
<td>$ph</td>

<td>$pinn</td>
<td>$sq</td>
<td>$ftt</td>
<td>$fot</td>
<td>$rr</td>

</tr>
</table>
<h2> Farmer Registered Successfully....</h2>
<a href=facwel1.php>BACK</a>



</div >


<footer><span>Sugar Factory</span></footer>"



?>
</body>
</html>
