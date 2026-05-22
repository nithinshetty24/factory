<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Price Update</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Segoe UI', Tahoma, sans-serif;
      background: #f4f6f9;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    header {
      background: #004d40;
      padding: 20px;
      text-align: center;
      color: #fff;
      font-size: 26px;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }

    .dashboard {
      max-width: 700px;
      margin: 60px auto;
      padding: 40px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      text-align: center;
    }

    .success-message {
      font-size: 22px;
      font-weight: bold;
      color: #2e7d32;
      margin-bottom: 20px;
    }

    .current-price {
      font-size: 20px;
      color: #004d40;
      margin-bottom: 30px;
    }

    .back-btn {
      padding: 12px 24px;
      background: #004d40;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
      transition: background 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .back-btn:hover {
      background: #00695c;
    }

    footer {
      background: #004d40;
      color: #eee;
      text-align: center;
      padding: 12px;
      font-size: 13px;
      margin-top: auto;
    }
  </style>
</head>
<body>

<header>
  E-Factory SugarCane Management System - Admin
</header>

<?php
$pri = $_POST['price'];
$con = mysqli_connect("localhost","root","","fac");
if (!$con) { die("Connection failed: " . mysqli_connect_error()); }
$sql1 = "UPDATE costs SET price='$pri'";
mysqli_query($con,$sql1);
?>

<div class="dashboard">
  <div class="success-message">Price Updated Successfully!</div>
  <div class="current-price">New Sugarcane Price: <?php echo $pri; ?> per quintal</div>
  <a href="adminwel.php" class="back-btn">Back to Dashboard</a>
</div>

<footer>
  <span>Sugarcane Factory Management Portal</span>
</footer>

</body>
</html>
