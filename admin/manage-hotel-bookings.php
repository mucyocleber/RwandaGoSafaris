<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
} else {
    $msg = '';
    $error = '';

    // Actions: confirm (gated by payment approval), cancel, delete
    if (isset($_GET['confirm'])) {
        $bid = intval($_GET['confirm']);
        try {
            // Only confirm if payment approved
            $chk = $dbh->prepare("SELECT PaymentStatus FROM tblhotelbooking WHERE BookingId = :bid");
            $chk->bindParam(':bid', $bid, PDO::PARAM_INT);
            $chk->execute();
            $ps = (int)$chk->fetchColumn();
            if ($ps === 2) {
                $sql = "UPDATE tblhotelbooking SET BookingStatus = 1 WHERE BookingId = :bid";
                $q = $dbh->prepare($sql);
                $q->bindParam(':bid', $bid, PDO::PARAM_INT);
                $q->execute();
                $msg = 'Booking confirmed successfully';
            } else {
                $error = 'Cannot confirm. Payment is not approved yet.';
            }
        } catch (PDOException $e) { $error = 'Database Error: ' . $e->getMessage(); }
    }

    if (isset($_GET['cancel'])) {
        $bid = intval($_GET['cancel']);
        try {
            $sql = "UPDATE tblhotelbooking SET BookingStatus = 2 WHERE BookingId = :bid";
            $q = $dbh->prepare($sql);
            $q->bindParam(':bid', $bid, PDO::PARAM_INT);
            $q->execute();
            $msg = 'Booking cancelled successfully';
        } catch (PDOException $e) { $error = 'Database Error: ' . $e->getMessage(); }
    }

    if (isset($_GET['del'])) {
        $bid = intval($_GET['del']);
        try {
            $sql = "DELETE FROM tblhotelbooking WHERE BookingId = :bid";
            $q = $dbh->prepare($sql);
            $q->bindParam(':bid', $bid, PDO::PARAM_INT);
            $q->execute();
            $msg = 'Booking deleted successfully';
        } catch (PDOException $e) { $error = 'Database Error: ' . $e->getMessage(); }
    }

    // Payment review workflow actions
    if (isset($_GET['approve_payment'])) {
        $bid = intval($_GET['approve_payment']);
        try {
            $sql = "UPDATE tblhotelbooking SET PaymentStatus = 2, UpdationDate = CURRENT_TIMESTAMP WHERE BookingId = :bid";
            $q = $dbh->prepare($sql);
            $q->bindParam(':bid', $bid, PDO::PARAM_INT);
            $q->execute();
            $msg = 'Payment approved. You may confirm this booking.';
        } catch (PDOException $e) { $error = 'Database Error: ' . $e->getMessage(); }
    }

    if (isset($_GET['reject_payment'])) {
        $bid = intval($_GET['reject_payment']);
        try {
            $sql = "UPDATE tblhotelbooking SET PaymentStatus = 3, UpdationDate = CURRENT_TIMESTAMP WHERE BookingId = :bid";
            $q = $dbh->prepare($sql);
            $q->bindParam(':bid', $bid, PDO::PARAM_INT);
            $q->execute();
            $msg = 'Payment rejected. Awaiting user to resubmit proof.';
        } catch (PDOException $e) { $error = 'Database Error: ' . $e->getMessage(); }
    }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Admin Manage Hotel Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="css/morris.css" type="text/css"/>
<!-- Graph CSS -->
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- jQuery -->
<script src="js/jquery-2.1.4.min.js"></script>
<!-- //jQuery -->
<link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'>
<!-- lined-icons -->
<link rel="stylesheet" href="css/icon-font.min.css" type='text/css' />
<!-- //lined-icons -->
<style>
    .table-responsive { background-color:#fff; border-radius:8px; box-shadow:0 2px 4px rgba(0,0,0,0.1); padding:20px; }
    .table th, .table td { white-space: nowrap; }
    .status-pending { color:#f0ad4e; font-weight:bold; }
    .status-confirmed { color:#5cb85c; font-weight:bold; }
    .status-cancelled { color:#d9534f; font-weight:bold; }
    .badge-pending { background:#fff3cd; color:#8a6d3b; border:1px solid #ffe69c; border-radius:999px; padding: 3px 8px; font-size:11px; }
    .badge-confirmed { background:#d4edda; color:#155724; border:1px solid #b7e1c0; border-radius:999px; padding: 3px 8px; font-size:11px; }
    .badge-cancelled { background:#f8d7da; color:#721c24; border:1px solid #f1b0b7; border-radius:999px; padding: 3px 8px; font-size:11px; }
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
		<li class="breadcrumb-item active">Manage Hotel Bookings</li>
	</ol>
	<div class="agile-grids">
		<div class="agile-tables">
			<div class="w3l-table-info">
				<h2>Hotel Bookings</h2>
				<?php if($error){?><div class="errorWrap"><strong>ERROR</strong>: <?php echo htmlentities($error);?></div><?php } elseif($msg){?><div class="succWrap"><strong>SUCCESS</strong>: <?php echo htmlentities($msg);?></div><?php } ?>
				<div class="table-responsive">
					<table id="table" class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>#</th>
								<th>Booking Id</th>
								<th>User</th>
								<th>Hotel</th>
								<th>From/To</th>
								<th>Guests</th>
								<th>Comment</th>
								<th>Payment</th>
								<th>Status</th>
								<th>Booked On</th>
								<th>Action</th>
							</tr>
						</thead>
						<tbody>
<?php 
try {
    $sql = "SELECT hb.BookingId, hb.UserEmail, hb.HotelId, hb.CheckInDate, hb.CheckOutDate, hb.Guests, hb.BookingStatus, hb.Comment, hb.CreationDate, hb.PaymentStatus,
                   u.FullName, h.HotelName
            FROM tblhotelbooking hb
            LEFT JOIN tblusers u ON hb.UserEmail = u.EmailId
            LEFT JOIN tblhotels h ON hb.HotelId = h.id
            ORDER BY hb.CreationDate DESC";
    $query = $dbh->prepare($sql);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    $cnt = 1;
    if($query->rowCount() > 0) {
        foreach($results as $r) { ?>
            <tr>
                <td><?php echo $cnt; ?></td>
                <td><?php echo htmlentities($r->BookingId); ?></td>
                <td><?php echo htmlentities($r->FullName ? $r->FullName : $r->UserEmail); ?></td>
                <td><?php echo htmlentities($r->HotelName); ?></td>
                <td><?php echo htmlentities($r->CheckInDate); ?> to <?php echo htmlentities($r->CheckOutDate); ?></td>
                <td><?php echo htmlentities($r->Guests); ?></td>
                <td><?php echo htmlentities(mb_strimwidth($r->Comment, 0, 50, '...')); ?></td>
                <td>
                    <?php 
                    $ps = isset($r->PaymentStatus) ? (int)$r->PaymentStatus : 0;
                    if ($ps === 2) echo '<span class="badge-confirmed">Approved</span>';
                    elseif ($ps === 3) echo '<span class="badge-cancelled">Rejected</span>';
                    elseif ($ps === 1) echo '<span class="badge-pending">Submitted</span>';
                    else echo '<span class="badge-pending">Awaiting</span>';
                    
                    ?>
                </td>
                <td>
                    <?php 
                    if($r->BookingStatus == 0) echo '<span class="status-pending">Pending</span>';
                    elseif($r->BookingStatus == 1) echo '<span class="status-confirmed">Confirmed</span>';
                    else echo '<span class="status-cancelled">Cancelled</span>';
                    ?>
                </td>
                <td><?php echo htmlentities($r->CreationDate); ?></td>
                <td>
                    <a href="manage-hotel-bookings.php?approve_payment=<?php echo (int)$r->BookingId; ?>" class="btn btn-success btn-xs" onclick="return confirm('Approve payment?')" title="Approve Payment"><i class="fa fa-check"></i></a>
                    <a href="manage-hotel-bookings.php?reject_payment=<?php echo (int)$r->BookingId; ?>" class="btn btn-warning btn-xs" onclick="return confirm('Reject payment?')" title="Reject Payment"><i class="fa fa-times"></i></a>
                    <a href="manage-hotel-bookings.php?confirm=<?php echo (int)$r->BookingId; ?>" class="btn btn-info btn-xs" onclick="return confirm('Confirm booking? Payment must be approved.')" title="Confirm Booking"><i class="fa fa-thumbs-up"></i></a>
                    <a href="manage-hotel-bookings.php?cancel=<?php echo (int)$r->BookingId; ?>" class="btn btn-default btn-xs" onclick="return confirm('Cancel booking?')" title="Cancel Booking"><i class="fa fa-ban"></i></a>
                    <a href="manage-hotel-bookings.php?del=<?php echo (int)$r->BookingId; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Delete booking?')" title="Delete"><i class="fa fa-trash"></i></a>
                </td>
            </tr>
<?php       $cnt++; }
    }
} catch (PDOException $e) {
    echo '<tr><td colspan="11">Database Error: '.htmlentities($e->getMessage()).'</td></tr>';
}
?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	<div class="inner-block"></div>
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
<?php } ?>