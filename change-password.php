<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
	{	
header('location:index.php');
}
else{
if(isset($_POST['submit5']))
	{
$password=md5($_POST['password']);
$newpassword=md5($_POST['newpassword']);
$email=$_SESSION['login'];
	$sql ="SELECT Password FROM tblusers WHERE EmailId=:email and Password=:password";
$query= $dbh -> prepare($sql);
$query-> bindParam(':email', $email, PDO::PARAM_STR);
$query-> bindParam(':password', $password, PDO::PARAM_STR);
$query-> execute();
$results = $query -> fetchAll(PDO::FETCH_OBJ);
if($query -> rowCount() > 0)
{
$con="update tblusers set Password=:newpassword where EmailId=:email";
$chngpwd1 = $dbh->prepare($con);
$chngpwd1-> bindParam(':email', $email, PDO::PARAM_STR);
$chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
$chngpwd1->execute();
$msg="Your Password succesfully changed";
}
else {
$error="Your current password is wrong";	
}
}

?>
<!DOCTYPE HTML>
<html>
<head>
<title>TMS | Change Password</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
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
<script> new WOW().init(); </script>
<script type="text/javascript">
function valid(){
  if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value){
    alert("New Password and Confirm Password do not match.");
    document.chngpwd.confirmpassword.focus();
    return false;
  }
  return true;
}
</script>
<style>
:root{
  --brand:#1A3A2F; /* deep green */
  --accent:#E2B04C; /* gold */
  --bg:#f5f6f8; /* page background */
  --card:#ffffff; /* card background */
  --text:#0f172a; /* text color */
  --muted:#64748b; /* muted text */
  --border:#e5e7eb; /* borders */
}
body{ background: var(--bg); }

/* Premium banner */
.banner-1{
  background: linear-gradient(135deg, rgba(26,58,47,0.9), rgba(26,58,47,0.75)), url('images/banner.jpg') center/cover no-repeat;
  padding: 60px 0; color:#fff;
}
.banner-1 h1{ font-weight:700; letter-spacing:.5px; }

/* Section spacing */
.section{ padding: 50px 0; }

/* Card */
.card-modern{ background:var(--card); border:1px solid var(--border); border-radius:16px; box-shadow:0 10px 25px rgba(2,8,20,.06); overflow:hidden; }
.card-modern .card-header{ background: linear-gradient(135deg, #1A3A2F, #234f3f); color:#fff; padding:18px 24px; font-weight:600; letter-spacing:.3px; }
.card-modern .card-body{ padding:24px; }

/* Alerts */
.errorWrap, .succWrap{border-left-width:5px; border-radius:10px; padding:12px 14px; margin-bottom:16px; background:#fff;}
.errorWrap{border-left-color:#e74c3c;}
.succWrap{border-left-color:#2ecc71;}

/* Labels + inputs */
.form-label{font-weight:600; color:var(--text);} 
.help-text{color:var(--muted); font-size:13px;}

/* Button */
.btn-premium{ background: linear-gradient(135deg, var(--accent), #f1c86b); color:#1a1a1a; border:none; padding:10px 18px; border-radius:10px; font-weight:600; transition: all .2s ease; }
.btn-premium:hover{ filter:brightness(.95); transform: translateY(-1px); }
</style>
</head>
<body>
<div class="top-header">
<?php include('includes/header.php');?>
<div class="banner-1 ">
	<div class="container">
		<h1 class="wow zoomIn animated" data-wow-delay=".3s">Change Password</h1>
	</div>
</div>

<div class="section">
	<div class="container wow fadeInUp animated" data-wow-delay=".2s">
		<div class="row justify-content-center">
			<div class="col-sm-12 col-md-10 col-lg-6">
				<div class="card-modern">
					<div class="card-header">Update your password</div>
					<div class="card-body">
						<form name="chngpwd" method="post" onSubmit="return valid();">
							<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error); ?> </div><?php } 
								else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg); ?> </div><?php }?>

							<div class="form-group">
								<label class="form-label" for="currentPassword">Current Password</label>
								<input type="password" name="password" class="form-control" id="currentPassword" placeholder="Current Password" required>
							</div>

							<div class="form-group">
								<label class="form-label" for="newpassword">New Password</label>
								<input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="New Password" required>
								<p class="help-text">Use at least 6 characters including a number and a symbol.</p>
							</div>

							<div class="form-group">
								<label class="form-label" for="confirmpassword">Confirm Password</label>
								<input type="password" class="form-control" name="confirmpassword" id="confirmpassword" placeholder="Confirm Password" required>
							</div>

							<div class="text-right" style="margin-top:16px;">
								<button type="submit" name="submit5" class="btn btn-premium">Change Password</button>
							</div>
						</form>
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