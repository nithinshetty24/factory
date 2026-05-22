<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Farmer Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
    }

    body{
      font-family:'Inter',sans-serif;
      background:#f9fafb;
      color:#333;
    }

    /* Topbar */
    .topbar{
      background:#4CAF50;
      color:white;
      padding:15px 25px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      box-shadow:0 2px 8px rgba(0,0,0,0.1);
      flex-wrap:wrap;
      gap:15px;
    }

    .topbar h1{
      font-size:22px;
      font-weight:bold;
    }

    .actions{
      display:flex;
      align-items:center;
      gap:15px;
    }

    .actions img{
      width:42px;
      height:42px;
      border-radius:50%;
      object-fit:cover;
      border:2px solid white;
    }

    .actions a{
      color:white;
      text-decoration:none;
      font-weight:bold;
      padding:8px 14px;
      border-radius:6px;
      transition:.3s;
    }

    .actions a:hover{
      background:rgba(255,255,255,0.2);
    }

    /* Hero */
    .hero{
      text-align:center;
      padding:50px 20px;
      background:linear-gradient(135deg,#e8f5e9,#ffffff);
      margin-bottom:30px;
    }

    .hero h2{
      font-size:32px;
      color:#2e8b57;
      margin-bottom:12px;
    }

    .hero p{
      font-size:16px;
      color:#555;
      max-width:700px;
      margin:auto;
      line-height:1.6;
    }

    /* Cards */
    .cards{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
      gap:25px;
      padding:0 30px 40px;
    }

    .card{
      background:white;
      border-radius:14px;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
      padding:30px 25px;
      text-align:center;
      transition:.3s;
    }

    .card:hover{
      transform:translateY(-6px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }

    .card i{
      font-size:42px;
      color:#4CAF50;
      margin-bottom:15px;
    }

    .card h4{
      margin:10px 0;
      color:#006400;
      font-size:20px;
    }

    .card p{
      color:#666;
      font-size:14px;
      margin-bottom:18px;
      line-height:1.6;
    }

    .card a{
      display:inline-block;
      padding:10px 18px;
      background:#4CAF50;
      color:white;
      text-decoration:none;
      font-weight:bold;
      border-radius:6px;
      transition:.3s;
    }

    .card a:hover{
      background:#388e3c;
    }

    /* Tablet */
    @media(max-width:768px){
      .topbar{
        padding:15px;
      }

      .topbar h1{
        width:100%;
        text-align:center;
      }

      .actions{
        width:100%;
        justify-content:center;
      }

      .hero{
        padding:40px 15px;
      }

      .hero h2{
        font-size:26px;
      }

      .cards{
        padding:0 20px 30px;
        gap:20px;
      }
    }

    /* Mobile */
    @media(max-width:480px){
      .topbar h1{
        font-size:20px;
      }

      .hero h2{
        font-size:22px;
      }

      .hero p{
        font-size:14px;
      }

      .cards{
        grid-template-columns:1fr;
        padding:0 15px 25px;
      }

      .card{
        padding:25px 18px;
      }

      .card h4{
        font-size:18px;
      }

      .card i{
        font-size:35px;
      }

      .actions img{
        width:36px;
        height:36px;
      }

      .actions a{
        padding:7px 12px;
        font-size:14px;
      }
    }
  </style>
</head>
<body>

<div class="topbar">
  <h1>ರೈತ / Farmer</h1>
  <div class="actions">
    <img src="farm.jpg" alt="Farmer Profile">
    <a href="neww.html">Logout</a>
  </div>
</div>

<?php
session_start();
$rf=$_SESSION['farmid'];
$con=mysql_connect("localhost","root","");
mysql_select_db("fac",$con);
$sql1="select * from fareg where farid='$rf'";
$rss=mysql_query($sql1);
$r=mysql_fetch_array($rss);
?>

<div class="hero">
  <?php echo "<h2>ಸ್ವಾಗತ, $r[0]...!</h2>"; ?>
  <p>📋 ನಿಮ್ಮ ಕೃಷಿ ಚಟುವಟಿಕೆಗಳು, ಸರಬರಾಜುಗಳು ಮತ್ತು ಪಾವತಿಗಳನ್ನು ಸುಲಭವಾಗಿ ನಿರ್ವಹಿಸಿ</p>
</div>

<div class="cards">

  <div class="card">
    <i class="fas fa-wallet"></i>
    <h4>Track Payments</h4>
    <p>ನಿಮ್ಮ ಪಾವತಿ ಇತಿಹಾಸ ಮತ್ತು ಬಾಕಿ ಇರುವ ವ್ಯವಹಾರಗಳನ್ನು ವೀಕ್ಷಿಸಿ</p>
    <a href="track_payments.php">Payments / ಪಾವತಿ</a>
  </div>

  <div class="card">
    <i class="fas fa-history"></i>
    <h4>Supply History</h4>
    <p>ಎಲ್ಲಾ ಕಬ್ಬು ಸರಬರಾಜು ದಾಖಲೆಗಳನ್ನು ಪಾವತಿ</p>
    <a href="supplyhist.php">History / ದಾಖಲೆ</a>
  </div>

</div>

</body>
</html>