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

$tid = $_GET['tid'];

$sql = "SELECT * FROM trader WHERE trader_id='$tid' AND factory_id='$facid'";
$rs = mysql_query($sql);
$row = mysql_fetch_array($rs);

if(isset($_POST['approve']))
{
    $trader_name = $_POST['trader_name'];
    $phone = $_POST['phone'];

    mysql_query("UPDATE trader 
                 SET trader_name='$trader_name',
                     phone='$phone',
                     status='Approved'
                 WHERE trader_id='$tid' AND factory_id='$facid'");

    header("Location: view_traders.php");
    exit();
}

if(isset($_POST['reject']))
{
    $trader_name = $_POST['trader_name'];
    $phone = $_POST['phone'];

    mysql_query("UPDATE trader 
                 SET trader_name='$trader_name',
                     phone='$phone',
                     status='Rejected'
                 WHERE trader_id='$tid' AND factory_id='$facid'");

    header("Location: view_traders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Approve Trader</title>

<style>
    body{
        margin:0;
        font-family:Segoe UI;
        background:#f6fff8;
        min-height:100vh;
        display:flex;
        flex-direction:column;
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

    .main{
        flex:1;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .box{
        width:430px;
        background:white;
        padding:30px;
        border-radius:14px;
        box-shadow:0 4px 15px rgba(0,0,0,0.15);
    }

    h3{
        text-align:center;
        color:#14532d;
        margin-bottom:25px;
    }

    label{
        font-weight:bold;
        color:#333;
        display:block;
        margin-top:15px;
    }

    input{
        width:100%;
        padding:10px;
        margin-top:6px;
        border:1px solid #ccc;
        border-radius:6px;
        font-size:15px;
        box-sizing:border-box;
    }

    input[readonly]{
        background:#f1f5f9;
        color:#555;
    }

    .status{
        padding:10px;
        background:#fef9c3;
        color:#854d0e;
        border-radius:6px;
        margin-top:6px;
        font-weight:bold;
    }

    .buttons{
        display:flex;
        gap:12px;
        margin-top:25px;
    }

    .approve{
        flex:1;
        background:#16a34a;
        color:white;
        border:none;
        padding:11px;
        border-radius:6px;
        cursor:pointer;
        font-size:15px;
    }

    .reject{
        flex:1;
        background:#dc2626;
        color:white;
        border:none;
        padding:11px;
        border-radius:6px;
        cursor:pointer;
        font-size:15px;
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
    <h2>Trader Approval</h2>
    <a href="view_traders.php">Back</a>
</header>

<div class="main">
    <div class="box">
        <h3>Approve / Reject Trader</h3>

        <form method="post">
            <label>Trader ID</label>
            <input type="text" value="<?php echo $row['trader_id']; ?>" readonly>

            <label>Trader Name</label>
            <input type="text" name="trader_name" value="<?php echo $row['trader_name']; ?>" required>

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>

            <label>Status</label>
            <div class="status"><?php echo $row['status']; ?></div>

            <div class="buttons">
                <button type="submit" name="approve" class="approve">Approve</button>
                <button type="submit" name="reject" class="reject">Reject</button>
            </div>
        </form>
    </div>
</div>

<footer>
    © 2026 Factory Management System | All Rights Reserved
</footer>

</body>
</html>