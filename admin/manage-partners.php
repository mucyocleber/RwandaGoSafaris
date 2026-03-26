<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

if(isset($_REQUEST['del'])) {
    $delid=intval($_GET['del']);
    $sql = "DELETE FROM tblpartners WHERE id=:delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid',$delid,PDO::PARAM_STR);
    $query->execute();
    $msg="Partner deleted successfully";
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Partners</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<script src="js/jquery-2.1.4.min.js"></script>
<style>
.table-responsive { background: #fff; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.table th { background: #f8f9fa; font-weight: 600; border-top: none; }
.partner-logo { width: 50px; height: 50px; object-fit: contain; border-radius: 4px; border: 1px solid #ddd; }
.btn-group .btn { margin-right: 4px; }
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
<li class="breadcrumb-item"><a href="dashboard.php">Home</a><i class="fa fa-angle-right"></i>Manage Partners</li>
</ol>

<div class="agile-grids">	
<div class="agile-tables">
<div class="w3l-table-info">
<h2>Manage Partners</h2>
<div class="table-responsive">
<?php if(isset($error) && $error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
else if(isset($msg) && $msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>
<style>
.errorWrap{padding:10px;margin:0 0 20px 0;background:#fff;border-left:4px solid #dd3d36;box-shadow:0 1px 1px 0 rgba(0,0,0,.1)}
.succWrap{padding:10px;margin:0 0 20px 0;background:#fff;border-left:4px solid #5cb85c;box-shadow:0 1px 1px 0 rgba(0,0,0,.1)}
</style>

<div class="d-flex justify-content-between align-items-center mb-3" style="padding: 15px;">
    <div>
        <a href="create-partner.php" class="btn btn-success btn-sm">
            <i class="fa fa-plus"></i> Add New Partner
        </a>
    </div>
    <div>
        <input type="text" id="searchInput" class="form-control" placeholder="Search partners..." style="width: 250px;">
    </div>
</div>

<table class="table table-striped" id="partnersTable">
<thead>
<tr>
<th>#</th>
<th>Logo</th>
<th>Partner Name</th>
<th>Type</th>
<th>Contact</th>
<th>Website</th>
<th>Registered</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php 
$sql = "SELECT * FROM tblpartners ORDER BY SortOrder ASC, RegistrationDate DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
    foreach($results as $result) { 
        $partnerLogo = !empty($result->LogoPath) ? 'partnerlogos/'.htmlentities($result->LogoPath) : '../images/placeholder.svg';
?>
<tr>
<td><?php echo htmlentities($cnt);?></td>
<td>
    <img src="<?php echo $partnerLogo; ?>" alt="Partner Logo" class="partner-logo" onerror="this.src='../images/placeholder.svg'">
</td>
<td>
    <strong><?php echo htmlentities($result->PartnerName);?></strong>
    <?php if(!empty($result->ContactPerson)) { ?>
        <br><small class="text-muted">Contact: <?php echo htmlentities($result->ContactPerson); ?></small>
    <?php } ?>
</td>
<td><?php echo htmlentities($result->PartnerType);?></td>
<td>
    <?php if(!empty($result->Phone)) { ?>
        <i class="fa fa-phone"></i> <?php echo htmlentities($result->Phone); ?><br>
    <?php } ?>
    <?php if(!empty($result->ContactEmail)) { ?>
        <i class="fa fa-envelope"></i> <?php echo htmlentities($result->ContactEmail); ?>
    <?php } ?>
</td>
<td>
    <?php if(!empty($result->Website)) { ?>
        <a href="<?php echo htmlentities($result->Website); ?>" target="_blank" class="btn btn-xs btn-info">
            <i class="fa fa-external-link"></i> Visit
        </a>
    <?php } else { ?>
        <span class="text-muted">No website</span>
    <?php } ?>
</td>
<td><?php echo htmlentities(date('M j, Y', strtotime($result->RegistrationDate)));?></td>
<td>
    <div class="btn-group">
        <a href="update-partner.php?pid=<?php echo $result->id;?>" class="btn btn-primary btn-xs" title="Edit">
            <i class="fa fa-edit"></i>
        </a>
        <a href="manage-partners.php?del=<?php echo $result->id;?>" 
           onclick="return confirm('Do you want to delete this partner?');" 
           class="btn btn-danger btn-xs" title="Delete">
            <i class="fa fa-trash"></i>
        </a>
    </div>
</td>
</tr>
<?php $cnt++; } } ?>
</tbody>
</table>
</div>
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

// Search functionality
$(document).ready(function(){
    $("#searchInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#partnersTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>

<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>