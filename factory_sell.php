<?php
session_start();
$facid = $_SESSION['facid'];
$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);

$sql = "SELECT * FROM trader 
        WHERE factory_id='$facid' 
        AND status='Approved'";

$rs = mysql_query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sell to Trader</title>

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

.header-buttons{
    display:flex;
    gap:10px;
}


.header-buttons a{
    text-decoration:none;
    padding:8px 14px;
    border-radius:6px;
    color:white;
    font-size:14px;
}


.back{
    background:#dc2626;
}

.view{
    background:#2563eb;
}

.history{
    background:#9333ea;
}
.trader{
    background:#945673;
}

.header-buttons a:hover{
    opacity:0.9;
}

.hero{
    text-align:center;
    padding:35px 20px;
    background:white;
}

.hero h2{
    color:#14532d;
    margin-bottom:8px;
}

.hero p{
    color:#555;
}

.form-card{
    width:500px;
    margin:40px auto;
    background:white;
    padding:35px;
    border-radius:14px;
    box-shadow:0 4px 15px rgba(0,0,0,0.12);
}

label{
    font-weight:bold;
    color:#14532d;
    display:block;
    margin-bottom:8px;
}

select{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    margin-bottom:25px;
}

.button{
    text-align:center;
}

button{
    background:#16a34a;
    color:white;
    border:none;
    padding:10px 22px;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#15803d;
}

.reset{
    background:#6b7280;
    margin-left:10px;
}

.reset:hover{
    background:#4b5563;
}

footer{
    margin-top:auto;
    background:#14532d;
    color:white;
    text-align:center;
    padding:12px;
}
</style>

</head>

<body>

<header>
    <h2>Factory - Sell Product</h2>

    <div class="header-buttons">
        <a href="facwel1.php" class="back">Back</a>
        <a href="trader_register.php" class="trader">Add Trader</a>
        <a href="view_traders.php" class="view">View Traders</a>
        <a href="orderhistory.php" class="history">Sale History</a>
    </div>
</header>

<div class="hero">
    <h2>Select Trader</h2>
    <p>Select approved trader ID to sell factory products.</p>
</div>

<div class="form-card">

    <form method="get" action="sell_product.php">

        <label>Select Trader ID</label>

        <select name="tid" required>
            <option value="">SELECT TRADER ID</option>

            <?php
            if(mysql_num_rows($rs)>0)
            {
                while($row=mysql_fetch_array($rs))
                {
            ?>
                    <option value="<?php echo $row['trader_id']; ?>">
                        <?php echo $row['trader_id']; ?> - <?php echo $row['trader_name']; ?>
                    </option>
            <?php
                }
            }
            else
            {
            ?>
                <option value="">No approved traders found</option>
            <?php
            }
            ?>

        </select>

        <div class="button">
            <button type="submit">Sell</button>
            <button type="reset" class="reset">Clear</button>
        </div>

    </form>

</div>

<footer>
    © 2026 Factory Management System
</footer>

</body>
</html>