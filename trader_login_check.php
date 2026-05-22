<?php
session_start();

$phone = $_POST['phone'];
$password = $_POST['password'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* correct password = first 6 digits of phone */
$correct_password = substr($phone,0,6);

if($password != $correct_password)
{
    $msg = "Invalid Phone Number or Password";
}
else
{
    /* check approved trader account */
    $sql = "select * from trader
            where phone='$phone'
            and status='Approved'
            order by trader_id asc
            limit 1";

    $rs = mysql_query($sql);

    if(mysql_num_rows($rs) > 0)
    {
        $row = mysql_fetch_array($rs);

        $_SESSION['trader_id'] = $row['trader_id'];
        $_SESSION['trader_name'] = $row['trader_name'];
        $_SESSION['phone'] = $row['phone'];
        $_SESSION['factory_id'] = $row['factory_id'];

        header("location:traderwel.php");
        exit();
    }
    else
    {
        /* trader registered but not approved */
        $sql2 = "select * from trader where phone='$phone'";
        $rs2 = mysql_query($sql2);

        if(mysql_num_rows($rs2) > 0)
        {
            $msg = "Your account is waiting for Admin Approval";
        }
        else
        {
            $msg = "Invalid Phone Number or Password";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trader Login Status</title>

    <style>

        body{
            margin:0;
            font-family:Segoe UI, Arial, sans-serif;
            background:#f6fff8;
            min-height:100vh;
            display:flex;
            flex-direction:column;
        }

        header{
            background:#14532d;
            color:white;
            padding:18px 40px;
            font-size:24px;
            font-weight:bold;
        }

        .main{
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .box{
            width:500px;
            background:white;
            padding:35px;
            border-radius:12px;
            border:1px solid #dcdcdc;
            box-shadow:0 5px 20px rgba(0,0,0,0.08);
            text-align:center;
        }

        h2{
            margin-top:0;
            color:#b91c1c;
        }

        p{
            font-size:17px;
            color:#444;
            line-height:1.7;
        }

        .btn{
            display:inline-block;
            margin-top:20px;
            background:#14532d;
            color:white;
            text-decoration:none;
            padding:12px 25px;
            border-radius:6px;
            font-weight:bold;
        }

        .btn:hover{
            background:#166534;
        }

        footer{
            background:#14532d;
            color:white;
            text-align:center;
            padding:12px;
        }

    </style>
</head>

<body>

<header>
    Sugar Factory Portal
</header>

<div class="main">

    <div class="box">

        <h2>Trader Login</h2>

        <p><?php echo $msg; ?></p>

        <a href="trader_login.php" class="btn">Back to Login</a>

    </div>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>