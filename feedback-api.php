<?php
session_start();
include('includes/config.php');
header('Content-Type: application/json');

$dbh->exec("CREATE TABLE IF NOT EXISTS tblfeedback (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), email VARCHAR(100), message TEXT, likes INT DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
$dbh->exec("CREATE TABLE IF NOT EXISTS tblfeedback_replies (id INT AUTO_INCREMENT PRIMARY KEY, feedback_id INT, name VARCHAR(100), reply TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY (feedback_id) REFERENCES tblfeedback(id) ON DELETE CASCADE)");
$dbh->exec("CREATE TABLE IF NOT EXISTS tblfeedback_likes (id INT AUTO_INCREMENT PRIMARY KEY, feedback_id INT, user_ip VARCHAR(45), created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY unique_like (feedback_id, user_ip), FOREIGN KEY (feedback_id) REFERENCES tblfeedback(id) ON DELETE CASCADE)");

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if($action=='add'){
  $sql="INSERT INTO tblfeedback (name,email,message) VALUES (?,?,?)";
  $query=$dbh->prepare($sql);
  $query->execute([$_POST['name'],$_POST['email'],$_POST['message']]);
  echo json_encode(['success'=>true]);
  exit;
}

if($action=='like'){
  $ip=$_SERVER['REMOTE_ADDR'];
  try{
    $sql="INSERT INTO tblfeedback_likes (feedback_id,user_ip) VALUES (?,?)";
    $query=$dbh->prepare($sql);
    $query->execute([$_POST['id'],$ip]);
    $sql="UPDATE tblfeedback SET likes=likes+1 WHERE id=?";
    $query=$dbh->prepare($sql);
    $query->execute([$_POST['id']]);
    echo json_encode(['success'=>true]);
  }catch(PDOException $e){
    echo json_encode(['success'=>false,'message'=>'Already liked']);
  }
  exit;
}

if($action=='reply'){
  $sql="INSERT INTO tblfeedback_replies (feedback_id,name,reply) VALUES (?,?,?)";
  $query=$dbh->prepare($sql);
  $query->execute([$_POST['feedback_id'],$_POST['name'],$_POST['reply']]);
  echo json_encode(['success'=>true]);
  exit;
}

if($action=='get'){
  $sql="SELECT f.*,(SELECT COUNT(*) FROM tblfeedback_replies WHERE feedback_id=f.id) as reply_count FROM tblfeedback f ORDER BY created_at DESC";
  $query=$dbh->prepare($sql);
  $query->execute();
  echo json_encode(['success'=>true,'data'=>$query->fetchAll(PDO::FETCH_ASSOC)]);
  exit;
}

if($action=='replies'){
  $sql="SELECT * FROM tblfeedback_replies WHERE feedback_id=? ORDER BY created_at ASC";
  $query=$dbh->prepare($sql);
  $query->execute([$_GET['id']]);
  echo json_encode(['success'=>true,'data'=>$query->fetchAll(PDO::FETCH_ASSOC)]);
  exit;
}

echo json_encode(['success'=>false,'message'=>'Invalid action']);
?>
