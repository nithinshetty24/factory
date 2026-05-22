<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>New Cane Supply</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: #f9fafb;
      color: #333;
    }

    /* Topbar header */
    .topbar {
      background: #4CAF50;
      color: white;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .topbar h1 {
      margin: 0;
      font-size: 22px;
      font-weight: bold;
    }
    .topbar .actions {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .topbar .actions img {
      width: 35px;
      height: 35px;
      border-radius: 50%;
    }
    .topbar .actions a {
      color: white;
      text-decoration: none;
      font-weight: bold;
    }

    /* Hero section */
    .hero {
      text-align: center;
      padding: 40px 20px;
      background: linear-gradient(135deg, #e8f5e9, #ffffff);
      margin-bottom: 30px;
    }
    .hero h2 {
      font-size: 26px;
      color: #2e8b57;
      margin-bottom: 10px;
    }
    .hero p {
      font-size: 15px;
      color: #555;
    }

    /* Form container styled like cards */
    .form-card {
      max-width: 800px;
      margin: 0 auto 40px;
      background: white;
      border-radius: 14px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      padding: 30px;
    }
    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
    }
    label {
      font-weight: bold;
      color: #333;
      margin-bottom: 6px;
      display: block;
    }
    input, select {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    .full-width {
      grid-column: span 2;
    }
    .button {
      text-align: center;
      margin-top: 20px;
      grid-column: span 2;
    }
    .button button {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      background: #4CAF50;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }
    .button button:hover {
      background: #388e3c;
      transform: translateY(-2px);
    }
  </style>
</head>
<body>
  <!-- Header -->
  <div class="topbar">
    <h1>Farmer Dashboard</h1>
    <div class="actions">
      <img src="farm.jpg" alt="Farmer Profile">
      <a href="neww.html">Logout</a>
    </div>
  </div>

  <!-- Hero -->
  <div class="hero">
    <h2>New Cane Supply</h2>
    <p>Register your latest sugarcane supply to the factory.</p>
  </div>
<?php
session_start();
$idd=$_SESSION['farmid'];


$fid=$_POST['facid'];
$facname=$_POST['facname'];
$date=$_POST['date'];
$q=$_POST['quantity'];
$v=$_POST['variety'];
$oid=$_GET['oid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from costs";
$rs=mysql_query($sql1);


$rr=mysql_fetch_array($rs);
$pri=$q*$rr[1];
$f=$idd;
$sql2="insert into ohist values('$oid','$idd','$fid','$facname','$date','$q','$v','$pri');";
mysql_query($sql2);
$check = mysql_query("SELECT * FROM payment WHERE farid='$idd'");
$check1=mysql_query("SELECT * FROM quantity1 where facid='$fid'");

if(mysql_num_rows($check) > 0)
{
 
  mysql_query("UPDATE payment SET totalprice = totalprice + '$pri', balance = balance + '$pri' 
  WHERE farid='$idd'");
}
else
{
  
  mysql_query("INSERT INTO payment 
  (farid, facid, farname, totalprice, paid, balance)
  VALUES ('$idd','$fid','$facname','$pri','0','$pri')");
}
if(mysql_num_rows($check1) > 0)
{
 
  mysql_query("UPDATE quantity1 SET quan = quan + '$q'
  WHERE facid='$fid'");
}
else
{
  
  mysql_query("INSERT INTO quantity1
  (facid,quan)
  VALUES ('$fid','$q')");
}




?>


  <!-- Form -->
  <div class="form-card">
    <form method="post" action="farmerwel.php">
      <div>
        <label>Order ID</label>
       <label><?php echo"$oid";?></label>
      </div>
      <div>
        <label for="fid">Farmer ID</label>
       <label><?php echo"$idd";?></label>
      </div>
      <div>
        <label for="fid">Factory ID</label>
      <label><?php echo"$fid";?></label>
      </div>
      <div>
        <label for="fid">Farmer Name</label>
       <label><?php echo"$facname";?></label>
      </div>
      <div>
        <label for="date">Supply Date</label>
       <label><?php echo"$date";?></label>
      </div>
      <div>
        <label for="quantity">Market Price Per Quintal</label>
        <label><?php echo"$rr[1]";?></label>
      </div>
      <div>
        <label for="quantity">Quantity (in quintal)</label>
        <label><?php echo"$q";?></label>
      </div>
      <div>
        <label for="variety">Cane Variety</label>
       <label><?php echo"$v";?></label>
      </div>
      <div>
        <label for="variety">Total Price</label>
       <label><?php echo"$pri";?></label>
      </div>
      <div class="button">
      <a href=facwel1.php>BACK</a>
      </div>
    </form>
  </div>
</body>
</html>
