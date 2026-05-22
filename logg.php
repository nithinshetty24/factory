<html>
<head>
<title>Login Failed</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    min-height:100vh;
    background:url('sugar.jpg') no-repeat center center fixed;
    background-size:cover;
}

/* DARK OVERLAY */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.45);
    z-index:1;
}

/* HEADER */
.header-bar{
    position:relative;
    z-index:2;
    background:#14532d;
    color:white;
    padding:18px 45px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header-bar h1{
    font-size:22px;
}

.header-bar a{
    background:white;
    color:#14532d;
    text-decoration:none;
    padding:8px 20px;
    border-radius:25px;
    font-weight:bold;
}

.header-bar a:hover{
    background:#dcfce7;
}

/* CENTER BOX */
.container{
    position:relative;
    z-index:2;
    min-height:calc(100vh - 70px);
    display:flex;
    justify-content:center;
    align-items:center;
}

.box{
    width:420px;
    background:white;
    padding:35px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

/* ERROR TEXT */
.error{
    font-size:24px;
    color:#dc2626;
    font-weight:bold;
    margin-bottom:20px;
}

/* BUTTON */
.btn{
    display:inline-block;
    text-decoration:none;
    background:#14532d;
    color:white;
    padding:10px 25px;
    border-radius:25px;
    font-weight:bold;
}

.btn:hover{
    background:#166534;
}

/* FOOTER */
.footer{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    text-align:center;
    padding:12px;
    background:#14532d;
    color:white;
}
</style>
</head>

<body>

<div class="overlay"></div>

<?php
$n=$_POST['uname'];
$p=$_POST['pass'];

if($n=="nithin" && $p=="admin")
{
    header("location:adminwel.php");
}
else
{
echo "
<div class='header-bar'>
    <h1>Admin Login</h1>
    <a href='neww.html'>Home</a>
</div>

<div class='container'>
    <div class='box'>
        <div class='error'>Invalid Username or Password!</div>
        <a href='log.html' class='btn'>Try Again</a>
    </div>
</div>

<div class='footer'>
    Sugarcane Factory Management System
</div>
";
}
?>

</body>
</html>