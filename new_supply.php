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
}

/* Header */
.topbar {
  background: #4CAF50;
  color: white;
  padding: 15px 25px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.topbar h1 {
  margin: 0;
  font-size: 22px;
}

/* Right side buttons */
.actions {
  display: flex;
  align-items: center;
  gap: 12px;
}

.actions a {
  text-decoration: none;
  padding: 8px 14px;
  border-radius: 6px;
  font-size: 14px;
  font-weight: bold;
  color: white;
}

/* Buttons */
.view-btn { background: #2563eb; }
.back-btn { background: #dc2626; }
.logout-btn { background: #000; }

.actions a:hover {
  opacity: 0.8;
}

/* Hero */
.hero {
  text-align: center;
  padding: 40px 20px;
  background: linear-gradient(135deg, #e8f5e9, #ffffff);
}

/* Form */
.form-card {
  max-width: 600px;
  margin: 30px auto;
  background: white;
  padding: 30px;
  border-radius: 14px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

label {
  font-weight: bold;
}

select {
  width: 100%;
  padding: 10px;
  margin-top: 10px;
  border-radius: 8px;
}

.button {
  text-align: center;
  margin-top: 20px;
}

button {
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  background: #4CAF50;
  color: white;
  font-weight: bold;
  cursor: pointer;
}
</style>
</head>

<body>

<?php
session_start();
$idd = $_SESSION['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$res = mysql_query("select * from fareg where facid=$idd and status='accept'");
?>

<!-- Header -->
<div class="topbar">
  <h1>Factory Dashboard</h1>

  <div class="actions">
    <a href="fac_supply.php" class="view-btn">View Supply</a>
    <a href="facwel1.php" class="back-btn">Back</a>
    <a href="neww.html" class="logout-btn">Logout</a>
  </div>
</div>

<!-- Hero -->
<div class="hero">
  <h2>New Cane Supply</h2>
  <p>Register your latest sugarcane supply to the factory.</p>
</div>

<!-- Form -->
<div class="form-card">

<form method="post" action="newsupply1.php">

<label>Select Farmer ID</label>
<select name="farm" required>
  <option value="">SELECT FARMER ID</option>

  <?php
  while ($r = mysql_fetch_array($res))
  {
  ?>
    <option><?php echo $r[7]; ?></option>
  <?php
  }
  ?>

</select>

<div class="button">
  <button type="submit">Submit Supply</button>
  <button type="reset">Clear</button>
</div>

</form>

</div>

</body>
</html>