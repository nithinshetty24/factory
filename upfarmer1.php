
<html>
<head>
<style>
body {
    margin: 0;
position:relative;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     background-size: cover;
display:block;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.box{
       padding:40px;

width:500px;
margin:70px;
border-radius:10px;
height:400px;
background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius:22.5px;


    box-shadow: 10px 15px 35px yellow;
    box-shadow: 0px 1px 35px yellow;

   

    border: 1px solid rgba(255, 255, 255, 0.3);

}
 
h2{
    color:green;
}





</head>
</style>
<body background="sugar.jpg">

<?php include "head.php"?>
<form method="post" action="upfarmer2.php">
<center>
<div class=box> 
<div>
<h2>Enter the Farmer ID To Update  </h2>
<input type="number" name="fid" ></input>
<button type="submit" class="upfarmer2.php">Search Farmer</button>
</div>




</form>

</body>
</html>
