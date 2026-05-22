<?php
session_start();


$trader_id = $_SESSION['trader_id'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

/* get logged trader phone */
$sql = "select * from trader where trader_id='$trader_id'";
$rs = mysql_query($sql);
$t = mysql_fetch_array($rs);

$phone = $t['phone'];


$sqlf = "select * from trader where phone='$phone' and status='Approved'";

$rsf = mysql_query($sqlf);
?>

<!DOCTYPE html>
<html>
<head>
<title>Select Factory</title>
<style>
body{margin:0;font-family:Segoe UI;background:#f6fff8;}
header{background:#14532d;color:white;padding:18px 40px;text-align:center;}
.box{width:500px;margin:80px auto;background:white;padding:30px;border-radius:12px;border:1px solid #ddd;text-align:center;}
h2{color:#14532d;}
select{width:100%;padding:12px;margin-top:20px;border:1px solid #ccc;border-radius:6px;}
button{margin-top:20px;background:#14532d;color:white;border:0;padding:11px 25px;border-radius:6px;cursor:pointer;}
a{display:inline-block;margin-top:20px;color:#14532d;text-decoration:none;}
</style>
</head>

<body>

<header>
    <h1>Select Factory</h1>
</header>

<div class="box">
    <h2>Choose Approved Factory</h2>

    <form method="post" action="traderprice_view.php">
        <select name="facid" required>
            <option value="">-- Select Factory --</option>

            <?php
            while($f=mysql_fetch_array($rsf))
            {
            ?>
                <option value="<?php echo $f['factory_id']; ?>">
    <?php echo $f['factory_id']; ?>
</option>
                </option>
            <?php
            }
            ?>
        </select>

        <button type="submit">Check Price</button>
    </form>

    <a href="traderwel.php">Back</a>
</div>

</body>
</html>