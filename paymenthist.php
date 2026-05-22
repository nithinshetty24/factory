<html>
<head>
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
    box-shadow:0 2px 10px rgba(0,0,0,.2);
}

header h1{
    margin:0;
    font-size:22px;
}

.date{
    font-size:14px;
    opacity:.9;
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

/* SEARCH BAR DESIGN */
.search-area{
    width:90%;
    margin:25px auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 18px rgba(0,0,0,.1);
    display:flex;
    justify-content:center;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
}

.search-area label{
    font-weight:600;
    color:#1b5e20;
}

.search-area select,
.search-area input{
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    outline:none;
    min-width:180px;
    font-size:14px;
}

.search-area button{
    background:#2e7d32;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:8px;
    cursor:pointer;
    font-weight:600;
}

.search-area button:hover{
    background:#1b5e20;
}

/* Table */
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

footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    text-align:center;
    padding:15px;
    background:#1b5e20;
    color:white;
}
</style>
</head>

<body>

<header>
    <h1>Factory Admin Panel</h1>
    <div class="date"><?php echo date("l, F j, Y"); ?></div>
</header>

<nav>
<ul>
    <li><a href="facwel1.php">Home</a></li>
    
</ul>
</nav>

<div class="search-area">

<form method="post" action="payment1.php">
<label>Select Farmer ID</label>
<select name="farm">
<option>SELECT FARMER ID</option>

<?php
session_start();
$rf=$_SESSION['facid'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$re=mysql_query("select * from fareg where facid=$rf and status='accept'");
while($rr=mysql_fetch_array($re)){
?>
<option><?php echo $rr[7]; ?></option>
<?php } ?>

</select>
<button type="submit">Search</button>
</form>

<form method="post" action="payment2.php">
<label>Select Date</label>
<input type="date" name="date">
<button type="submit">Search</button>
</form>

</div>

<?php
$sql="SELECT * FROM paymenthist where facid=$rf";
$res=mysql_query($sql);
?>

<center><h2>Payment History</h2></center>

<table border="1">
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

<?php while($row=mysql_fetch_array($res)){ ?>
<tr>
    <td><?php echo $row[0]; ?></td>
    <td><?php echo $row[1]; ?></td>
    <td><?php echo $row[2]; ?></td>
    <td><?php echo $row[7]; ?> </td>
    <td><?php echo $row[3]; ?></td>
    <td><?php echo $row[4]; ?></td>
    <td><?php echo $row[5]; ?></td>
    <td><?php echo $row[6]; ?></td>
</tr>
<?php } ?>
</table>

<br><br><br><br>

<footer>
    Sugarcane Factory Management Portal
</footer>

</body>
</html>