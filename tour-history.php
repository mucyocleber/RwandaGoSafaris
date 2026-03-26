<?php
// Use a conditional check to avoid the "session already active" notice
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);
include('includes/config.php');

// Check if the user is logged in. If not, redirect to the sign-in page.
if (strlen($_SESSION['login']) == 0) {
    echo "<script>alert('Please sign in to view your booking history.');</script>";
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$useremail = $_SESSION['login'];
?>
<!DOCTYPE HTML>
<html>
<head>
<title>TMS | My Booking History</title>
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
<script>
    new WOW().init();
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
.tour-history-container{ padding: 50px 0; }
.page-title{ text-align:center; font-size:34px; font-weight:700; color:var(--brand); margin: 0 0 18px; }
.section-title-booking{ font-size:22px; font-weight:700; color:var(--text); margin: 36px 0 14px; display:flex; align-items:center; gap:10px; }
.section-title-booking:before{ content:""; display:inline-block; width:6px; height:22px; background:var(--accent); border-radius:3px; }

/* Table wrapper card */
.table-card{ background:var(--card); border:1px solid var(--border); border-radius:16px; box-shadow:0 10px 25px rgba(2,8,20,.06); overflow:hidden; }
.table{ margin-bottom:0; }
.table thead th{ background: var(--brand); color:#fff; border-color: rgba(255,255,255,.1); font-weight:600; }
.table tbody tr{ background:#fff; }
.table tbody tr:hover{ background:#f9fafb; }
.table td, .table th{ vertical-align:middle; }

/* Status badges */
.status-badge{ display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.2px; }
.status-pending{ background: rgba(226,176,76,.15); color:#9a7429; border:1px solid rgba(226,176,76,.3); }
.status-confirmed{ background: rgba(26,58,47,.12); color:#1A3A2F; border:1px solid rgba(26,58,47,.25); }
.status-cancelled{ background: rgba(231,76,60,.12); color:#b03a2e; border:1px solid rgba(231,76,60,.25); }

/* Empty state card */
.booking-card{ background:var(--card); padding:26px; border:1px solid var(--border); border-radius:16px; box-shadow:0 10px 25px rgba(2,8,20,.06); }
</style>
</head>
<body>
<?php include('includes/header.php');?>

<div class="banner-1 ">
    <div class="container">
        <h1 class="wow zoomIn animated" data-wow-delay=".3s">My Booking History</h1>
    </div>
</div>

<div class="tour-history-container">
    <div class="container wow fadeInUp animated" data-wow-delay=".2s">
        <h3 class="section-title-booking">Tour Package Bookings</h3>
        <?php
        $sql_tour = "SELECT Tblbooking.BookingId, Tblbooking.PackageId, Tblbooking.FromDate, Tblbooking.ToDate, Tblbooking.Comment, Tblbooking.Status, Tblbooking.RegDate, Tblbooking.CancelledBy, Tblbooking.UpdationDate, Tblbooking.Adults, Tblbooking.Children, Tblbooking.TotalCost, tbltourpackages.PackageName FROM Tblbooking JOIN tbltourpackages ON tbltourpackages.PackageId = Tblbooking.PackageId WHERE Tblbooking.UserEmail = :useremail";
        $query_tour = $dbh->prepare($sql_tour);
        $query_tour->bindParam(':useremail', $useremail, PDO::PARAM_STR);
        $query_tour->execute();
        $tour_bookings = $query_tour->fetchAll(PDO::FETCH_OBJ);

        if ($query_tour->rowCount() > 0) { ?>
            <div class="table-card table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Package Name</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Adults</th>
                            <th>Children</th>
                            <th>Total Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $cnt = 1;
                        foreach ($tour_bookings as $booking) { ?>
                            <tr>
                                <td><?php echo htmlentities($cnt); ?></td>
                                <td><?php echo htmlentities($booking->PackageName); ?></td>
                                <td><?php echo htmlentities($booking->FromDate); ?></td>
                                <td><?php echo htmlentities($booking->ToDate); ?></td>
                                <td><?php echo htmlentities($booking->Adults); ?></td>
                                <td><?php echo htmlentities($booking->Children); ?></td>
                                <td>USD <?php echo htmlentities($booking->TotalCost); ?></td>
                                <td>
                                    <?php
                                    if ($booking->Status == 0) {
                                        echo '<span class="status-badge status-pending">Pending</span>';
                                    } elseif ($booking->Status == 1) {
                                        echo '<span class="status-badge status-confirmed">Confirmed</span>';
                                    } elseif ($booking->Status == 2) {
                                        echo '<span class="status-badge status-cancelled">Cancelled</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php $cnt = $cnt + 1;
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="booking-card text-center">
                <p class="mb-0">No tour package bookings found.</p>
            </div>
        <?php } ?>

        <h3 class="section-title-booking">Hotel Bookings</h3>
        <?php
        $sql_hotel = "SELECT tblbookings.*, tblhotels.HotelName FROM tblbookings JOIN tblhotels ON tblhotels.id = tblbookings.HotelId WHERE tblbookings.UserEmail = :useremail";
        $query_hotel = $dbh->prepare($sql_hotel);
        $query_hotel->bindParam(':useremail', $useremail, PDO::PARAM_STR);
        $query_hotel->execute();
        $hotel_bookings = $query_hotel->fetchAll(PDO::FETCH_OBJ);

        if ($query_hotel->rowCount() > 0) { ?>
            <div class="table-card table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hotel Name</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Guests</th>
                            <th>Total Cost</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $cnt = 1;
                        foreach ($hotel_bookings as $booking) { ?>
                            <tr>
                                <td><?php echo htmlentities($cnt); ?></td>
                                <td><?php echo htmlentities($booking->HotelName); ?></td>
                                <td><?php echo htmlentities($booking->CheckInDate); ?></td>
                                <td><?php echo htmlentities($booking->CheckOutDate); ?></td>
                                <td><?php echo htmlentities($booking->Guests); ?></td>
                                <td>USD <?php echo htmlentities($booking->TotalCost); ?></td>
                                <td>
                                    <?php
                                    if ($booking->Status == 0) {
                                        echo '<span class="status-badge status-pending">Pending</span>';
                                    } elseif ($booking->Status == 1) {
                                        echo '<span class="status-badge status-confirmed">Confirmed</span>';
                                    } elseif ($booking->Status == 2) {
                                        echo '<span class="status-badge status-cancelled">Cancelled</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php $cnt = $cnt + 1;
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <div class="booking-card text-center">
                <p class="mb-0">No hotel bookings found.</p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include('includes/footer.php');?>
<?php include('includes/signup.php');?>
<?php include('includes/signin.php');?>
<?php include('includes/write-us.php');?>
</body>
</html>