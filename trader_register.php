<?php
$con = mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trader Register</title>

    <style>
        html,body{
            margin:0;
            height:100%;
            font-family:Segoe UI;
            background:#f6fff8;
        }

        body{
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

        .logo{
            font-size:24px;
            font-weight:bold;
        }

        .nav a{
            color:white;
            text-decoration:none;
            margin-left:25px;
            font-size:15px;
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
            padding:35px;
            border-radius:14px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
            border:1px solid #e6e6e6;
        }

        .box h2{
            text-align:center;
            color:#14532d;
            margin-top:0;
            margin-bottom:25px;
        }

        input,textarea{
            width:100%;
            padding:13px;
            margin-bottom:16px;
            border:1px solid #ccc;
            border-radius:7px;
            box-sizing:border-box;
            font-size:15px;
        }

        textarea{
            height:90px;
            resize:none;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:7px;
            background:#14532d;
            color:white;
            font-size:16px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            background:#166534;
        }

        .note{
            background:#ecfdf5;
            border:1px solid #bbf7d0;
            color:#14532d;
            padding:12px;
            border-radius:8px;
            font-size:14px;
            margin-bottom:16px;
            text-align:center;
        }

        footer{
            background:#14532d;
            color:white;
            padding:18px 40px;
            text-align:center;
        }
    </style>

    <script>

    function validateTrader()
    {
        var name = document.forms["traderForm"]["tname"].value;
        var phone = document.forms["traderForm"]["phone"].value;
        var address = document.forms["traderForm"]["address"].value;

        /* Name Validation */
        if(name == "")
        {
            alert("Please Enter Trader Name");
            return false;
        }

        if(!name.match(/^[a-zA-Z ]+$/))
        {
            alert("Trader Name should contain only alphabets");
            return false;
        }

        /* Phone Validation */
        if(phone == "")
        {
            alert("Please Enter Phone Number");
            return false;
        }

        if(!phone.match(/^[0-9]+$/))
        {
            alert("Phone Number should contain only numbers");
            return false;
        }

        if(phone.length != 10)
        {
            alert("Phone Number must be 10 digits");
            return false;
        }

        /* Address Validation */
        if(address == "")
        {
            alert("Please Enter Address");
            return false;
        }

        return true;
    }

    </script>

</head>

<body>

<header>

    <div class="logo">
        Sugar Factory Portal
    </div>

    <div class="nav">
        <a href="facwel1.php">Home</a>
    </div>

</header>

<div class="main">

    <div class="box">

        <h2>Add Trader</h2>

        

        <form method="post"
              action="trader_register_save.php"
              name="traderForm"
              onsubmit="return validateTrader()">

            <input type="text"
                   name="tname"
                   placeholder="Trader Name">

            <input type="text"
                   name="phone"
                   placeholder="Phone Number"
                   maxlength="10">

            <textarea name="address"
                      placeholder="Address"></textarea>

            <button type="submit">
                Create Account
            </button>

        </form>

    </div>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>