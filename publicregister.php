<!DOCTYPE html>
<html>
<head>
    <title>Public Register</title>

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

        .link{
            text-align:center;
            margin-top:20px;
            color:#444;
        }

        .link a{
            color:#14532d;
            text-decoration:none;
            font-weight:bold;
        }

        footer{
            background:#14532d;
            color:white;
            padding:18px 40px;
            text-align:center;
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

        <h2>Public Registration</h2>

        <form method="post" action="publicregistersave.php">

            <input type="text" name="name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="text" name="phone" placeholder="Phone Number" required>

            <textarea name="address" placeholder="Address" required></textarea>

            <button type="submit">Create Account</button>

        </form>

        <div class="link">
            Already Registered?
            <a href="publiclogin.php">Login</a>
        </div>

    </div>

</div>

<footer>
    2026 Sugar Factory Management System
</footer>

</body>
</html>