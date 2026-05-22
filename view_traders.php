<?php
session_start();

if(!isset($_SESSION['facid']))
{
    header("Location: faclogin.php");
    exit();
}

$facid = $_SESSION['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* Show ALL traders of this factory */
$sql = "SELECT * FROM trader WHERE factory_id='$facid'";
$rs = mysql_query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Traders List</title>

<style>
    body{
        margin:0;
        font-family:Segoe UI;
        background:#f6fff8;
        display:flex;
        flex-direction:column;
        min-height:100vh;
    }

    header{
        background:#14532d;
        color:white;
        padding:18px 40px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    header h2{
        margin:0;
    }

    header a{
        color:white;
        text-decoration:none;
        background:#dc2626;
        padding:8px 15px;
        border-radius:6px;
    }

    .container{
        flex:1;
        width:90%;
        margin:40px auto;
        background:white;
        padding:25px;
        border-radius:12px;
        box-shadow:0 4px 15px rgba(0,0,0,0.12);
    }

    h3{
        text-align:center;
        color:#14532d;
        margin-bottom:25px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    th{
        background:#166534;
        color:white;
        padding:12px;
    }

    td{
        padding:12px;
        text-align:center;
        border-bottom:1px solid #ddd;
    }

    tr:hover{
        background:#f0fdf4;
    }

    .btn{
        background:#16a34a;
        color:white;
        padding:7px 14px;
        border-radius:6px;
        text-decoration:none;
    }

    footer{
        background:#14532d;
        color:white;
        text-align:center;
        padding:12px;
        font-size:14px;
    }
</style>

</head>

<body>

<header>
    <h2>Factory Admin Dashboard</h2>
    <a href="facwel1.php">Back</a>
</header>

<div class="container">

    <h3>All Traders</h3>

    <table>
        <tr>
            <th>Trader ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
        if(mysql_num_rows($rs)>0)
        {
            while($row = mysql_fetch_array($rs))
            {
        ?>
        <tr>
            <td><?php echo $row['trader_id']; ?></td>
            <td><?php echo $row['trader_name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <a class="btn" href="approve_traders.php?tid=<?php echo $row['trader_id']; ?>">
                    Edit
                </a>
            </td>
        </tr>
        <?php
            }
        }
        else
        {
        ?>
        <tr>
            <td colspan="5">No traders found</td>
        </tr>
        <?php
        }
        ?>

    </table>

</div>

<footer>
    © 2026 Factory Management System | All Rights Reserved
</footer>

</body>
</html>