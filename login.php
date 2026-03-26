<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['signin'])){
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $sql = "SELECT EmailId,Password,email_verified FROM tblusers WHERE EmailId=:email and Password=:password";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email', $email, PDO::PARAM_STR);
  $query->bindParam(':password', $password, PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch(PDO::FETCH_OBJ);
  
  if($result){
    if($result->email_verified == 1){
      $_SESSION['login'] = $_POST['email'];
      echo "<script>document.location='package-list.php';</script>";
      exit;
    } else {
      $error = "Please verify your email address before signing in.";
    }
  } else {
    $error = "Invalid email or password";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign In - RwandaGo Safaris</title>
  <link rel="icon" type="image/png" href="logo/logo.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Inter',sans-serif;background:linear-gradient(135deg,#0a4a0a 0%,#166534 50%,#22c55e 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px}
    .container{width:100%;max-width:900px;background:#fff;border-radius:20px;box-shadow:0 25px 50px rgba(0,0,0,0.2);overflow:hidden;display:flex;min-height:600px}
    .left{flex:1;background:linear-gradient(135deg,#0a4a0a 0%,#166534 100%);padding:60px 40px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;color:#fff;position:relative}
    .left::before{content:'';position:absolute;inset:0;background:url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%2322c55e" opacity="0.3"/><circle cx="80" cy="40" r="1.5" fill="%2322c55e" opacity="0.4"/><circle cx="60" cy="80" r="1" fill="%2322c55e" opacity="0.5"/></svg>');opacity:0.6}
    .logo{position:relative;z-index:2;width:100px;height:100px;margin-bottom:24px;background:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 10px 30px rgba(0,0,0,0.3)}
    .logo img{width:70px;height:70px;object-fit:contain}
    .brand{position:relative;z-index:2;font-size:32px;font-weight:700;margin-bottom:8px}
    .tagline{position:relative;z-index:2;font-size:14px;opacity:0.9;margin-bottom:40px;letter-spacing:1px}
    .features{position:relative;z-index:2;text-align:left;max-width:300px}
    .feature{display:flex;align-items:center;gap:12px;margin-bottom:20px;padding:16px;background:rgba(255,255,255,0.1);border-radius:12px;backdrop-filter:blur(10px)}
    .feature i{color:#22c55e;font-size:20px}
    .feature-text h4{font-weight:600;margin-bottom:4px;font-size:15px}
    .feature-text p{font-size:13px;opacity:0.8}
    .right{flex:1;padding:60px 50px;display:flex;flex-direction:column;justify-content:center}
    .form-header{text-align:center;margin-bottom:40px}
    .form-title{font-size:28px;font-weight:700;color:#1f2937;margin-bottom:8px}
    .form-subtitle{color:#6b7280;font-size:16px}
    .form-group{margin-bottom:24px}
    .label{display:block;font-size:14px;font-weight:600;color:#374151;margin-bottom:8px}
    .input-wrapper{position:relative}
    .input{width:100%;padding:16px 20px 16px 50px;border:2px solid #e5e7eb;border-radius:12px;font-size:16px;color:#1f2937;transition:all 0.3s ease;font-family:'Inter',sans-serif}
    .input:focus{outline:none;border-color:#22c55e;box-shadow:0 0 0 4px rgba(34,197,94,0.1)}
    .input-icon{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:18px}
    .input:focus + .input-icon{color:#22c55e}
    .btn{width:100%;padding:16px;border:none;border-radius:12px;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s ease;margin-bottom:16px}
    .btn-primary{background:linear-gradient(135deg,#166534 0%,#22c55e 100%);color:#fff;box-shadow:0 4px 16px rgba(34,197,94,0.3)}
    .btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(34,197,94,0.4)}
    .btn-secondary{background:#f9fafb;color:#6b7280;border:2px solid #e5e7eb}
    .btn-secondary:hover{background:#f3f4f6;transform:translateY(-1px)}
    .links{display:flex;justify-content:space-between;margin-top:24px;padding-top:20px;border-top:1px solid #f3f4f6}
    .links a{color:#22c55e;text-decoration:none;font-size:14px;font-weight:600}
    .links a:hover{color:#166534}
    .footer{margin-top:24px;text-align:center;font-size:12px;color:#9ca3af}
    .footer a{color:#22c55e;text-decoration:none}
    .error{background:#fef2f2;color:#dc2626;padding:16px;border-radius:12px;margin-bottom:24px;font-size:14px;border:1px solid #fecaca;display:flex;align-items:center;gap:8px}
    @media (max-width:768px){.container{flex-direction:column;max-width:400px;min-height:auto}.left{padding:40px 30px;order:1}.right{padding:40px 30px;order:2}.features{display:none}.brand{font-size:28px}.form-title{font-size:24px}}
  </style>
</head>
<body>
  <div class="container">
    <div class="left">
      <div class="logo">
        <img src="logo/logo.png" alt="RwandaGo Logo">
      </div>
      <h1 class="brand">RwandaGo</h1>
      <p class="tagline">Land of a Thousand Hills</p>
      <div class="features">
        <div class="feature">
          <i class="fas fa-shield-check"></i>
          <div class="feature-text">
            <h4>Safe & Secure</h4>
            <p>Your data is protected</p>
          </div>
        </div>
        <div class="feature">
          <i class="fas fa-mountain"></i>
          <div class="feature-text">
            <h4>Amazing Destinations</h4>
            <p>Explore Rwanda's beauty</p>
          </div>
        </div>
        <div class="feature">
          <i class="fas fa-star"></i>
          <div class="feature-text">
            <h4>Best Experience</h4>
            <p>Trusted by travelers</p>
          </div>
        </div>
      </div>
    </div>
    
    <div class="right">
      <div class="form-header">
        <h2 class="form-title">Welcome Back</h2>
        <p class="form-subtitle">Sign in to your account</p>
      </div>
      
      <?php if(isset($error)){ ?>
        <div class="error">
          <i class="fas fa-exclamation-circle"></i>
          <?php echo $error; ?>
        </div>
      <?php } ?>
      
      <form method="post">
        <div class="form-group">
          <label class="label">Email Address</label>
          <div class="input-wrapper">
            <input type="email" class="input" name="email" placeholder="Enter your email" required>
            <i class="fas fa-envelope input-icon"></i>
          </div>
        </div>
        
        <div class="form-group">
          <label class="label">Password</label>
          <div class="input-wrapper">
            <input type="password" class="input" name="password" placeholder="Enter your password" required>
            <i class="fas fa-lock input-icon"></i>
          </div>
        </div>
        
        <button type="submit" name="signin" class="btn btn-primary">
          <i class="fas fa-sign-in-alt" style="margin-right:8px"></i>
          Sign In
        </button>
      </form>
      
      <div class="links">
        <a href="forgot-password.php">
          <i class="fas fa-key" style="margin-right:4px"></i>
          Forgot Password?
        </a>
        <a href="register.php">
          <i class="fas fa-user-plus" style="margin-right:4px"></i>
          Create Account
        </a>
      </div>
      
      <div style="text-align:center;margin-top:24px">
        <a href="index.php" style="color:#6b7280;text-decoration:none;font-size:14px;display:inline-flex;align-items:center;gap:6px">
          <i class="fas fa-arrow-left"></i>
          Back to Home
        </a>
      </div>
      
      <div class="footer">
        By signing in you agree to our <a href="page.php?type=terms">Terms</a> and <a href="page.php?type=privacy">Privacy Policy</a>
      </div>
    </div>
  </div>
</body>
</html>
