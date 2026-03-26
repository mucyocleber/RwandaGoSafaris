<?php
session_start();
include('config.php');
header('Content-Type: application/json');

// Handle registration
if(isset($_POST['submit'])){
  $fname = $_POST['fname'];
  $mnumber = $_POST['mobilenumber'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $verification_code = sprintf('%05d', mt_rand(10000, 99999));
  $verification_token = bin2hex(random_bytes(32));
  
  $sql = "INSERT INTO tblusers(FullName,MobileNumber,EmailId,Password,verification_token,verification_code,email_verified) VALUES(:fname,:mnumber,:email,:password,:token,:code,0)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':fname',$fname,PDO::PARAM_STR);
  $query->bindParam(':mnumber',$mnumber,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':password',$password,PDO::PARAM_STR);
  $query->bindParam(':token',$verification_token,PDO::PARAM_STR);
  $query->bindParam(':code',$verification_code,PDO::PARAM_STR);
  $query->execute();
  $last = $dbh->lastInsertId();
  
  if($last){
    $subject = "Your RwandaGo Verification Code";
    $message = "<html><body style='font-family:Arial,sans-serif;line-height:1.6;color:#333'>
    <div style='max-width:600px;margin:0 auto;padding:20px;border:1px solid #ddd;border-radius:10px'>
    <h2 style='color:#10b981;text-align:center'>Welcome to RwandaGo!</h2>
    <p>Hi <strong>$fname</strong>,</p>
    <p>Your verification code is:</p>
    <div style='text-align:center;margin:30px 0'>
    <div style='background:#f8f9fa;border:2px solid #10b981;border-radius:10px;padding:20px;display:inline-block'>
    <span style='font-size:32px;font-weight:bold;color:#10b981;letter-spacing:8px'>$verification_code</span>
    </div>
    </div>
    <p>Enter this code to complete your registration.</p>
    </div></body></html>";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: RwandaGo <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    
    $mail_sent = mail($email, $subject, $message, $headers);
    
    if($mail_sent){
      echo json_encode(['success' => true, 'message' => 'Verification code sent to your email']);
    } else {
      echo json_encode(['success' => false, 'message' => 'Failed to send verification code']);
    }
  } else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
  }
  exit;
}

// Handle verification
if(isset($_POST['verify_code'])){
  $email = $_POST['email'];
  $code = $_POST['code'];
  
  $sql = "SELECT * FROM tblusers WHERE EmailId=:email AND verification_code=:code AND email_verified=0";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':code',$code,PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch(PDO::FETCH_OBJ);
  
  if($result){
    $sql = "UPDATE tblusers SET email_verified=1, verification_code=NULL WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->execute();
    
    $_SESSION['login'] = $email;
    echo json_encode(['success' => true, 'message' => 'Account verified successfully', 'redirect' => 'package-list.php']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Invalid verification code']);
  }
  exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>