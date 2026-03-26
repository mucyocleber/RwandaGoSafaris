<?php
if(isset($_POST['act'])){
  header('Content-Type: application/json');
  $dbh = new PDO("mysql:host=localhost;dbname=tms","root","");
  $act=$_POST['act'];
  
  if($act=='add'){
    $sql="INSERT INTO tblfeedback (name,email,rating,experience_type,message) VALUES (?,?,?,?,?)";
    $q=$dbh->prepare($sql);
    $q->execute([$_POST['name'],$_POST['email'],$_POST['rating'],$_POST['type'],$_POST['msg']]);
    exit(json_encode(['ok'=>1]));
  }
  
  if($act=='like'){
    try{
      $sql="INSERT INTO tblfeedback_likes (feedback_id,user_ip) VALUES (?,?)";
      $q=$dbh->prepare($sql);
      $q->execute([$_POST['id'],$_SERVER['REMOTE_ADDR']]);
      $sql="UPDATE tblfeedback SET likes=likes+1 WHERE id=?";
      $q=$dbh->prepare($sql);
      $q->execute([$_POST['id']]);
      exit(json_encode(['ok'=>1]));
    }catch(Exception $e){
      exit(json_encode(['ok'=>0,'msg'=>'Already liked']));
    }
  }
  
  if($act=='reply'){
    $sql="INSERT INTO tblfeedback_replies (feedback_id,name,reply) VALUES (?,?,?)";
    $q=$dbh->prepare($sql);
    $q->execute([$_POST['fid'],$_POST['name'],$_POST['txt']]);
    exit(json_encode(['ok'=>1]));
  }
  
  exit(json_encode(['ok'=>0]));
}

