    <?php
    session_start();

    $email=$_POST['email'];
    $password=$_POST['password'];

    $con=mysql_connect("localhost","root","");
    mysql_select_db("fac",$con);

    $sql="select * from buyer where email='$email' and bid='$password'";
    $rs=mysql_query($sql);

    if(mysql_num_rows($rs)>0)
    {
        $row=mysql_fetch_array($rs);

        $_SESSION['bid']=$row['bid'];
        $_SESSION['name']=$row['name'];
        $_SESSION['email']=$row['email'];

        header("location:public1.php");
        exit();
    }
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Login Failed</title>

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
                border:1px solid #ddd;
                text-align:center;
                box-shadow:0 5px 20px rgba(0,0,0,.08);
            }

            h2{
                color:#b91c1c;
                margin-top:0;
            }

            p{
                color:#555;
                font-size:17px;
                margin:15px 0;
            }

            a{
                display:inline-block;
                margin-top:20px;
                padding:12px 25px;
                background:#14532d;
                color:white;
                text-decoration:none;
                border-radius:6px;
                font-weight:bold;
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
            <h2>Login Failed</h2>
            <p>Invalid Email ID or  Password</p>
            <a href="publiclogin.php">Back to Login</a>
        </div>

    </div>

    <footer>
        © 2026 Sugar Factory Management System
    </footer>

    </body>
    </html>