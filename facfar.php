<html>
<head>
<style>

/* ===== LAYOUT ===== */
html, body {
  height: 100%;
  margin: 0;
  display: flex;
  flex-direction: column;
  font-family: 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #e8f5e9, #f1f8f4);
}

main {
  flex: 1;
}

/* ===== HEADER ===== */
header {
  background: #1b5e20;
  color: white;
  padding: 15px 30px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

header h1 {
  margin: 0;
  font-size: 22px;
}

.date {
  font-size: 14px;
}

/* ===== NAV ===== */
nav {
  background: #2e7d32;
  padding: 10px 20px;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 20px;
  margin: 0;
  padding: 0;
}

nav a {
  color: white;
  text-decoration: none;
  font-weight: 500;
}

/* ===== BOX ===== */
.box {
  margin: 30px auto;
  padding: 25px;
  width: 95%;
  max-width: 1200px;
  background: #ffffff;
  border-radius: 10px;
  box-shadow: 0 4px 25px rgba(0,0,0,0.1);
}

/* ===== TABLE ===== */
.col_table {
  width: 100%;
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
}

/* HEADER */
.col_table thead {
  background: #2e7d32;
}

.col_table th {
  color: white;
  padding: 14px;
  font-size: 13px;
  text-transform: uppercase;
  text-align: left;
}

/* BODY */
.col_table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
  font-size: 14px;
}

/* STRIPED */
.col_table tbody tr:nth-child(even) {
  background: #f9fbf9;
}

/* HOVER */
.col_table tbody tr:hover {
  background: #e8f5e9;
}

/* ACTION BUTTONS */
.action-btn {
  text-decoration: none;
  padding: 6px 10px;
  border-radius: 5px;
  font-size: 13px;
  color: white;
  margin-right: 5px;
}

.edit {
  background: #0288d1;
}

.delete {
  background: #d32f2f;
}

/* ===== FOOTER ===== */
footer {
  background: #1b5e20;
  color: white;
  text-align: center;
  padding: 12px;
}

</style>
</head>

<body>

<header>
  <h1>Factory Admin Panel</h1>
  <div class="date">
    <?php echo date("l, d M Y"); ?>
  </div>
</header>

<nav>
  <ul>
    <li><a href="neww.html">Home</a></li>
    <li><a href="farmerreg.php">Add Farmer</a></li>
    <li><a href="facfar.php">View Farmer</a></li>
  </ul>
</nav>

<main>

<?php
session_start();
$facid = $_SESSION['facid'];

echo "
<div class='box'>
<h2>Farmer Details</h2>

<table class='col_table'>
<thead>
<tr>
<th>Farmer ID</th>
<th>Name</th>
<th>Address</th>
<th>Contact</th>
<th>Pincode</th>
<th>Acres</th>
<th>Account No</th>
<th>Bank</th>
<th>Status</th>
<th>Factory ID</th>
<th>Action</th>
</tr>
</thead>
<tbody>
";

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql1 = "select * from fareg where facid='$facid'";
$rss = mysql_query($sql1);

while($r = mysql_fetch_array($rss))
{
  echo "
  <tr>
  <td>$r[7]</td>
  <td>$r[0]</td>
  <td>$r[1]</td>
  <td>$r[2]</td>
  <td>$r[3]</td>
  <td>$r[4]</td>
  <td>$r[5]</td>
  <td>$r[6]</td>
  <td>$r[9]</td>
  <td>$r[10]</td>

  <td>
    <a class='action-btn edit' href='upfarmer2.php?fid=$r[7]'>Edit</a>
    <a class='action-btn delete' href='dfar2.php?fid=$r[7]'>Delete</a>
  </td>
  </tr>
  ";
}

echo "</tbody></table></div>";
?>

</main>

<footer>
  Sugarcane Factory Management Portal
</footer>

</body>
</html>