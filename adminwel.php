<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    /* Reset */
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
      background: #13522a;
      padding: 20px;
      text-align: center;
      color: #fff;
      font-size: 26px;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.2);
      position: relative;
    }

    header a {
      position: absolute;
      right: 20px;
      top: 20px;
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
    }

    .dashboard {
      max-width: 1000px;
      margin: 40px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }

    .welcome {
      text-align: center;
      font-size: 22px;
      color: #004d40;
      margin-bottom: 6px;
      font-weight: bold;
    }

    .date {
      text-align: center;
      font-size: 14px;
      color: #777;
      margin-bottom: 25px;
    }

    .stats {
      display: flex;
      justify-content: space-around;
      margin-bottom: 40px;
      padding: 20px;
      background: #e0f2f1;
      border-radius: 10px;
    }

    .stats div {
      text-align: center;
    }

    .stats h2 {
      font-size: 36px;
      color: #00695c;
      margin-bottom: 5px;
    }

    .stats p {
      font-size: 15px;
      font-weight: 600;
      color: #333;
    }

    .price-section {
      text-align: center;
      padding: 30px;
      background: #fafafa;
      border: 1px solid #ddd;
      border-radius: 10px;
    }

    .price-section h3 {
      font-size: 20px;
      color: #004d40;
      margin-bottom: 15px;
    }

    .current-price {
      font-size: 24px;
      font-weight: bold;
      color: #2e7d32;
      margin-bottom: 20px;
    }

    .modify-btn {
      padding: 12px 20px;
      background: #004d40;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 15px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .modify-btn:hover {
      background: #00695c;
    }

    .hidden-form {
      display: none;
      margin-top: 20px;
    }

    .hidden-form input {
      padding: 10px;
      width: 200px;
      border: 1px solid #ccc;
      border-radius: 6px;
      margin-right: 10px;
    }

    .hidden-form button {
      padding: 10px 16px;
      background: #2e7d32;
      color: #fff;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }

    footer {
      background: #074e2a;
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
  <a href="neww.html">Logout</a>
</header>

<div class="dashboard">
  <div class="welcome">Welcome, Admin!</div>
  <div class="date">Date: <?php echo date("d-m-Y"); ?></div>

  <?php
  $con = mysqli_connect("localhost","root","","fac");
  if (!$con) { die("Connection failed: " . mysqli_connect_error()); }

  $sql1="SELECT COUNT(*) FROM facreg WHERE status='accept'";
  $rss=mysqli_query($con,$sql1);
  $r=mysqli_fetch_array($rss);

  $sql2="SELECT * FROM costs";
  $rss2=mysqli_query($con,$sql2);
  $cost=mysqli_fetch_array($rss2);
  ?>
  
  <div class="stats">
    <div><a href="factory.php">
      <h2><?php echo $r[0];?></h2>
      <p>Factories Registered</p></a> 
    </div>
  </div>

  <div class="price-section">
    <h3>Current Sugarcane Price</h3>
    <div class="current-price">₹ <?php echo $cost[1]; ?> per quintal</div>
    <button class="modify-btn" onclick="document.getElementById('modifyForm').style.display='block'">Modify Price</button>

    <form method="post" action="set_price.php" class="hidden-form" id="modifyForm">
      <input type="number" name="price" required placeholder="Enter new price">
      <button type="submit">Save</button>
    </form>
  </div>
</div>

<footer>
  <span>Sugarcane Factory Management Portal</span>
</footer>

</body>
</html>
