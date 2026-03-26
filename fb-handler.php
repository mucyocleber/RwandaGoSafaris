<?php
header('Content-Type: application/json');
error_reporting(0);
$dbh = new PDO("mysql:host=localhost;dbname=tms","root","");
$act=$_POST['act']??$_GET['act']??'';

if($act=='add'){
  $sql="INSERT INTO tblfeedback (name,email,rating,experience_type,message) VALUES (?,?,?,?,?)";
  $q=$dbh->prepare($sql);
  $q->execute([$_POST['name'],$_POST['email'],$_POST['rating'],$_POST['type'],$_POST['msg']]);
  die(json_encode(['ok'=>1]));
}

if($act=='get'){
  $sql="SELECT f.*,(SELECT COUNT(*) FROM tblfeedback_replies WHERE feedback_id=f.id) as replies FROM tblfeedback f ORDER BY created_at DESC";
  $q=$dbh->prepare($sql);
  $q->execute();
  die(json_encode($q->fetchAll(PDO::FETCH_ASSOC)));
}

if($act=='like'){
  try{
    $sql="INSERT INTO tblfeedback_likes (feedback_id,user_ip) VALUES (?,?)";
    $q=$dbh->prepare($sql);
    $q->execute([$_POST['id'],$_SERVER['REMOTE_ADDR']]);
    $sql="UPDATE tblfeedback SET likes=likes+1 WHERE id=?";
    $q=$dbh->prepare($sql);
    $q->execute([$_POST['id']]);
    die(json_encode(['ok'=>1]));
  }catch(Exception $e){
    die(json_encode(['ok'=>0,'msg'=>'Already liked']));
  }
}

if($act=='reply'){
  $sql="INSERT INTO tblfeedback_replies (feedback_id,name,reply) VALUES (?,?,?)";
  $q=$dbh->prepare($sql);
  $q->execute([$_POST['fid'],$_POST['name'],$_POST['txt']]);
  die(json_encode(['ok'=>1]));
}

if($act=='getreplies'){
  $sql="SELECT * FROM tblfeedback_replies WHERE feedback_id=? ORDER BY created_at ASC";
  $q=$dbh->prepare($sql);
  $q->execute([$_GET['id']]);
  die(json_encode($q->fetchAll(PDO::FETCH_ASSOC)));
}

die(json_encode(['ok'=>0,'msg'=>'No action']));
?>
