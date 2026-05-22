<html>
<head>
  <title>Farmer Payment History</title>
  <meta charset="UTF-8">

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    
      font-family: "Nudi", "Tunga", "Kedage", sans-serif;


      background: linear-gradient(135deg, #e8f5e9, #f1f8f4);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: #1b5e20;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    header h1 {
      margin: 0;
      font-size: 22px;
    }

    .date {
      font-size: 14px;
      opacity: 0.9;
    }

    nav {
      background: #2e7d32;
      padding: 12px 20px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 25px;
      margin: 0;
      padding: 0;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav a:hover {
      color: #c8e6c9;
    }

    .container {
      flex: 1;
      padding: 40px 20px;
    }

    .payment-box {
      width: 500px;
      margin: auto;
      background: white;
      padding: 35px;
      border-radius: 15px;
      box-shadow: 0 6px 25px rgba(0,0,0,0.12);
      transition: 0.3s;
    }

    .payment-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.18);
    }

    .payment-title {
      text-align: center;
      color: #1b5e20;
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 25px;
      border-bottom: 3px solid #c8e6c9;
      padding-bottom: 12px;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      padding: 15px 0;
      border-bottom: 1px solid #eee;
      font-size: 18px;
    }

    .info-row:last-child {
      border-bottom: none;
    }

    .label {
      font-weight: 600;
      color: #555;
    }

    .value {
      font-weight: bold;
      color: #1b5e20;
    }

    .total {
      color: #1565c0;
    }

    .paid {
      color: #2e7d32;
    }

    .balance {
      color: #d32f2f;
    }

    footer {
      text-align: center;
      padding: 15px;
      background: #1b5e20;
      color: white;
      margin-top: auto;
    }
  </style>
</head>

<body>

<header>
  <h1>💰 ರೈತ ಪಾವತಿ ಇತಿಹಾಸ</h1>
  
</header>

<nav>
  <ul>
    <li><a href="farmerwel.php">Home</a></li>
    <li><a href="payhistfar.php">Payment History</a></li>
  </ul>
</nav>

<?php
$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

session_start();
$rf = $_SESSION['farmid'];

$res = mysql_query("SELECT * FROM payment WHERE farid='$rf'");
$row = mysql_fetch_array($res);

$total = (int)$row['totalprice'];
$paid = (int)$row['paid'];
$balance = (int)$row['balance'];
?>

<div class="container">
  <div class="payment-box">
    <div class="payment-title">Farmer Payment History</div>

    <div class="info-row">
      <span class="label">Farmer ID</span>
      <span class="value"><?php echo $row['farid']; ?></span>
    </div>

    <div class="info-row">
      <span class="label">Factory ID</span>
      <span class="value"><?php echo $row['facid']; ?></span>
    </div>

    <div class="info-row">
      <span class="label">Farmer Name</span>
      <span class="value"><?php echo $row['farname']; ?></span>
    </div>

    <div class="info-row">
      <span class="label">Total Amount</span>
      <span class="value total">  <?php echo $total; ?></span>
    </div>

    <div class="info-row">
      <span class="label">Factory Paid Amount</span>
      <span class="value paid"><?php echo $paid; ?></span>
    </div>

    <div class="info-row">
      <span class="label">Balance Amount</span>
      <span class="value balance"><?php echo $balance; ?></span>
    </div>
  </div>
</div>

<footer>
  Sugarcane Factory Management Portal
</footer>


</body>
</html>