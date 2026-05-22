<html>
<head>
<style>
.cl{
background: rgba(255, 255, 255, 0.9);
    padding: 20px;
    border-radius:22.5px;
	width:600px;

margin:100px;

    box-shadow: 0 15px 35px green;
    border: 1px solid rgba(255, 255, 255, 0.3);
}
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background-image: url('sugar.jpg');
  background-size: cover;
  background-position: center;
}


header {
  background: linear-gradient(90deg, #2e8b57, #9acd32); 
  padding: 20px;
  text-align: center;
  color: white;
	width:100%;
  font-size: 24px;
  font-weight: bold;
  letter-spacing: 1px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.3);
}
   
h6{
font-size:25px;
color:red;
}
.footer {
  background-color: #006400;
  color: #f0f0f0;
  text-align: center;
  padding: 10px;
  font-size: 12px;
  position: fixed;
  bottom: 0;
  width: 100%;
}



</style>
</head>
<body >

  <?php include "head1.php";?>
<?php
$n=$_POST['fid'];
$p=$_POST['pwd'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from facreg where facid='$n'";
$rss=mysql_query($sql1);
$r=mysql_fetch_array($rss);




if(($n=="$r[8]" && $p=="$r[9]"))
{
  if("$r[10]"=="accept"){
    session_start();
    $_SESSION['facid']=$n;

  header("location:facwel1.php");

  
  }
  else if("$r[10]"=="reject"){
    echo "
<center><div class=cl>
<h6>Your Request was Rejected Contact Admin!!!</h6></div>";
  }
  else{
    echo "
<center><div class=cl>
<h6>Please Wait Your Details Under Verificaton..!!!</h6></div>";
  }
  }
	


else
{
echo "
<center><div class=cl>
<h6>Invalid UserName and Password!!!</h6></div><div class=footer>
                <span>SugarCane Factory</span>
            </div>";
}
?>
</body>
</html>