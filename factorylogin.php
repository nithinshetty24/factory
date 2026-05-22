<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Factory Login</title>
  <style>
    
     body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      height: 100vh;
     
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #2e8b57, #a8edea);
    }

    .box {
      width: 400px;
      padding: 35px;
      
      border-radius: 20px;
      background: #ffffff;
      box-shadow: 0 8px 24px rgba(0,0,0,0.2);
      border: 1px solid rgba(200,200,200,0.3);
    }

    h3 {
      color: #2e8b57;
      text-align: center;
      margin-bottom: 25px;
      font-size: 26px;
      font-weight: 700;
    }

    .fg {
      display: flex;
      flex-direction: column;
      margin-bottom: 18px;
    }

    .fg label {
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }

    .fg input {
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #f9f9f9;
      font-size: 15px;
      transition: border-color 0.3s ease;
    }

    .fg input:focus {
      border-color: #2e8b57;
      outline: none;
    }

    .button {
      text-align: center;
      margin-top: 25px;
    }

    .button button {
      padding: 12px 24px;
      margin: 0 10px;
      border: none;
      border-radius: 10px;
      background: linear-gradient(135deg, #2e8b57, #4CAF50);
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: transform 0.2s ease, background 0.3s ease;
    }

    .button button:hover {
      transform: translateY(-3px);
      background: linear-gradient(135deg, #388e3c, #66bb6a);
    }

    .register-link {
      text-align: center;
      margin-top: 20px;
    }

    .register-link a {
      color: #2e8b57;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s ease;
    }

    .register-link a:hover {
      color: #388e3c;
      text-decoration: underline;
    }

    footer {
      text-align: center;
      margin-top: 25px;
      color: #444;
      font-size: 14px;
    }
  </style>
</head>
<body background="logfar.jpeg">
  <?php include "head1.php"; ?>
  </br></br></br></br><center>
  <div class="box">
    <h3>Factory Login</h3>
    <form method="post" action="faclog1.php">
      <div class="fg"><label for="fid">Factory ID:</label><input type="text" id="fid" name="fid" required></div>
      <div class="fg"><label for="pwd">Password:</label><input type="password" id="pwd" name="pwd" required></div>
      <div class="button">
        <button type="submit">Login</button>
        <button type="reset">Clear</button>
      </div>
    </form>
    <div class="register-link">
      <p>New factory? <a href="ggg.html">Create a Factory Account</a></p>
    </div>
  </div>
  <footer><span>Sugar Factory</span></footer>
</body>
</html>