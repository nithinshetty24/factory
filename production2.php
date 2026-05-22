<?php
session_start();
$facid = $_SESSION['facid'];

$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$type = $_POST['type'];
$qty  = $_POST['qu'];
$date = date("Y-m-d");

if($type=="jaggery")
{
    $produced = ($qty * 10) / 100;
}
elseif($type=="sugar")
{
    $produced = ($qty * 8) / 100;
}
elseif($type=="molasses")
{
    $produced = ($qty * 5) / 100;
}
elseif($type=="bagasse")
{
    $produced = ($qty * 25) / 100;
}
else
{
    die("Invalid Product");
}

$q = mysql_query("select * from quantity1 where facid=$facid");
$r = mysql_fetch_array($q);

$available = $r['quan'];

if($qty > $available)
{
?>
<!DOCTYPE html>
<html>
<head>
<title>Production Status</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, Arial;
    background:#f6fff8;
    color:#1b5e20;

    /* IMPORTANT for footer bottom */
    display:flex;
    flex-direction:column;
    min-height:100vh;
}

header{
    background:#1b5e20;   /* old page color */
    color:white;
    padding:18px 40px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
}

.container{
    flex:1;   /* pushes footer down */
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:520px;
    padding:35px;
    border-radius:14px;
    box-shadow:0 4px 15px rgba(0,0,0,0.12);
    border:1px solid #d9eadf;
}

.card h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:25px;
}

.info{
    background:#f0fdf4;
    padding:14px 18px;
    margin:12px 0;
    border-left:5px solid #1b5e20;
    border-radius:6px;
    font-size:18px;
}

.info b{
    color:#064e3b;
}

.btn{
    text-align:center;
    margin-top:25px;
}

a{
    display:inline-block;
    background:#2e7d32;
    color:white;
    padding:10px 28px;
    text-decoration:none;
    border-radius:6px;
}

a:hover{
    background:#1b5e20;
}


footer{
    background:#1b5e20;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:auto;   
 
}
</style>
</head>
<body>

<header>Sugarcane Factory Management System</header>

<div class="container">
    <div class="card">
        <h2>Not enough sugarcane quantity available</h2>
        <a href="production1.php">Back</a>
    </div>
</div>

<footer>&copy; 2026 Sugarcane Factory Management System</footer>

</body>
</html>
<?php
    exit();
}

$newqty = $available - $qty;

mysql_query("update quantity1 set quan='$newqty' where facid=$facid");

mysql_query("insert into production
(facid,product,cane_qty,produced_qty,pdate)
values
($facid,'$type','$qty','$produced','$date')");

$check = mysql_query("select * from product_stock where facid=$facid");

if(mysql_num_rows($check)>0)
{
    if($type=="sugar")
    {
        mysql_query("update product_stock 
        set sugar_qty=sugar_qty+'$produced'
        where facid=$facid");
    }

    if($type=="jaggery")
    {
        mysql_query("update product_stock 
        set jaggery_qty=jaggery_qty+'$produced'
        where facid=$facid");
    }

    if($type=="molasses")
    {
        mysql_query("update product_stock 
        set molasses_qty=molasses_qty+'$produced'
        where facid=$facid");
    }

    if($type=="bagasse")
    {
        mysql_query("update product_stock 
        set bagasse_qty=bagasse_qty+'$produced'
        where facid=$facid");
    }
}
else
{
    $sugar = 0;
    $jaggery = 0;
    $molasses = 0;
    $bagasse = 0;

    if($type=="sugar")
    {
        $sugar = $produced;
    }

    if($type=="jaggery")
    {
        $jaggery = $produced;
    }

    if($type=="molasses")
    {
        $molasses = $produced;
    }

    if($type=="bagasse")
    {
        $bagasse = $produced;
    }

    mysql_query("insert into product_stock values
    ($facid,'$sugar','$jaggery','$molasses','$bagasse')");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Production Added</title>
<style>
body{
    margin:0;
    font-family:Segoe UI, Arial;
    background:#f6fff8;
    color:#14532d;
}
header{
    background:#14532d;
    color:white;
    padding:18px 40px;
    text-align:center;
    font-size:24px;
    font-weight:bold;
}
.container{
    min-height:70vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.card{
    background:white;
    width:520px;
    padding:35px;
    border-radius:14px;
    box-shadow:0 4px 15px rgba(0,0,0,0.12);
    border:1px solid #d9eadf;
}
.card h2{
    text-align:center;
    color:#15803d;
    margin-bottom:25px;
}
.info{
    background:#f0fdf4;
    padding:14px 18px;
    margin:12px 0;
    border-left:5px solid #14532d;
    border-radius:6px;
    font-size:18px;
}
.info b{
    color:#064e3b;
}
.btn{
    text-align:center;
    margin-top:25px;
}
a{
    display:inline-block;
    background:#14532d;
    color:white;
    padding:10px 28px;
    text-decoration:none;
    border-radius:6px;
}
a:hover{
    background:#0f3f22;
}
footer{
    background:#14532d;
    color:white;
    text-align:center;
    padding:14px;
}
</style>
</head>
<body>

<header>Sugarcane Factory Management System</header>

<div class="container">
    <div class="card">
        <h2>Production Added Successfully</h2>

        <div class="info"><b>Product :</b> <?php echo ucfirst($type); ?></div>
        <div class="info"><b>Used Sugarcane :</b> <?php echo $qty; ?> Quintal</div>
        <div class="info"><b>Produced Quantity :</b> <?php echo $produced; ?> Quintal</div>
        <div class="info"><b>Remaining Raw Stock :</b> <?php echo $newqty; ?> Quintal</div>

        <div class="btn">
            <a href="production1.php">Back</a>
            
        </div>
    </div>
</div>
<br><br><br><br><br>

<footer>&copy; 2026 Sugarcane Factory Management System</footer>

</body>
</html>