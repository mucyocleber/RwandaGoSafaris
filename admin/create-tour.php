<?php
session_start();
error_reporting(0);
include('includes/config.php');

$error = '';
$msg = '';
if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

if(isset($_POST['submit'])) {
    $tourname = $_POST['tourname'];
    $tourlocation = $_POST['tourlocation'];
    $tourdescription = $_POST['tourdescription'];
    $tourprice = $_POST['tourprice'];
    $tourduration = $_POST['tourduration'];
    $sortorder = $_POST['sortorder'];
    
    $sql = "INSERT INTO tbltours(TourName, TourLocation, TourDescription, TourPrice, TourDuration, SortOrder) VALUES(:tourname, :tourlocation, :tourdescription, :tourprice, :tourduration, :sortorder)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':tourname', $tourname, PDO::PARAM_STR);
    $query->bindParam(':tourlocation', $tourlocation, PDO::PARAM_STR);
    $query->bindParam(':tourdescription', $tourdescription, PDO::PARAM_STR);
    $query->bindParam(':tourprice', $tourprice, PDO::PARAM_STR);
    $query->bindParam(':tourduration', $tourduration, PDO::PARAM_STR);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    
    if($lastInsertId) {
        $msg = "Tour created successfully";
    } else {
        $error = "Something went wrong. Please try again";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Tour</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-2.1.4.min.js"></script>
<script src="nicEdit.js" type="text/javascript"></script>
<style>
.form-container { background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 30px; }
.form-group label { font-weight: 600; color: #333; }
</style>
</head> 
<body>
<div class="page-container">
<div class="left-content">
<div class="mother-grid-inner">
<?php include('includes/header.php');?>
<div class="clearfix"> </div>	
</div>

<ol class="breadcrumb">
<li class="breadcrumb-item"><a href="dashboard.php">Home</a><i class="fa fa-angle-right"></i><a href="manage-tours.php">Manage Tours</a><i class="fa fa-angle-right"></i>Create Tour</li>
</ol>

<div class="grid-form">
<div class="grid-form1">
<h3>Create New Tour</h3>

<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

<div class="form-container">
<form class="form-horizontal" method="post">

<div class="form-group">
<label class="col-md-2 control-label">Tour Name</label>
<div class="col-md-8">
<input type="text" class="form-control" name="tourname" placeholder="Enter tour name" required>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Tour Location</label>
<div class="col-md-8">
<input type="text" class="form-control" name="tourlocation" placeholder="Tour location" required>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Tour Price ($)</label>
<div class="col-md-8">
<input type="number" step="0.01" class="form-control" name="tourprice" placeholder="0.00" required>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Tour Duration</label>
<div class="col-md-8">
<select class="form-control" name="tourduration" required>
<option value="">Select Duration</option>
<option value="Half Day">Half Day</option>
<option value="Full Day">Full Day</option>
<option value="2 Days">2 Days</option>
<option value="3 Days">3 Days</option>
<option value="1 Week">1 Week</option>
<option value="2 Weeks">2 Weeks</option>
<option value="Custom">Custom</option>
</select>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Tour Description</label>
<div class="col-md-8">
<textarea class="form-control" name="tourdescription" id="tourdescription" rows="8" placeholder="Detailed tour description" required></textarea>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Sort Order</label>
<div class="col-md-8">
<input type="number" class="form-control" name="sortorder" value="0" placeholder="Display order (0 = first)">
</div>
</div>

<div class="form-group">
<div class="col-md-8 col-md-offset-2">
<input type="submit" name="submit" value="Create Tour" class="btn btn-success btn-lg" />
<a href="manage-tours.php" class="btn btn-default btn-lg">Cancel</a>
</div>
</div>

</form>
</div>
</div>
</div>

<?php include('includes/footer.php');?>
</div>
</div>

<?php include('includes/sidebarmenu.php');?>
<div class="clearfix"></div>		
</div>

<script>
var toggle = true;
$(".sidebar-icon").click(function() {                
  if (toggle) {
    $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
    $("#menu span").css({"position":"absolute"});
  } else {
    $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
    setTimeout(function() {
      $("#menu span").css({"position":"relative"});
    }, 400);
  }				
  toggle = !toggle;
});

bkLib.onDomLoaded(function() {
    new nicEditor({fullPanel : true}).panelInstance('tourdescription');
});
</script>

<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>