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
th{
color:red;
}
td{
  color:blue;
}
td:hover{
  color: #ec0bc3;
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
$fn=$_POST['fname'];
$fll=$_POST['fl'];
$cn=$_POST['cno'];
$em=$_POST['email'];
$an=$_POST['adno'];
$pinn=$_POST['pin'];
$ba=$_POST['bac'];
$bn=$_POST['bname'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql="INSERT INTO emp VALUES('$fn','$fll','$cn','$em','$an','$pinn','$ba','$bn')";
$rs=mysql_query($sql);






echo "<header>E-Factory 
                Sugarcane Management System</header>
    <div class=navbar>
  <a href=neww.html>Home</a>
  
  <div class=dropdown>
    <a href=#>Farmer</a>
    <div class=dropdown-content>
      <a href=farmerreg.html>Register Farmer</a>
      <a href=viewfarmer.php>View Farmer</a>
    </div>
  </div>
  
  <div class=dropdown>
    <a href=#>Factory</a>
    <div class=dropdown-content>
      <a href=ggg.html>Factory Registration</a>
      <a href=factory.php>View Factory</a>
    </div>
  </div>
  
  <div class=dropdown>

  <a href=#>Employee</a>
  <div class=dropdown-content>
    <a href=empreg.html>Employee Register</a>
    <a href=emp.php>View Employees</a>
  </div>
  </div>
  <a href=admin.html>Admin</a>
</div>
<center><div class=box><h1>Employee Details</h1>
<center><table border=2>
<tr><th width=200>EmployeeName</th>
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
echo"
<tr>
<td>$fn</td>
<td>$fll</td>
<td>$cn</td>
<td>$em</td>
<td>$an</td>
<td>$pinn</td>
<td>$ba</td>
<td>$bn</td>
</tr>";


echo"</table>
<h2>Employee Registered Successfully...</h2>
</div>


<footer><span>Sugarcane factory</span></footer>";
?>
</body>
</html>
