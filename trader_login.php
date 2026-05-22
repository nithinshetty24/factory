<!DOCTYPE html>
<html>
<head>
    <title>Trader Login</title>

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
            width:420px;
            background:white;
            padding:35px;
            border-radius:14px;
            border:1px solid #ddd;
            box-shadow:0 6px 20px rgba(0,0,0,0.08);
        }

        h2{
            text-align:center;
            color:#14532d;
            margin-top:0;
        }

        label{
            display:block;
            margin-top:15px;
            font-weight:600;
        }

        input{
            width:100%;
            padding:12px;
            margin-top:6px;
            border-radius:8px;
            border:1px solid #ccc;
            font-size:15px;
        }

        button{
            width:100%;
            margin-top:20px;
            padding:12px;
            background:#14532d;
            color:white;
            border:none;
            border-radius:8px;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#166534;
        }

        .note{
            margin-top:15px;
            font-size:14px;
            color:#666;
            text-align:center;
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
    <div class="logo">Sugar Factory Portal</div>
    <div class="nav">
        <a href="neww.html">Home</a>
        
    </div>
</header>

<div class="main">

    <div class="box">

        <h2>Trader Login</h2>

        <form method="post" action="trader_login_check.php">

            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="Enter phone number">

            <label>Password (Trader ID)</label>
            <input type="password" name="password" placeholder="Enter trader ID">

            <button type="submit">Login</button>

        </form>

        

    </div>

</div>

<footer>
    © 2026 Sugar Factory Management System
</footer>

</body>
</html>