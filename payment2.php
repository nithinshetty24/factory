<html>
  <head>
    <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #e8f5e9, #f1f8f4);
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
      transition: 0.3s;
    }

    nav a:hover {
      color: #c8e6c9;
    }

    .dashboard {
      padding: 30px;
      max-width: 1200px;
      margin: auto;
    }

    .welcome {
      font-size: 24px;
      color: #2e7d32;
      margin-bottom: 10px;
    }

    .intro {
      color: #555;
      margin-bottom: 30px;
    }

    .stats {
      display: flex;
      gap: 20px;
      margin-bottom: 40px;
    }

    .stat {
      flex: 1;
      background: white;
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 25px rgba(0,0,0,0.2);
    }

    .stat i {
      font-size: 30px;
      color: #2e7d32;
      margin-bottom: 10px;
    }

    .stat h2 {
      margin: 10px 0;
      font-size: 36px;
      color: #1b5e20;
    }

    .actions {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .action-card {
      background: white;
      padding: 25px;
      border-radius: 12px;
      text-align: center;
      box-shadow: 0 3px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .action-card:hover {
      transform: scale(1.05);
      background: #e8f5e9;
    }

    .action-card i {
      font-size: 35px;
      color: #2e7d32;
      margin-bottom: 15px;
    }

    .action-card h4 {
      margin-bottom: 10px;
      color: #1b5e20;
    }

    .action-card p {
      font-size: 14px;
      color: #555;
      margin-bottom: 15px;
    }

    .action-card a {
      text-decoration: none;
      background: #2e7d32;
      color: white;
      padding: 10px 20px;
      border-radius: 25px;
      display: inline-block;
      transition: 0.3s;
    }

    .action-card a:hover {
      background: #1b5e20;
    }

    footer {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  text-align: center;
  padding: 15px;
  background: #1b5e20;
  color: white;
}
table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
    background:white;
    box-shadow:0 4px 15px rgba(0,0,0,.1);
}

th{
    background:#2e7d32;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:nth-child(even){
    background:#f9f9f9;
}

tr:hover{
    background:#e8f5e9;
}

.dashboard, table {
  flex: 1; /* pushes footer down */
}
  </style>
  </head>
  <body>
    <header>
    <h1>Factory Admin Panel</h1>
    <div class="date">
      <?php echo date("l, F j, Y");?>
    </div>
  </header>
  <nav>
  <ul>
    <li><a href="facwel1.php">Home</a></li>
   
    <li><a href="paymenthist.php">Back</a></li>
  </ul>
</nav>

       
          
        

<?php
session_start();
$rf=$_SESSION['facid'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$id=$_POST['date'];
$dat=date("d-m-Y",strtotime($id));


$sql = "SELECT * FROM paymenthist where date='$dat' and facid=$rf";

$res = mysql_query($sql);
?>
<?php include "table.php"?>
<center><h2>Payment History</h2></center>
<table border="1" align="center">
  <?php echo"</br>";?>

<tr>
  <th>Farmer ID</th>
  <th>Factory ID</th>
  <th>Name</th>
  <th>Total Price</th>
  <th>Paid</th>
  <th>Balance</th>
  <th>Date</th>
  <th>Time</th>
</tr>

<?php
while($row=mysql_fetch_array($res))
{
?>
<tr>
  <td><?php echo $row[0]; ?></td>
  <td><?php echo $row[1];?></td>
  <td><?php echo $row[2]; ?></td>
  <td><?php echo $row[7]; ?> </td>
  <td><?php echo $row[3]; ?></td>
  <td><?php echo $row[4]; ?></td>
  <td><?php echo $row[5]?></td>
  <td><?php echo $row[6]?></td>
  
</tr>
<?php } ?>

</table>
</br></br></br></br>
<footer>
  Sugarcane Factory Management Portal
</footer>


</body>

</html>