<?php
$name=$_POST['name'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$address=$_POST['address'];

$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql="select * from buyer where email='$email'";
$rs=mysql_query($sql);

if(mysql_num_rows($rs)>0)
{
?>
<!DOCTYPE html>
<html>
<head>
    <title>Already Registered</title>
    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:#f6fff8;
        }

        .box{
            width:500px;
            margin:100px auto;
            background:white;
            padding:35px;
            text-align:center;
            border-radius:10px;
            border:1px solid #ddd;
        }

        h2{
            color:#b91c1c;
        }

        a{
            display:inline-block;
            margin-top:20px;
            padding:12px 25px;
            background:#14532d;
            color:white;
            text-decoration:none;
            border-radius:6px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Email Already Registered</h2>
    <p>Please login using your account.</p>
    <a href="publiclogin.php">Go to Login</a>
</div>

</body>
</html>
<?php
exit();
}

$sql2="insert into buyer(name,email,phone,address)
values('$name','$email','$phone','$address')";
mysql_query($sql2);

$bid=mysql_insert_id();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Successful</title>

    <style>
        body{
            margin:0;
            font-family:Segoe UI;
            background:#f6fff8;
        }

        header{
            background:#14532d;
            color:white;
            padding:18px 40px;
            font-size:24px;
            font-weight:bold;
        }

        .box{
            width:520px;
            margin:80px auto;
            background:white;
            padding:35px;
            border-radius:12px;
            border:1px solid #ddd;
            text-align:center;
        }

        h2{
            color:#14532d;
            margin-top:0;
        }

        .detail{
            background:#f4fff7;
            padding:18px;
            border-radius:8px;
            margin-top:20px;
            line-height:2;
            font-size:18px;
        }

        a{
            display:inline-block;
            margin-top:25px;
            background:#14532d;
            color:white;
            text-decoration:none;
            padding:12px 25px;
            border-radius:6px;
        }

        footer{
            position:fixed;
            bottom:0;
            width:100%;
            background:#14532d;
            color:white;
            text-align:center;
            padding:12px;
        }
    </style>
</head>
<body>

<header>Sugar Factory Portal</header>

<div class="box">

    <h2>Registration Successful</h2>

    <p>Your login details:</p>

    <div class="detail">
        <b>Username:</b> <?php echo $email; ?><br>
        <b>Password:</b> <?php echo $bid; ?>
    </div>

    <a href="publiclogin.php">Login Now</a>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>