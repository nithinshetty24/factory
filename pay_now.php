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
}

nav a:hover{
    background:#dcfce7;
}

/* PAYMENT BOX */
.payment-box{
    width:430px;
    margin:50px auto;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.09);
    border:1px solid #bbf7d0;
}

.payment-box h3{
    text-align:center;
    color:#14532d;
    font-size:26px;
    margin-bottom:25px;
}

.info-row{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #e5e7eb;
    color:#333;
}

.info-row span:first-child{
    font-weight:bold;
    color:#166534;
}

.balance{
    background:#ecfdf5;
    padding:15px;
    border-radius:12px;
    margin:20px 0;
    text-align:center;
}

.balance h2{
    color:#14532d;
}

.message{
    background:#fee2e2;
    color:#991b1b;
    padding:10px;
    border-radius:8px;
    text-align:center;
    margin-bottom:15px;
    font-weight:bold;
}

form{
    margin-top:20px;
}

input{
    width:100%;
    padding:13px;
    border:1px solid #bbf7d0;
    border-radius:10px;
    font-size:15px;
    outline:none;
}

input:focus{
    border-color:#16a34a;
    box-shadow:0 0 0 3px #dcfce7;
}

button{
    width:100%;
    margin-top:15px;
    padding:13px;
    border:none;
    border-radius:25px;
    background:#14532d;
    color:white;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#166534;
}

.back-btn{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#14532d;
    font-weight:bold;
}

.back-btn:hover{
    text-decoration:underline;
}

/* FOOTER */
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
        <?php date_default_timezone_set("Asia/Kolkata"); echo date("d M Y"); ?>
    </div>
</header>

<nav>
    <ul>
        <li><a href="facwel1.php">Home</a></li>
        
    </ul>
</nav>

<?php
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$farid = $_GET['id'];

$res = mysql_query("SELECT * FROM payment WHERE farid='$farid'");
$row = mysql_fetch_array($res);

$message = "";

$total = (int)$row['totalprice'];
$paid  = (int)$row['paid'];
$balance = (int)$row['balance'];

if(isset($_POST['pay']))
{
    $amount = $_POST['amount'];

    if($amount <= 0)
    {
        $message = "Enter valid amount!";
    }
    else if($amount > $balance)
    {
        $message = "Cannot pay more than balance!";
    }
    else
    {
        $newpaid = $paid + $amount;
        $newbal  = $balance - $amount;

        mysql_query("UPDATE payment 
        SET paid='$newpaid', balance='$newbal' 
        WHERE farid='$farid'");

        $r1=$row['farid'];
        $r2=$row['facid'];
        $r3=$row['farname'];

        date_default_timezone_set("Asia/Kolkata");
        $dat=date("d-m-Y");
        $tim=date("h:i A");

        mysql_query("INSERT INTO paymenthist VALUES('$r1','$r2','$r3','$amount','$newbal','$dat','$tim','$total')");

        header("Location: payment.php");
        exit();
    }
}
?>

<div class="payment-box">

    <h3>Farmer Payment</h3>

    <?php
    if($message!="")
    {
        echo "<div class='message'>$message</div>";
    }
    ?>

    <div class="info-row">
        <span>Farmer ID</span>
        <span><?php echo $row['farid']; ?></span>
    </div>

    <div class="info-row">
        <span>Name</span>
        <span><?php echo $row['farname']; ?></span>
    </div>

    <div class="info-row">
        <span>Total Amount</span>
        <span><?php echo $total; ?></span>
    </div>

    <div class="info-row">
        <span>Paid Amount</span>
        <span><?php echo $paid; ?></span>
    </div>

    <div class="balance">
        <p>Balance Amount</p>
        <h2><?php echo $balance; ?></h2>
    </div>

    <form method="post">
        <input type="number" name="amount" required placeholder="Enter amount to pay">
        <button name="pay">Pay Amount</button>
    </form>

    <a href="payment.php" class="back-btn">Back to Payment</a>

</div>

<footer>
    Sugarcane Factory Management Portal
</footer>

</body>
</html>