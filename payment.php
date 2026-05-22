<html>
<head>
<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f6fff8;
    color:#14532d;
    padding-bottom:80px;
}

/* HEADER */
header{
    background:#14532d;
    color:white;
    padding:18px 35px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 3px 12px rgba(0,0,0,0.18);
}

header h1{
    font-size:24px;
}

.date{
    font-size:14px;
    opacity:0.95;
}

/* NAV */
nav{
    background:white;
    padding:13px 35px;
    box-shadow:0 3px 12px rgba(0,0,0,0.07);
}

nav ul{
    list-style:none;
    display:flex;
    gap:18px;
}

nav a{
    text-decoration:none;
    color:#14532d;
    font-weight:700;
    padding:8px 18px;
    border-radius:25px;
    transition:0.3s;
}

nav a:hover{
    background:#dcfce7;
}


.page-box{
    width:92%;
    max-width:1150px;
    margin:35px auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.page-title{
    text-align:center;
    color:#14532d;
    margin-bottom:25px;
    font-size:28px;
}


.table-wrap{
    overflow-x:auto;
    border-radius:14px;
    border:1px solid #bbf7d0;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#14532d;
    color:white;
    padding:14px;
    font-size:14px;
    text-align:center;
}

td{
    padding:13px;
    border-bottom:1px solid #e5e7eb;
    color:#333;
    text-align:center;
    font-size:14px;
}

tr:nth-child(even){
    background:#f0fdf4;
}

tr:hover{
    background:#dcfce7;
}


td a{
    background:#16a34a;
    color:white;
    padding:7px 18px;
    border-radius:20px;
    text-decoration:none;
    font-weight:bold;
    font-size:13px;
}

td a:hover{
    background:#14532d;
}


footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    text-align:center;
    padding:15px;
    background:#14532d;
    color:white;
    font-weight:bold;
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
        <li><a href="paymenthist.php">Payment History</a></li>
        
    </ul>
</nav>

<?php
session_start();

$rf=$_SESSION['facid'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql1 = "SELECT farid, facid, farname, 
               SUM(totalprice) AS total, 
               SUM(paid) AS paid 
        FROM payment 
        WHERE facid=$rf 
        GROUP BY farid, facid, farname";

$res = mysql_query($sql1);
?>

<div class="page-box">

    <h2 class="page-title">Farmer Payment Details</h2>

    <div class="table-wrap">
        <table>
            <tr>
                <th>Farmer ID</th>
                <th>Factory ID</th>
                <th>Name</th>
                <th>Total Amount</th>
                <th>Paid</th>
                <th>Balance</th>
                <th>Action</th>
            </tr>

            <?php
            while($row=mysql_fetch_array($res))
            {
                $balance = $row['total'] - $row['paid'];
            ?>
            <tr>
                <td><?php echo $row['farid']; ?></td>
                <td><?php echo $row['facid'];?></td>
                <td><?php echo $row['farname']; ?></td>
                <td><?php echo $row['total']; ?></td>
                <td><?php echo $row['paid']; ?></td>
                <td><?php echo $balance; ?></td>
                <td>
                    <a href="pay_now.php?id=<?php echo $row['farid']; ?>">Pay</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

<footer>
    Sugarcane Factory Management Portal
</footer>

</body>
</html>