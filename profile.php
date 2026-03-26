<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
	{	
header('location:index.php');
}
else{
if(isset($_POST['submit6']))
	{
$name=$_POST['name'];
$mobileno=$_POST['mobileno'];
$email=$_SESSION['login'];

$sql="update tblusers set FullName=:name,MobileNumber=:mobileno where EmailId=:email";
$query = $dbh->prepare($sql);
$query->bindParam(':name',$name,PDO::PARAM_STR);
$query->bindParam(':mobileno',$mobileno,PDO::PARAM_STR);
$query->bindParam(':email',$email,PDO::PARAM_STR);
$query->execute();
$msg="Profile Updated Successfully";
}

?>
<!DOCTYPE HTML>
<html>
<head>
<title>TMS | My Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Tourism Management System In PHP" />
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href='//fonts.googleapis.com/css?family=Open+Sans:400,700,600' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Roboto+Condensed:400,700,300' rel='stylesheet' type='text/css'>
<link href='//fonts.googleapis.com/css?family=Oswald' rel='stylesheet' type='text/css'>
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-1.12.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<link href="css/animate.css" rel="stylesheet" type="text/css" media="all">
<script src="js/wow.min.js"></script>
<script>
	new WOW().init();
</script>
<style>
:root{
  --brand:#1A3A2F; /* deep green */
  --accent:#E2B04C; /* gold */
  --bg:#f5f6f8;
  --card:#ffffff;
  --text:#0f172a;
  --muted:#64748b;
  --border:#e5e7eb;
}
body{background:var(--bg);} 
/* Premium banner */
.banner-1{
  background: linear-gradient(135deg, rgba(26,58,47,0.9), rgba(26,58,47,0.75)), url('images/banner.jpg') center/cover no-repeat;
  padding: 60px 0;
  color:#fff;
}
.banner-1 h1{font-weight:700; letter-spacing:.5px;}

/* Card */
.card-modern{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:16px;
  box-shadow:0 10px 25px rgba(2,8,20,.06);
  overflow:hidden;
}
.card-modern .card-header{
  background: linear-gradient(135deg, #1A3A2F, #234f3f);
  color:#fff;
  padding:18px 24px;
  font-weight:600;
  letter-spacing:.3px;
}
.card-modern .card-body{padding:24px;}

/* Alerts */
.errorWrap, .succWrap{border-left-width:5px; border-radius:10px; padding:12px 14px; margin-bottom:16px;}
.errorWrap{border-left-color:#e74c3c; background:#fff;}
.succWrap{border-left-color:#2ecc71; background:#fff;}

/* Labels + inputs */
.form-label{font-weight:600; color:var(--text);} 
.help-text{color:var(--muted); font-size:13px;}

/* Button */
.btn-premium{
  background: linear-gradient(135deg, var(--accent), #f1c86b);
  color:#1a1a1a;
  border:none;
  padding:10px 18px;
  border-radius:10px;
  font-weight:600;
  transition: all .2s ease;
}
.btn-premium:hover{filter:brightness(.95); transform: translateY(-1px);} 

/* Meta info */
.meta{ display:flex; gap:24px; flex-wrap:wrap; margin-top:10px; color:var(--muted);} 
.meta .item{min-width:200px;}
.meta .item b{color:var(--text);} 

/* Container spacing */
.section{padding:50px 0;}
</style>
</head>
<body>
<div class="top-header">
<?php include('includes/header.php');?>
<div class="banner-1 ">
	<div class="container">
		<h1 class="wow zoomIn animated" data-wow-delay=".3s">TMS - Tourism Management System</h1>
	</div>
</div>

<div class="section">
	<div class="container wow fadeInUp" data-wow-delay=".2s">
		<div class="row justify-content-center">
			<div class="col-sm-12 col-md-10 col-lg-7">
				<div class="card-modern">
					<div class="card-header">My Profile</div>
					<div class="card-body">
						<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div><?php } 
							else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div><?php }?>

<?php 
$useremail=$_SESSION['login'];
$sql = "SELECT * from tblusers where EmailId=:useremail";
$query = $dbh -> prepare($sql);
$query -> bindParam(':useremail',$useremail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{?>
						<form name="chngpwd" method="post">
							<div class="form-group">
								<label for="name" class="form-label">Name</label>
								<input type="text" name="name" value="<?php echo htmlentities($result->FullName);?>" class="form-control" id="name" required>
							</div>

							<div class="form-group">
								<label for="mobileno" class="form-label">Mobile Number</label>
								<input type="text" class="form-control" name="mobileno" maxlength="10" value="<?php echo htmlentities($result->MobileNumber);?>" id="mobileno" required>
								<p class="help-text">Enter a valid 10-digit number.</p>
							</div>

							<div class="form-group">
								<label for="email" class="form-label">Email</label>
								<input type="email" class="form-control" name="email" value="<?php echo htmlentities($result->EmailId);?>" id="email" readonly>
							</div>

							<div class="meta">
								<div class="item"><b>Last Updated:</b> <?php echo htmlentities($result->UpdationDate);?></div>
								<div class="item"><b>Registered:</b> <?php echo htmlentities($result->RegDate);?></div>
							</div>

							<div class="text-right" style="margin-top:16px;">
								<button type="submit" name="submit6" class="btn btn-premium">Update</button>
							</div>
						</form>
<?php }} ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php include('includes/footer.php');?>
<?php include('includes/signup.php');?>			
<?php include('includes/signin.php');?>			
<?php include('includes/write-us.php');?>
</body>
</html>
<?php } ?>