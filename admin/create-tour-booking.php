<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {
    header('location:index.php');
    exit;
}

$msg = '';
$error = '';

// Load packages and users for selects
try {
    $pkgs = [];
    $stmt = $dbh->prepare("SELECT PackageId, PackageName FROM tbltourpackages ORDER BY PackageName ASC");
    $stmt->execute();
    $pkgs = $stmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {}

try {
    $users = [];
    $ustmt = $dbh->prepare("SELECT EmailId, FullName FROM tblusers ORDER BY FullName ASC");
    $ustmt->execute();
    $users = $ustmt->fetchAll(PDO::FETCH_OBJ);
} catch (PDOException $e) {}

if (isset($_POST['submit'])) {
    $packageId   = isset($_POST['packageid']) ? intval($_POST['packageid']) : 0;
    $userEmail   = trim($_POST['useremail'] ?? '');
    $fromDate    = trim($_POST['fromdate'] ?? '');
    $toDate      = trim($_POST['todate'] ?? '');
    $comment     = trim($_POST['comment'] ?? '');

    // Basic validations
    if ($packageId <= 0 || $userEmail === '' || $fromDate === '' || $toDate === '') {
        $error = 'Package, User Email, From Date and To Date are required.';
    } else {
        // Ensure proper date order
        $fd = strtotime($fromDate);
        $td = strtotime($toDate);
        if ($fd === false || $td === false) {
            $error = 'Invalid date format.';
        } elseif ($fd > $td) {
            $error = 'From Date cannot be after To Date.';
        } else {
            try {
                $sql = "INSERT INTO tblbooking(PackageId, UserEmail, FromDate, ToDate, Comment, status) 
                        VALUES(:pkg, :email, :fd, :td, :cmt, 0)";
                $q = $dbh->prepare($sql);
                $q->bindParam(':pkg', $packageId, PDO::PARAM_INT);
                $q->bindParam(':email', $userEmail, PDO::PARAM_STR);
                $q->bindParam(':fd', $fromDate, PDO::PARAM_STR);
                $q->bindParam(':td', $toDate, PDO::PARAM_STR);
                $q->bindParam(':cmt', $comment, PDO::PARAM_STR);
                if ($q->execute()) {
                    $msg = 'Booking created successfully';
                } else {
                    $error = 'Failed to create booking. Please try again.';
                }
            } catch (PDOException $e) {
                $error = 'Database Error: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Admin Create Tour Booking</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-2.1.4.min.js"></script>
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
<style>
    .form-container { background:#fff; padding:30px; border-radius:8px; box-shadow:0 4px 6px rgba(0,0,0,0.1); margin-top:20px; }
    .form-container h2 { margin-bottom:25px; color:#1A3A2F; }
    .form-group label { font-weight:bold; color:#555; }
</style>
</head> 
<body>
<div class="page-container">
<div class="left-content">
	<div class="mother-grid-inner">
		<?php include('includes/header.php');?>
		<div class="clearfix"></div>
	</div>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="dashboard.php">Home</a> <i class="fa fa-angle-right"></i></li>
		<li class="breadcrumb-item"><a href="manage-tour-bookings.php">Manage Tour Bookings</a> <i class="fa fa-angle-right"></i></li>
		<li class="breadcrumb-item active">Create Tour Booking</li>
	</ol>
	<div class="agile-grids">
		<div class="form-container">
			<h2>Add New Booking</h2>
			<?php if($error){?>
				<div class="alert alert-danger" role="alert"><strong>Error!</strong> <?php echo htmlentities($error);?></div>
			<?php } else if($msg){?>
				<div class="alert alert-success" role="alert"><strong>Success!</strong> <?php echo htmlentities($msg);?></div>
			<?php } ?>
			<form method="post">
				<div class="form-group">
					<label for="packageid">Tour Package</label>
					<select class="form-control" id="packageid" name="packageid" required>
						<option value="">-- Select Package --</option>
						<?php foreach($pkgs as $p){ ?>
							<option value="<?php echo (int)$p->PackageId; ?>"><?php echo htmlentities($p->PackageName); ?></option>
						<?php } ?>
					</select>
				</div>

				<div class="form-group">
					<label for="useremail">User Email</label>
					<select class="form-control" id="useremail" name="useremail" required>
						<option value="">-- Select User (email) --</option>
						<?php foreach($users as $u){ ?>
							<option value="<?php echo htmlspecialchars($u->EmailId, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlentities($u->FullName); ?> (<?php echo htmlentities($u->EmailId); ?>)</option>
						<?php } ?>
					</select>
					<p class="help-block" style="margin:6px 0 0;">If the user is not listed, please create the user first from the front-end or admin users page.</p>
				</div>

				<div class="form-group">
					<label for="fromdate">From Date</label>
					<input type="date" class="form-control" id="fromdate" name="fromdate" required>
				</div>
				<div class="form-group">
					<label for="todate">To Date</label>
					<input type="date" class="form-control" id="todate" name="todate" required>
				</div>
				<div class="form-group">
					<label for="comment">Comment</label>
					<textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Optional notes"></textarea>
				</div>

				<div class="text-right">
					<button type="submit" name="submit" class="btn btn-success"><i class="fa fa-plus"></i> Create Booking</button>
					<a href="manage-tour-bookings.php" class="btn btn-default">Back to Manage</a>
				</div>
			</form>
		</div>
	</div>
	<?php include('includes/footer.php');?>
</div>
</div>
<?php include('includes/sidebarmenu.php');?>
<div class="clearfix"></div>
<script>
var toggle = true;
$(".sidebar-icon").click(function() {                
  if (toggle)
  {
    $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
    $("#menu span").css({"position":"absolute"});
  }
  else
  {
    $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
    setTimeout(function() { $("#menu span").css({"position":"relative"}); }, 400);
  }
  toggle = !toggle;
});
</script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>