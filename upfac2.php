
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
$sql1="select * from facreg where facid='$farmid'";
$rss=mysql_query($sql1);
if($r=mysql_fetch_array($rss)){
  ?>
  <h3>Factory Details Modification form</h3>
  <form method="post" action="upfac3.php">

 <div class="fg"><label> Factory Id:</label><input type="text" name="fid" readonly value="<?php echo $r[8];?>"><br></div>
  <div class="fg"><label>Factory Name:</label><input type="text" name="fname" value="<?php echo $r[0];?>"><br></div>
  <div class="fg"><label>Factory Owner Name:</label><input type="text" name="foname" value="<?php echo $r[1];?>"><br></div>
  <div class="fg"><label>Address:</label><textarea  name="add" rows="5" cols="43" ><?php echo $r[2];?></textarea><br></div>
  <div class="fg"><label>Pincode:</label><input type="text" name="pin" value="<?php echo $r[3];?>"><br></div>
  <div class="fg"><label>Sqfeet:</label><input type="text" name="sqfeet" value="<?php echo $r[4];?>"><br></div>
  <div class="fg"><label>Factory Type</label>
                    <select name="ft">
			<option>----Select-----
                        <option value="crushing_mill" <?php if($r[5]=="crushing_mill") echo "selected";?>>Crushing Mill (Raw Sugar)</option>
            <option value="refinery" <?php if($r[5]=="refinery") echo "selected";?>>Refinery (White Sugar)</option>
            <option value="ethanol_distillery" <?php if($r[5]=="ethanol_distillery") echo "selected";?>>Ethanol Distillery</option>
            <option value="integrated_complex" <?php if($r[5]=="integrated_complex") echo "selected";?>>Integrated Complex (Sugar & Power)</option>
            <option value="jaggery_unit" <?php if($r[5]=="jaggery_unit") echo "selected";?>>Small-scale Jaggery Unit</option>
                    </select>
                    </div>
                    <div class="fg"><label>Status</label>
                    <select name="ftt">
			<option>----Select-----
                        <option value="Inactive" <?php if($r[10]=="Inactive") echo "selected";?>>Inactive</option>
            <option value="accept" <?php if($r[10]=="accept") echo "selected";?>>Accepted</option>
            <option value="reject" <?php if($r[10]=="reject") echo "selected";?>>Rejected</option>
                    </select>
                    </div>
  
  <div class="fg"><label>Opening Time:</label><input type="time" name="ot" value="<?php echo $r[6];?>"><br></div>
  <div class="fg"><label>Closing Time:</label><input type="time" name="ct" value="<?php echo $r[7];?>"><br></div>
  
  <div class="button"><button type="submit" class="upfac2.php">Submit</button>&nbsp&nbsp
  &nbsp&nbsp<button type="reset" class="upfac3.php">Clear</button></div>
  </form>
  <?php
}
else{
  echo "<br><br> Invalid Factory Id....Deatils not found";
}
echo"</div>";

echo"

</table></div ><footer><span>Sugar Factory</span></footer>"



?>
</body>
</html>
