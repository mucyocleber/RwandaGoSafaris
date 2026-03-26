<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0)
	{	
header('location:index.php');
}
else{
?>
<!DOCTYPE HTML>
<html>
<head>
<title>TMS | Issue Tickets</title>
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
.section-title{ font-size:26px; font-weight:700; color:var(--text); margin: 0 0 18px; display:flex; align-items:center; gap:10px; }
.section-title:before{ content:""; display:inline-block; width:6px; height:22px; background:var(--accent); border-radius:3px; }

/* Alerts */
.errorWrap, .succWrap{border-left-width:5px; border-radius:10px; padding:12px 14px; margin-bottom:16px; background:#fff;}
.errorWrap{border-left-color:#e74c3c;}
.succWrap{border-left-color:#2ecc71;}

/* Table wrapper card */
.table-card{ background:var(--card); border:1px solid var(--border); border-radius:16px; box-shadow:0 10px 25px rgba(2,8,20,.06); overflow:hidden; }
.table{ margin-bottom:0; }
.table thead th{ background: var(--brand); color:#fff; border-color: rgba(255,255,255,.1); font-weight:600; }
.table tbody tr{ background:#fff; }
.table tbody tr:hover{ background:#f9fafb; }
.table td, .table th{ vertical-align:middle; }
</style>
</head>
<body>
<div class="top-header">
<?php include('includes/header.php');?>
<div class="banner-1 ">
	<div class="container">
		<h1 class="wow zoomIn animated" data-wow-delay=".3s">Issue Tickets</h1>
	</div>
</div>

<div class="section">
	<div class="container wow fadeInUp animated" data-wow-delay=".2s">
		<h3 class="section-title">Your Tickets</h3>
		<form name="tickets" method="post">
			<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
				else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

			<div class="table-card table-responsive">
				<table class="table table-striped">
					<thead>
						<tr class="text-center">
							<th>#</th>
							<th>Ticket Id</th>
							<th>Issue</th>
							<th>Description</th>
							<th>Admin Remark</th>
							<th>Reg Date</th>
							<th>Remark date</th>
						</tr>
					</thead>
					<tbody>
<?php 
$uemail=$_SESSION['login'];
$sql = "SELECT * from tblissues where UserEmail=:uemail";
$query = $dbh->prepare($sql);
$query -> bindParam(':uemail', $uemail, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{?>
						<tr class="text-center">
							<td><?php echo htmlentities($cnt);?></td>
							<td>#TKT-<?php echo htmlentities($result->id);?></td>
							<td><?php echo htmlentities($result->Issue);?></td>
							<td class="text-left" style="max-width:420px;">&nbsp;<?php echo htmlentities($result->Description);?></td>
							<td><?php echo htmlentities($result->AdminRemark);?></td>
							<td><?php echo htmlentities($result->PostingDate);?></td>
							<td><?php echo htmlentities($result->AdminremarkDate);?></td>
						</tr>
<?php $cnt=$cnt+1; }} else { ?>
						<tr>
							<td colspan="7" class="text-center">No tickets found.</td>
						</tr>
<?php } ?>
					</tbody>
				</table>
			</div>
		</form>
	</div>
</div>

<?php include('includes/footer.php');?>
<?php include('includes/signup.php');?>			
<?php include('includes/signin.php');?>			
<?php include('includes/write-us.php');?>
</body>
</html>
<?php } ?>