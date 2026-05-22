<!DOCTYPE html>
<html>
<head>
               <style>
:root {
    --primary-green: #2d5a27;
    --accent-green: #4caf50;
    --dark-text: #333;
    --glass-bg: rgba(255, 255, 255, 0.9);
}

body {
    margin: 0;
position:relative;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
     background-size: cover;
    display: block;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}
img{
width:300px;
height:150px;


}

  




.registration-container {
    width: 100%;
    max-width: 600px;
    background: var(--glass-bg);
    backdrop-filter: blur(10px);
    padding: 40px;
text-align:left;
    border-radius: 15px;
    box-shadow: 0 15px 35px pink;
    margin: 20px;
}

h1 {
    text-align: center;
   
 background:-webkit-linear-gradient(45deg, red, orange, brown, green, blue);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

    
    margin-bottom: 10px;
}



.input-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--primary-green);
    font-size: 0.85rem;
}

input, textarea, select {
    width: 90%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    box-sizing: border-box; 
	border-color:var(--primary-green);
   }

input:focus, textarea:focus {
    outline: none;
    border-color: var(--accent-green);
}

.button-group {
    margin-top: 30px;
    display: flex;
    gap: 20px;
	
}

button {
    flex: 2
  6  dz;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
	  cursor: pointer;
	width:300px;
    }

.btn-register {
    background:skyblue;
    color:var(--primary-green);
}
.btn-register:hover{
background:green;
color:white;
}


.btn-clear {
    background:skyblue;
    color:var(--primary-green);
}
.btn-clear:hover{
background:green;
color:white;
}





</style>
</head>
<body background="sugar.jpg">
<?php include "head.php"?>
    	<center>
     


    
    <div class="registration-container">
	       
        <form class="registration-form" method="post" action="fr.php" >
	            <h1>Factory Registration</h1>
	<center><img src="logo3.png"></center>

		
            
            <div >
                <div class="input-group">
                    <label>Factory Name</label>
                    <input type="text" name="fname" placeholder="e.g., Sweet Crystal Mill" required>
                </div>

                <div class="input-group">
                    <label>Factory Owner Name</label>
                    <input type="text" name="foname" placeholder="Enter Full Name" required>
                </div>

                <div class="input-group">
                    <label>Factory Location</label>
                    <textarea placeholder="City, State/Province" rows="2" name="fl"></textarea>
                </div>

                <div class="input-group">
                    <label>Pincode</label>
                    <input type="number" name="pin" placeholder="6-digit code">
                </div>

                <div class="input-group">
                    <label>Factory Sqft</label>
                    <input type="number" name="sqf" placeholder="Total Area">
                </div>

                <div class="input-group">
                    <label>Factory Type</label>
                    <select name="ft">
			<option>----Select-----
                        <option value="crushing_mill">Crushing Mill (Raw Sugar)</option>
            <option value="refinery">Refinery (White Sugar)</option>
            <option value="ethanol_distillery">Ethanol Distillery</option>
            <option value="integrated_complex">Integrated Complex (Sugar & Power)</option>
            <option value="jaggery_unit">Small-scale Jaggery Unit</option>
                    </select>
                </div>
	<div class="input-group">
                    <label>Add Factory Image</label>
                    <input type="file" placeholder="fimage" name="img">
                </div>


                <div class="input-group">
                    <label>Opening Time</label>
                    <input type="time" name="ot">
                </div>

                <div class="input-group">
                    <label>Closing Time</label>
                    <input type="time" name="ct">
                </div>
            </div>

            <div class="button-group">
                <button type="submit" class="btn-register">Register Factory</button>
                <button type="reset" class="btn-clear">Clear</button>
            </div>
        </form>
    </div>
<footer><span>Sugarcane factory</span></footer>

</body>
</html>