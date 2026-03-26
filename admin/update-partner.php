<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
    exit;
}

$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
if ($pid <= 0) {
    header('Location: manage-partners.php');
    exit;
}

$msg = '';
$error = '';

// Fetch current partner details
try {
    $fetch = $dbh->prepare("SELECT * FROM tblpartners WHERE id = :id LIMIT 1");
    $fetch->bindParam(':id', $pid, PDO::PARAM_INT);
    $fetch->execute();
    $partner = $fetch->fetch(PDO::FETCH_ASSOC);
    if (!$partner) {
        $error = 'Partner not found.';
    }
} catch (PDOException $e) {
    $error = 'Database Error: ' . $e->getMessage();
}

if (isset($_POST['update']) && empty($error)) {
    $partnername   = trim($_POST['partnername'] ?? '');
    $partnertype   = trim($_POST['partnertype'] ?? '');
    $contactemail  = trim($_POST['contactemail'] ?? '');
    $contactperson = trim($_POST['contactperson'] ?? '');

    if ($partnername === '' || $partnertype === '' || $contactemail === '' || $contactperson === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($contactemail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } else {
        try {
            // Prevent duplicate email on other records
            $chk = $dbh->prepare("SELECT id FROM tblpartners WHERE ContactEmail = :email AND id <> :id LIMIT 1");
            $chk->bindParam(':email', $contactemail, PDO::PARAM_STR);
            $chk->bindParam(':id', $pid, PDO::PARAM_INT);
            $chk->execute();
            if ($chk->fetch(PDO::FETCH_ASSOC)) {
                $error = 'Another partner with this email already exists.';
            } else {
                $sql = "UPDATE tblpartners 
                        SET PartnerName = :partnername, 
                            PartnerType = :partnertype, 
                            ContactEmail = :contactemail, 
                            ContactPerson = :contactperson 
                        WHERE id = :id";
                $upd = $dbh->prepare($sql);
                $upd->bindParam(':partnername', $partnername, PDO::PARAM_STR);
                $upd->bindParam(':partnertype', $partnertype, PDO::PARAM_STR);
                $upd->bindParam(':contactemail', $contactemail, PDO::PARAM_STR);
                $upd->bindParam(':contactperson', $contactperson, PDO::PARAM_STR);
                $upd->bindParam(':id', $pid, PDO::PARAM_INT);
                if ($upd->execute()) {
                    $msg = 'Partner updated successfully';
                    // Refresh $partner for showing updated values
                    $fetch->execute();
                    $partner = $fetch->fetch(PDO::FETCH_ASSOC);
                } else {
                    $error = 'Failed to update partner. Please try again.';
                }
            }
        } catch (PDOException $e) {
            $error = 'Database Error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Admin Update Partner</title>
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
    .errorWrap { padding:10px; margin:0 0 20px 0; background:#fff; border-left:4px solid #dd3d36; box-shadow:0 1px 1px rgba(0,0,0,.1); }
    .succWrap { padding:10px; margin:0 0 20px 0; background:#fff; border-left:4px solid #5cb85c; box-shadow:0 1px 1px rgba(0,0,0,.1); }
</style>
</head> 
<body>
<div class="page-container">
<div class="left-content">
	<div class="mother-grid-inner">
		<?php include('includes/header.php');?>
	</div>
	<ol class="breadcrumb">
		<li class="breadcrumb-item"><a href="dashboard.php">Home</a> <i class="fa fa-angle-right"></i></li>
		<li class="breadcrumb-item"><a href="manage-partners.php">Manage Partners</a> <i class="fa fa-angle-right"></i></li>
		<li class="breadcrumb-item active">Update Partner</li>
	</ol>
	<div class="agile-grids">
		<div class="form-container">
			<h2>Update Partner</h2>
			<?php if($error){?>
				<div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error);?></div>
			<?php } else if($msg){?>
				<div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg);?></div>
			<?php } ?>
			<?php if($partner){ ?>
			<form method="post">
				<div class="form-group">
					<label for="partnername">Partner Name</label>
					<input type="text" class="form-control" id="partnername" name="partnername" value="<?php echo htmlentities($partner['PartnerName']); ?>" required>
				</div>
				<div class="form-group">
					<label for="partnertype">Partner Type</label>
					<select class="form-control" id="partnertype" name="partnertype" required>
						<option value="">Select Partner Type</option>
						<option value="Tour Operator" <?php if($partner['PartnerType']==='Tour Operator') echo 'selected'; ?>>Tour Operator</option>
						<option value="Hotel" <?php if($partner['PartnerType']==='Hotel') echo 'selected'; ?>>Hotel</option>
						<option value="Car Rental" <?php if($partner['PartnerType']==='Car Rental') echo 'selected'; ?>>Car Rental</option>
					</select>
				</div>
				<div class="form-group">
					<label for="contactemail">Contact Email</label>
					<input type="email" class="form-control" id="contactemail" name="contactemail" value="<?php echo htmlentities($partner['ContactEmail']); ?>" required>
				</div>
				<div class="form-group">
					<label for="contactperson">Contact Person</label>
					<input type="text" class="form-control" id="contactperson" name="contactperson" value="<?php echo htmlentities($partner['ContactPerson']); ?>" required>
				</div>
				<div class="text-right">
					<button type="submit" name="update" class="btn btn-primary"><i class="fa fa-save"></i> Save Changes</button>
					<a href="manage-partners.php" class="btn btn-default">Cancel</a>
				</div>
			</form>
			<?php } ?>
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