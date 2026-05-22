<!DOCTYPE html>
<html>
<head>
  <title>Product Stock Details</title>

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    html, body{
      height:100%;
      margin:0;
      font-family:'Segoe UI',sans-serif;
      background:linear-gradient(135deg,#e8f5e9,#f1f8f4);
    }

    body{
      display:flex;
      flex-direction:column;
    }

    .main-content{
      flex:1;
    }

    header{
      background:#1b5e20;
      color:white;
      padding:15px 30px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow:0 2px 10px rgba(0,0,0,.2);
    }

    header h1{
      margin:0;
      font-size:22px;
    }

    .date{
      font-size:14px;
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

    .container{
      width:85%;
      margin:40px auto;
    }

    .title{
      text-align:center;
      color:#1b5e20;
      font-size:30px;
      font-weight:bold;
      margin-bottom:25px;
    }

    table{
      width:100%;
      border-collapse:collapse;
      background:white;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 5px 20px rgba(0,0,0,.1);
    }

    th{
      background:#2e7d32;
      color:white;
      padding:18px;
      font-size:16px;
      text-align:center;
    }

    td{
      padding:18px;
      text-align:center;
      border-bottom:1px solid #ddd;
      font-size:16px;
    }

    tr:hover{
      background:#f1f8f4;
    }

    .stock{
      font-weight:bold;
      color:#1b5e20;
      font-size:18px;
    }

    footer{
      text-align:center;
      padding:15px;
      background:#1b5e20;
      color:white;
      margin-top:auto;
    }
  </style>
</head>

<body>

<header>
  <h1>Factory Product Stock</h1>
  <div class="date">
    <?php echo date("l, F j, Y"); ?>
  </div>
</header>

<div class="main-content">

<?php
session_start();
$facid=$_SESSION['facid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$q=mysql_query("select * from product_stock where facid=$facid");
$r=mysql_fetch_array($q);
?>

<nav>
  <ul>
    <li><a href="facwel1.php">Home</a></li>
    <li><a href="production1.php">Production</a></li>
    <li><a href="product_stock.php">Product Stock</a></li>
  </ul>
</nav>

<div class="container">

  <div class="title">
    Product Stock Details
  </div>

  <table>
    <tr>
      <th>Factory ID</th>
      <th>Sugar</th>
      <th>Jaggery</th>
      <th>Molasses</th>
      <th>Bagasse</th>
      <th>Total Products</th>
    </tr>

    <tr>
      <td><?php echo $facid; ?></td>

      <td class="stock">
        <?php echo $r['sugar_qty']; ?> Quintal
      </td>

      <td class="stock">
        <?php echo $r['jaggery_qty']; ?> Quintal
      </td>

      <td class="stock">
        <?php echo $r['molasses_qty']; ?> Quintal
      </td>

      <td class="stock">
        <?php echo $r['bagasse_qty']; ?> Quintal
      </td>

      <td class="stock">
        <?php
        echo $r['sugar_qty'] +
             $r['jaggery_qty'] +
             $r['molasses_qty'] +
             $r['bagasse_qty'];
        ?> Quintal
      </td>
    </tr>

  </table>

</div>

</div>

<footer>
  Sugarcane Factory Management Portal
</footer>

</body>
</html>