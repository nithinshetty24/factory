<?php
session_start();
$facid=$_SESSION['facid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql="select * from product_price where Facid='$facid'";
$rs=mysql_query($sql);
$row=mysql_fetch_array($rs);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Set Product Price</title>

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
      transition:.3s;
    }

    nav a:hover{
      color:#c8e6c9;
    }

    .dashboard{
      padding:40px 30px;
      max-width:1200px;
      margin:auto;
    }

    .intro{
      background:white;
      padding:22px;
      border-radius:12px;
      box-shadow:0 4px 20px rgba(0,0,0,0.08);
      color:#1b5e20;
      font-size:22px;
      text-align:center;
      margin-bottom:35px;
      font-weight:bold;
    }

    .price-box{
      width:500px;
      margin:auto;
      background:white;
      padding:35px;
      border-radius:15px;
      box-shadow:0 5px 25px rgba(0,0,0,0.12);
    }

    .price-box h2{
      text-align:center;
      color:#1b5e20;
      margin-bottom:30px;
      font-size:28px;
    }

    .form-group{
      margin-bottom:22px;
    }

    .form-group label{
      display:block;
      margin-bottom:8px;
      color:#333;
      font-weight:600;
      font-size:15px;
    }

    .form-group input{
      width:100%;
      padding:14px;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:15px;
      box-sizing:border-box;
      outline:none;
      transition:.3s;
    }

    .form-group input:focus{
      border-color:#2e7d32;
      box-shadow:0 0 8px rgba(46,125,50,0.2);
    }

    .submit-btn{
      width:100%;
      padding:14px;
      background:linear-gradient(45deg,#2e7d32,#1b5e20);
      color:white;
      border:none;
      border-radius:30px;
      font-size:16px;
      font-weight:bold;
      cursor:pointer;
      transition:.3s;
    }

    .submit-btn:hover{
      transform:translateY(-2px);
      box-shadow:0 5px 15px rgba(0,0,0,0.2);
    }

    footer{
      text-align:center;
      padding:15px;
      background:#1b5e20;
      color:white;
      margin-top:50px;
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
    <li><a href="product_stock.php">Product Stock</a></li>
    <li><a href="setprice1.php">Set Price</a></li>
  </ul>
</nav>

<div class="dashboard">

  <div class="intro">
    Set / Update Product Prices
  </div>

  <div class="price-box">
    <h2>Price Entry</h2>

    <form method="post" action="save_price.php">

      <div class="form-group">
        <label>Factory ID</label>
        <input type="text" name="facid" value="<?php echo $facid; ?>" readonly>
      </div>

      <div class="form-group">
        <label>Sugar Price </label>
        <input type="text" name="sugar_price" value="<?php echo $row['sugar_price']; ?>">
      </div>

      <div class="form-group">
        <label>Jaggery Price </label>
        <input type="text" name="jaggery_price" value="<?php echo $row['jaggery_price']; ?>">
      </div>

      <div class="form-group">
        <label>Molasses Price </label>
        <input type="text" name="molasses_price" value="<?php echo $row['molasses_price']; ?>">
      </div>

      <div class="form-group">
        <label>Bagasse Price </label>
        <input type="text" name="bagasse_price" value="<?php echo $row['bagasse_price']; ?>">
      </div>

      <button type="submit" class="submit-btn">Save Price</button>

    </form>
  </div>

</div>

<footer>
  Sugarcane Factory Management Portal
</footer>

</body>
</html>