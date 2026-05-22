<!DOCTYPE html>
<html>
<head>
<title>Farmer Registration</title>

<script>
function farmer()
{
    var n = document.forms["far"]["fname"].value;
    var p = document.forms["far"]["phno"].value;
    var p1 = document.forms["far"]["pin"].value;
    var r = document.forms["far"]["bano"].value;
    var e = document.forms["far"]["bn"].value;
    var t = document.forms["far"]["fp"].value;

    if(n==""){ alert("Please Enter Farmer Name"); return false; }
    if(!n.match(/^[a-zA-Z ]+$/)){ alert("Name Should Be Alphabet"); return false; }

    if(p==""){ alert("Enter Contact Number"); return false; }
    if(!p.match(/^[0-9]+$/) || p.length!=10){ alert("Contact Number must be 10 digits"); return false; }

    if(p1==""){ alert("Enter Pincode"); return false; }
    if(!p1.match(/^[0-9]+$/) || p1.length!=6){ alert("Pincode must be 6 digits"); return false; }

    if(r==""){ alert("Enter Bank Account Number"); return false; }
    if(!r.match(/^[0-9]+$/) || r.length!=12){ alert("Account Number must be 12 digits"); return false; }

    if(e==""){ alert("Enter Bank Name"); return false; }
    if(!e.match(/^[a-zA-Z ]+$/)){ alert("Bank Name only alphabets"); return false; }

    if(t==""){ alert("Enter Password"); return false; }
    if(!t.match(/^[0-9a-zA-Z]+$/)){ alert("Password only letters & numbers"); return false; }

    return true;
}
</script>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f6fff8;
}

/* Header */
header{
    background:#14532d;
    color:white;
    padding:15px 20px;
    display:flex;
    align-items:center;
    justify-content:space-between;
}

/* Back button */
.back-btn{
    background:white;
    color:#14532d;
    padding:6px 14px;
    text-decoration:none;
    border-radius:5px;
    font-weight:bold;
    font-size:14px;
}

.back-btn:hover{
    background:#d1fae5;
}

/* Center title */
.header-title{
    flex:1;
    text-align:center;
    font-size:20px;
    font-weight:bold;
}

/* Container */
.container{
    width:420px;
    margin:50px auto;
    background:white;
    padding:25px 30px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* Title */
h2{
    text-align:center;
    color:#14532d;
    margin-bottom:15px;
}

/* Labels */
label{
    font-size:14px;
    font-weight:600;
    color:#374151;
}

/* Inputs */
input, textarea{
    width:100%;
    padding:10px 12px;
    margin:6px 0 12px;
    border:1px solid #d1d5db;
    border-radius:6px;
    font-size:14px;
}

/* Focus */
input:focus, textarea:focus{
    border-color:#22c55e;
    outline:none;
    box-shadow:0 0 0 2px rgba(34,197,94,0.15);
}

/* Buttons */
button{
    width:100%;
    padding:10px;
    background:#14532d;
    color:white;
    border:none;
    border-radius:6px;
    margin-top:10px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#166534;
}
</style>

</head>

<body>

<header>
<a href="facwel1.php" class="back-btn">Back</a>
<div class="header-title">E-Factory Sugarcane Management System</div>
<div style="width:60px;"></div>
</header>

<?php
session_start();
$facid = $_SESSION['facid'];
?>

<div class="container">
<h2>Farmer Registration</h2>

<form method="post" action="farmer.php" name="far" onsubmit="return farmer()">

<label>Factory ID</label>
<input type="number" name="facid" readonly value="<?php echo $facid; ?>">

<label>Farmer Name</label>
<input type="text" name="fname">

<label>Address</label>
<textarea name="fl"></textarea>

<label>Contact Number</label>
<input type="text" name="phno">

<label>Pincode</label>
<input type="text" name="pin">

<label>No of Acres</label>
<input type="number" name="acre">

<label>Bank Account No</label>
<input type="text" name="bano">

<label>Bank Name</label>
<input type="text" name="bn">

<label>Password</label>
<input type="text" name="fp">

<button type="submit">Register Farmer</button>
<button type="reset">Clear</button>

</form>

</div>

</body>
</html>