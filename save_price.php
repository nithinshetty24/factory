<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$facid=$_POST['facid'];
$sugar=$_POST['sugar_price'];
$jaggery=$_POST['jaggery_price'];
$molasses=$_POST['molasses_price'];
$bagasse=$_POST['bagasse_price'];

$sql1="select count(*) from product_price where Facid='$facid'";
$rs=mysql_query($sql1);
$r=mysql_fetch_array($rs);

if($r[0]>0)
{
    mysql_query("update product_price set
    sugar_price='$sugar',
    jaggery_price='$jaggery',
    molasses_price='$molasses',
    bagasse_price='$bagasse'
    where Facid='$facid'");
}
else
{
    mysql_query("insert into product_price values(
    '$facid','$sugar','$jaggery','$molasses','$bagasse')");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Save Price</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body{
      margin:0;
      font-family:'Segoe UI',sans-serif;
      background:linear-gradient(135deg,#e8f5e9,#f1f8f4);
    }

    header{
      background:#1b5e20;
      color:white;
      padding:15px 30px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow:0 2px 10px rgba(0,0,0,0.2);
    }

    header h1{
      margin:0;
      font-size:22px;
    }

    .date{
      font-size:14px;
      opacity:0.9;
    }

    nav{
      background:#2e7d32;
      padding:10px 20px;
    }

    nav ul{
      list-style:none;
      display:flex;
      gap:20px;
      margin:0;
      padding:0;
    }

    nav a{
      color:white;
      text-decoration:none;
      font-weight:500;
    }

    nav a:hover{
      color:#c8e6c9;
    }

    .dashboard{
      padding:60px 30px;
      max-width:900px;
      margin:auto;
    }

    .success-box{
      width:500px;
      margin:auto;
      background:white;
      padding:50px;
      border-radius:15px;
      box-shadow:0 5px 25px rgba(0,0,0,0.12);
      text-align:center;
    }

    .icon{
      font-size:70px;
      color:#2e7d32;
      margin-bottom:20px;
    }

    .success-box h2{
      color:#1b5e20;
      margin-bottom:10px;
      font-size:30px;
    }

    .success-box p{
      color:#555;
      font-size:18px;
      margin-bottom:30px;
    }

    .btn{
      display:inline-block;
      padding:12px 35px;
      background:linear-gradient(45deg,#2e7d32,#1b5e20);
      color:white;
      text-decoration:none;
      border-radius:30px;
      font-size:16px;
      font-weight:bold;
      transition:.3s;
    }

    .btn:hover{
      transform:translateY(-2px);
      box-shadow:0 5px 15px rgba(0,0,0,0.2);
    }

    footer{
      text-align:center;
      padding:15px;
      background:#1b5e20;
      color:white;
      margin-top:100px;
    }
  </style>
</head>

<body>

<header>
  <h1>Factory Price Panel</h1>
  <div class="date">
    <?php echo date("l, F j, Y"); ?>
  </div>
</header>

<nav>
  <ul>
    <li><a href="facwel1.php">Home</a></li>
    <li><a href="setprice1.php">Back</a></li>
  </ul>
</nav>

<div class="dashboard">

  <div class="success-box">
      <div class="icon">
        <i class="fas fa-check-circle"></i>
      </div>

      <h2>Price Saved Successfully</h2>
      <p>Product prices have been updated.</p>

      <a href="setprice1.php" class="btn">Back</a>
  </div>

</div>

<footer>
  Sugarcane Factory Management Portal
</footer>

</body>
</html>