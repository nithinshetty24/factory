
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
height:absolute;
background: rgba(255, 255, 255, 0.9);
    padding: 40px;
    border-radius:22.5px;


    box-shadow: 10px 15px 35px yellow;
    box-shadow: 0px 1px 35px yellow;

   

    border: 1px solid rgba(255, 255, 255, 0.3);

}
 table{
  border-collapse:collapse;
  border:1px solid black;
  
 
}
th{
color:white;
background: #f881f8;
 border:1px solid black;
}
td{
  color: #100f12;;
   border:1px solid black;
  
}

tr{
  background: #748bd587;

}
tr:hover{
  background: #d6d33a;
  box-shadow:0 7px 25px rgba(0,0,0.3);
}
.header h4{
    color: #7d2e3a;     
font-size: 25px;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.fg{
  display:flex;
  align-items:center;
  margin-bottom:10px;
}
.fg label{
  width:160px;
  font-weight:bold;

}
.fg input{
  flex:1;
  height:30px;
  
}
.button{
text-align:center;
margin-top:15px;
width:300px;
}

h3{
  color: #d74646;
}


</head>
</style>
<body background="sugar.jpg">

<?php include "head2.php"?>
<center><div class="box">
<?php
$farmid=$_GET['fid'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from fareg where farid='$farmid'";
$rss=mysql_query($sql1);
if($r=mysql_fetch_array($rss)){
  ?>
  <h3>Farmer Details Modification form</h3>
  <form method="post" action="upfarmer3.php">

 <div class="fg"><label> Farmer Id:</label><input type="text" name="fid" readonly value="<?php echo $r[7];?>"><br></div>
  <div class="fg"><label>Farmer Name:</label><input type="text" name="fname" value="<?php echo $r[0];?>"><br></div>
  <div class="fg"><label>Address:</label><textarea  name="add" rows="5" cols="43" ><?php echo $r[1];?></textarea><br></div>
  <div class="fg"><label>Contact Number:</label><input type="text" name="cno" value="<?php echo $r[2];?>"><br></div>
  <div class="fg"><label>Pincode:</label><input type="text" name="pin" value="<?php echo $r[3];?>"><br></div>
  <div class="fg"><label>Number of acres:</label><input type="text" name="acre" value="<?php echo $r[4];?>"><br></div>
  <div class="fg"><label>Bank Account Number:</label><input type="text" name="bno" value="<?php echo $r[5];?>"><br></div>
  <div class="fg"><label>Bank name:</label><input type="text" name="bname" value="<?php echo $r[6];?>"><br></div>
  <div class="fg"><label>Status</label>
                    <select name="ft">
			<option>----Select-----
                        <option value="Inactive" <?php if($r[9]=="Inactive") echo "selected";?>>Inactive</option>
            <option value="accept" <?php if($r[9]=="accept") echo "selected";?>>Accepted</option>
            <option value="reject" <?php if($r[9]=="reject") echo "selected";?>>Rejected</option>
                    </select>
                    </div>
  <div class="button"><button type="submit" class="upfarmer3.php">Submit</button>&nbsp&nbsp
  &nbsp&nbsp<button type="reset" class="upfarmer3.php">Clear</button></div>
  </form>
  <?php
}
else{
  echo "<br><br> Invalid Farmer Id....Deatils not found";
}
echo"</div>";

echo"

</table></div ><footer><span>Sugar Factory</span></footer>"



?>
</body>
</html>
