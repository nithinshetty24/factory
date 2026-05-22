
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

width:500px;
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
 table{
  border-collapse:collapse;
  border:1px solid black;
  
 
}
th{
color:white;
background: #f881f8;
 border:1px solid black;
}
td{
  color: #100f12;;
   border:1px solid black;
  
}

tr{
  background: #748bd587;

}
tr:hover{
  background: #d6d33a;
  box-shadow:0 7px 25px rgba(0,0,0.3);
}
.header h4{
    color: #7d2e3a;     
font-size: 25px;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.fg{
  display:flex;
  align-items:center;
  margin-bottom:10px;
}
.fg label{
  width:160px;
  font-weight:bold;

}
.fg input{
  flex:1;
  height:30px;
  
}
.button{
text-align:center;
margin-top:15px;
width:300px;
}

h3{
  color: #d74646;
}


</head>
</style>
<body background="sugar.jpg">

<?php include "head7.php"?>
<center><div class="box">
<?php
$farmid=$_POST['fid'];
$f1=$_POST['fname'];
$f2=$_POST['foname'];
$f3=$_POST['add'];
$f4=$_POST['pin'];
$f5=$_POST['sqfeet'];
$f6=$_POST['ft'];
$f7=$_POST['ot'];
$f8=$_POST['ct'];
$f9=$_POST['ftt'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="update facreg set fname='$f1',foname='$f2',floc='$f3',pin='$f4',sqft='$f5',ftype='$f6',otym='$f7',ctym='$f8',status='$f9' where facid='$farmid'";
mysql_query($sql1);

  echo"<br>Factory Details Updated Successfully";
echo"</div>";

echo"

</table></div ><footer><span>Sugar Factory</span></footer>"



?>
</body>
</html>
