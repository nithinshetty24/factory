<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Login</title>
  <style>
    
    .box {
      width: 400px;
      padding: 30px;
      border-radius: 12px;
      background: rgba(255, 255, 255, 0.95);
      box-shadow: 0px 4px 25px rgba(0,0,0,0.3);
      border: 1px solid rgba(200, 200, 200, 0.3);
    }
    h3 { color: #d74646; text-align: center; margin-bottom: 20px; }
    .fg { display: flex; align-items: center; margin-bottom: 12px; }
    .fg label { width: 120px; font-weight: bold; }
    .fg input { flex: 1; padding: 6px; border: 1px solid #ccc; border-radius: 5px; }
    .button { text-align: center; margin-top: 20px; }
    .button button { padding: 8px 20px; margin: 0 10px; border: none; border-radius: 5px; background: #7d2e3a; color: white; cursor: pointer; }
    .button button:hover { background: #d74646; }
    .register-link { text-align: center; margin-top: 15px; }
    .register-link a { color: #7d2e3a; text-decoration: none; font-weight: bold; }
    .register-link a:hover { text-decoration: underline; }
    footer { text-align: center; margin-top: 20px; color: #333; font-size: 14px; }
  </style>
</head>
<body>
  <?php include "head1.php"; ?>
  </br></br></br></br><center>
  <div class="box">
    <h3>Employee Login</h3>

    <form method="post" action="employee_login_process.php">
      <div class="fg"><label for="eid">Employee ID:</label><input type="text" id="eid" name="eid" required></div>
      <div class="fg"><label for="pwd">Password:</label><input type="password" id="pwd" name="pwd" required></div>
      <div class="button">
        <button type="submit">Login</button>
        <button type="reset">Clear</button>
      </div>
    </form>
    <div class="register-link">
      <p>New employee? <a href="empreg.html">Create an Employee Account</a></p>
    </div>
  </div>
  <footer><span>Sugar Factory</span></footer>
</body>
</html>