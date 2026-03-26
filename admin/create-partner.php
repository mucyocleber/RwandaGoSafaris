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
    $partnername = $_POST['partnername'];
    $partnertype = $_POST['partnertype'];
    $website = $_POST['website'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $contactemail = $_POST['contactemail'];
    $contactperson = $_POST['contactperson'];
    $sortorder = $_POST['sortorder'];
    
    $logopath = '';
    if(!empty($_FILES["partnerlogo"]["name"])) {
        $logo = $_FILES["partnerlogo"]["name"];
        $extension = substr($logo, strlen($logo)-4, strlen($logo));
        $allowed_extensions = array(".jpg","jpeg",".png",".gif");
        if(!in_array($extension, $allowed_extensions)) {
            echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
        } else {
            $imgnewfile = md5($logo).time().$extension;
            move_uploaded_file($_FILES["partnerlogo"]["tmp_name"], "partnerlogos/".$imgnewfile);
            $logopath = $imgnewfile;
        }
    }
    
    $sql = "INSERT INTO tblpartners(PartnerName, PartnerType, LogoPath, Website, Phone, Address, ContactEmail, ContactPerson, SortOrder) VALUES(:partnername, :partnertype, :logopath, :website, :phone, :address, :contactemail, :contactperson, :sortorder)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':partnername', $partnername, PDO::PARAM_STR);
    $query->bindParam(':partnertype', $partnertype, PDO::PARAM_STR);
    $query->bindParam(':logopath', $logopath, PDO::PARAM_STR);
    $query->bindParam(':website', $website, PDO::PARAM_STR);
    $query->bindParam(':phone', $phone, PDO::PARAM_STR);
    $query->bindParam(':address', $address, PDO::PARAM_STR);
    $query->bindParam(':contactemail', $contactemail, PDO::PARAM_STR);
    $query->bindParam(':contactperson', $contactperson, PDO::PARAM_STR);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    
    if($lastInsertId) {
        $msg = "Partner created successfully";
    } else {
        $error = "Something went wrong. Please try again";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Partner</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-2.1.4.min.js"></script>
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
<li class="breadcrumb-item"><a href="dashboard.php">Home</a><i class="fa fa-angle-right"></i><a href="manage-partners.php">Manage Partners</a><i class="fa fa-angle-right"></i>Create Partner</li>
</ol>

<div class="grid-form">
<div class="grid-form1">
<h3>Create New Partner</h3>

<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>

<div class="form-container">
<form class="form-horizontal" method="post" enctype="multipart/form-data">

<div class="form-group">
<label class="col-md-2 control-label">Partner Name</label>
<div class="col-md-8">
<input type="text" class="form-control" name="partnername" placeholder="Enter partner name" required>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Partner Type</label>
<div class="col-md-8">
<select class="form-control" name="partnertype">
<option value="">Select Partner Type</option>
<option value="Hotel">Hotel</option>
<option value="Restaurant">Restaurant</option>
<option value="Transport">Transport</option>
<option value="Tour Operator">Tour Operator</option>
<option value="Government">Government</option>
<option value="National Park">National Park</option>
<option value="Cultural Site">Cultural Site</option>
<option value="Service Provider">Service Provider</option>
</select>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Website</label>
<div class="col-md-8">
<input type="url" class="form-control" name="website" placeholder="https://example.com">
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Phone</label>
<div class="col-md-8">
<input type="text" class="form-control" name="phone" placeholder="+250788123456">
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Address</label>
<div class="col-md-8">
<textarea class="form-control" name="address" rows="3" placeholder="Partner address"></textarea>
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Contact Email</label>
<div class="col-md-8">
<input type="email" class="form-control" name="contactemail" placeholder="contact@partner.com">
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Contact Person</label>
<div class="col-md-8">
<input type="text" class="form-control" name="contactperson" placeholder="Contact person name">
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Sort Order</label>
<div class="col-md-8">
<input type="number" class="form-control" name="sortorder" value="0" placeholder="Display order (0 = first)">
</div>
</div>

<div class="form-group">
<label class="col-md-2 control-label">Partner Logo</label>
<div class="col-md-8">
<input type="file" name="partnerlogo" accept="image/*">
<small class="help-block">Upload partner logo (JPG, PNG, GIF)</small>
</div>
</div>

<div class="form-group">
<div class="col-md-8 col-md-offset-2">
<input type="submit" name="submit" value="Create Partner" class="btn btn-success btn-lg" />
<a href="manage-partners.php" class="btn btn-default btn-lg">Cancel</a>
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
</script>

<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>