if(isset($_GET['act'])){
  header('Content-Type: application/json');
  $dbh = new PDO("mysql:host=localhost;dbname=tms","root","");
  $act=$_GET['act'];
  
  if($act=='get'){
    $sql="SELECT f.*,(SELECT COUNT(*) FROM tblfeedback_replies WHERE feedback_id=f.id) as replies FROM tblfeedback f ORDER BY created_at DESC";
    $q=$dbh->prepare($sql);
    $q->execute();
    exit(json_encode($q->fetchAll(PDO::FETCH_ASSOC)));
  }
  
  if($act=='getreplies'){
    $sql="SELECT * FROM tblfeedback_replies WHERE feedback_id=? ORDER BY created_at ASC";
    $q=$dbh->prepare($sql);
    $q->execute([$_GET['id']]);
    exit(json_encode($q->fetchAll(PDO::FETCH_ASSOC)));
  }
  
  exit(json_encode([]));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Customer Feedback - RwandaGo</title>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet"/>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#0a4a0a;color:#fff;padding:20px}
.wrap{max-width:1100px;margin:0 auto}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px}
.top h1{font-size:28px;color:#22c55e}
.back{padding:10px 20px;background:#22c55e;color:#fff;text-decoration:none;border-radius:8px;font-weight:600}
.back:hover{background:#16a34a}
.box{background:rgba(255,255,255,0.1);border-radius:16px;padding:25px;margin-bottom:20px;backdrop-filter:blur(10px)}
.row{margin-bottom:15px}
label{display:block;margin-bottom:5px;font-weight:600;font-size:14px}
input,textarea,select{width:100%;padding:12px;border:2px solid rgba(255,255,255,0.2);border-radius:8px;background:rgba(255,255,255,0.05);color:#fff;font-size:14px}
input:focus,textarea:focus,select:focus{outline:none;border-color:#22c55e}
select option{background:#0a4a0a}
.stars{display:flex;gap:5px;margin-top:5px}
.stars i{font-size:28px;color:#666;cursor:pointer}
.stars i.on{color:#fbbf24}
.btn{width:100%;padding:14px;background:#22c55e;color:#fff;border:none;border-radius:8px;font-size:16px;font-weight:700;cursor:pointer}
.btn:hover{background:#16a34a}
.post{background:rgba(255,255,255,0.08);border-radius:12px;padding:18px;margin-bottom:15px}
.post .head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.post .name{font-weight:700;color:#22c55e;font-size:15px}
.post .date{font-size:12px;color:#999}
.post .tag{display:inline-block;padding:3px 10px;background:#22c55e;border-radius:12px;font-size:11px;margin-bottom:8px}
.post .rate{color:#fbbf24;margin-bottom:8px}
.post .txt{line-height:1.6;margin-bottom:12px}
.acts{display:flex;gap:10px}
.acts button{padding:6px 14px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:6px;color:#fff;cursor:pointer;font-size:13px}
.acts button:hover{background:rgba(255,255,255,0.2)}
.rform{display:none;margin-top:12px;padding:15px;background:rgba(34,197,94,0.1);border-radius:8px}
.rform.show{display:block}
.rform input,.rform textarea{margin-bottom:8px}
.rform button{width:auto;padding:8px 16px}
.rlist{margin-top:12px;padding-left:20px;border-left:2px solid #22c55e}
.ritem{background:rgba(255,255,255,0.05);padding:12px;border-radius:8px;margin-bottom:8px}
.ritem .name{font-weight:600;color:#10b981;font-size:13px}
.ritem .date{font-size:11px;color:#999;margin-bottom:5px}
.ritem .txt{font-size:13px}
.empty{text-align:center;padding:50px;color:#999}
</style>
</head>
<body>
<div class="wrap">
<div class="top">
<h1><i class="fas fa-star"></i> Customer Reviews</h1>
<a href="index.php" class="back"><i class="fas fa-home"></i> Home</a>
</div>
<div class="box">
<h2 style="margin-bottom:20px;font-size:20px"><i class="fas fa-edit"></i> Write Your Review</h2>
<form id="form">
<div class="row">
<label>Name</label>
<input id="name" placeholder="Your name" required>
</div>
<div class="row">
<label>Email</label>
<input id="email" type="email" placeholder="your@email.com" required>
</div>
<div class="row">
<label>Rating</label>
<div class="stars" id="stars">
<i class="fas fa-star on" data-val="1"></i>
<i class="fas fa-star on" data-val="2"></i>
<i class="fas fa-star on" data-val="3"></i>
<i class="fas fa-star on" data-val="4"></i>
<i class="fas fa-star on" data-val="5"></i>
</div>
<input type="hidden" id="rating" value="5">
</div>
<div class="row">
<label>Experience</label>
<select id="type">
<option value="">Choose...</option>
<option value="Safari">Safari & Wildlife</option>
<option value="Hotel">Hotel Stay</option>
<option value="Car">Car Rental</option>
<option value="Tour">Tour Package</option>
<option value="Culture">Cultural</option>
<option value="Adventure">Adventure</option>
<option value="Other">Other</option>
</select>
</div>
<div class="row">
<label>Review</label>
<textarea id="msg" rows="4" placeholder="Share your experience..." required></textarea>
</div>
<button type="submit" class="btn"><i class="fas fa-paper-plane"></i> Submit Review</button>
</form>
</div>
<div class="box">
<h2 style="margin-bottom:20px;font-size:20px"><i class="fas fa-comments"></i> All Reviews</h2>
<div id="list"></div>
</div>
</div>
<script>
const stars=document.querySelectorAll('#stars i');
stars.forEach(s=>{
  s.onclick=()=>{
    const v=s.dataset.val;
    document.getElementById('rating').value=v;
    stars.forEach((x,i)=>x.classList.toggle('on',i<v));
  };
});

document.getElementById('form').onsubmit=e=>{
  e.preventDefault();
  const fd=new FormData();
  fd.append('act','add');
  fd.append('name',document.getElementById('name').value);
  fd.append('email',document.getElementById('email').value);
  fd.append('rating',document.getElementById('rating').value);
  fd.append('type',document.getElementById('type').value);
  fd.append('msg',document.getElementById('msg').value);
  fetch('api/feedback.php',{method:'POST',body:fd})
  .then(r=>r.json())
  .then(d=>{
    if(d.ok){
      alert('✅ Review submitted!');
      document.getElementById('form').reset();
      document.getElementById('rating').value='5';
      stars.forEach((s,i)=>s.classList.toggle('on',i<5));
      load();
    }
  })
  .catch(err=>alert('Error: '+err));
};

function load(){
  console.log('Loading reviews...');
  fetch('api/feedback.php?act=get')
  .then(r=>{
    console.log('Response:',r);
    return r.json();
  })
  .then(data=>{
    console.log('Data:',data);
    const list=document.getElementById('list');
    if(data.length>0){
      list.innerHTML=data.map(i=>{
        const st='<i class="fas fa-star"></i>'.repeat(i.rating);
        return `<div class="post">
          <div class="head">
            <div>
              <div class="name"><i class="fas fa-user"></i> ${i.name}</div>
              <div class="date">${ago(i.created_at)}</div>
            </div>
          </div>
          ${i.experience_type?'<span class="tag">'+i.experience_type+'</span>':''}
          <div class="rate">${st}</div>
          <div class="txt">${i.message}</div>
          <div class="acts">
            <button onclick="like(${i.id})"><i class="fas fa-heart"></i> ${i.likes}</button>
            <button onclick="showReply(${i.id})"><i class="fas fa-reply"></i> Reply (${i.replies})</button>
          </div>
          <div class="rform" id="rf${i.id}">
            <input id="rn${i.id}" placeholder="Name">
            <textarea id="rt${i.id}" rows="2" placeholder="Reply..."></textarea>
            <button class="btn" onclick="addReply(${i.id})">Send</button>
          </div>
          <div class="rlist" id="rl${i.id}"></div>
        </div>`;
      }).join('');
    }else{
      list.innerHTML='<div class="empty">No reviews yet</div>';
    }
  })
  .catch(err=>{
    console.error('Error:',err);
    document.getElementById('list').innerHTML='<div class="empty">Error loading reviews</div>';
  });
}

function like(id){
  const fd=new FormData();
  fd.append('act','like');
  fd.append('id',id);
  fetch('api/feedback.php',{method:'POST',body:fd})
  .then(r=>r.json())
  .then(d=>{
    if(d.ok)load();
    else alert(d.msg);
  });
}

function showReply(id){
  const f=document.getElementById('rf'+id);
  if(f.classList.contains('show')){
    f.classList.remove('show');
  }else{
    f.classList.add('show');
    loadReplies(id);
  }
}

function addReply(id){
  const name=document.getElementById('rn'+id).value;
  const txt=document.getElementById('rt'+id).value;
  if(!name||!txt){alert('Fill all fields');return;}
  const fd=new FormData();
  fd.append('act','reply');
  fd.append('fid',id);
  fd.append('name',name);
  fd.append('txt',txt);
  fetch('api/feedback.php',{method:'POST',body:fd})
  .then(r=>r.json())
  .then(d=>{
    if(d.ok){
      document.getElementById('rn'+id).value='';
      document.getElementById('rt'+id).value='';
      loadReplies(id);
      load();
    }
  });
}

function loadReplies(id){
  fetch('api/feedback.php?act=getreplies&id='+id)
  .then(r=>r.json())
  .then(data=>{
    const c=document.getElementById('rl'+id);
    if(data.length>0){
      c.innerHTML=data.map(r=>`<div class="ritem"><div class="name">${r.name}</div><div class="date">${ago(r.created_at)}</div><div class="txt">${r.reply}</div></div>`).join('');
    }else{
      c.innerHTML='';
    }
  });
}

function ago(d){
  const s=Math.floor((new Date()-new Date(d))/1000);
  if(s<60)return 'Just now';
  const m=Math.floor(s/60);
  if(m<60)return m+' min ago';
  const h=Math.floor(m/60);
  if(h<24)return h+' hr ago';
  return Math.floor(h/24)+' days ago';
}

load();
</script>
</body>
</html>
