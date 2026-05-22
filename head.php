<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>E-Factory SugarCane Management System</title>
  <style>
    header {
      background: linear-gradient(90deg, #2e8b57, #9acd32);
      padding: 20px;
      text-align: center;
      color: white;
      font-size: 24px;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }

    .navbar {
      display: flex;
      justify-content: center;
      background-color: #006400;
      z-index: 1000;
    }

    .navbar a {
      color: #f0f0f0;
      padding: 14px 20px;
      text-decoration: none;
      font-weight: bold;
      display: block;
    }

    .navbar a:hover {
      background-color: #228b22;
      color: #fff176;
    }

    .dropdown {
      position: relative;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #2e8b57;
      min-width: 160px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.3);
      z-index: 9999;
    }

    .dropdown-content a {
      padding: 12px;
      color: white;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #006400;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    footer {
      background-color: #006400;
      color: #f0f0f0;
      text-align: center;
      padding: 10px;
      font-size: 12px;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
  </style>
</head>
<body>
  <header>
    E-Factory SugarCane Management System
  </header>

  <nav class="navbar">
    <a href="neww.html">Home</a>

    <div class="dropdown">
      <a href="#">Farmer</a>
      <div class="dropdown-content">
        <a href="farmerreg.html">Register Farmer</a>
        <a href="viewfarmer.php">View Farmer</a>
      </div>
    </div>

    <div class="dropdown">
      <a href="#">Factory</a>
      <div class="dropdown-content">
        <a href="ggg.html">Factory Registration</a>
        <a href="factory.php">View Factory</a>
      </div>
    </div>

    <div class="dropdown">
      <a href="#">Employee</a>
      <div class="dropdown-content">
        <a href="empreg.html">Employee Register</a>
        <a href="emp.php">View Employees</a>
      </div>
    </div>

    <a href="admin.html">Admin</a>
  </nav>

  <footer>
    <span>Sugarcane Factory</span>
  </footer>
</body>
</html>