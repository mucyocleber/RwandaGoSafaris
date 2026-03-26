<?php
// Start the session only if it's not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
error_reporting(0);
include('includes/config.php');

// Check if the user is logged in.
if (strlen($_SESSION['login']) == 0) {
    echo "<script>alert('Please sign in to view your hotel booking history.');</script>";
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

$useremail = $_SESSION['login'];
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Rwanda Eco | My Hotel Booking History</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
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
/* Custom CSS for Hotel History Page */
.hotel-history-container {
    padding: 60px 0;
    background: #f5f5f5;
}

.page-title {
    text-align: center;
    font-size: 36px;
    font-weight: 700;
    color: #1A3A2F;
    margin-bottom: 20px;
}

.section-title-booking {
    font-size: 28px;
    font-weight: 600;
    color: #E2B04C;
    margin-top: 40px;
    margin-bottom: 20px;
    padding-left: 10px;
    border-left: 4px solid #1A3A2F;
}

.booking-card {
    background: #fff;
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.booking-card h5 {
    font-size: 20px;
    font-weight: 600;
    color: #1A3A2F;
    margin-top: 0;
}

.booking-card p {
    margin: 5px 0;
}

.status-pending {
    color: #E2B04C;
    font-weight: 600;
}

.status-confirmed {
    color: #1A3A2F;
    font-weight: 600;
}

.status-cancelled {
    color: #d9534f;
    font-weight: 600;
}

.table-responsive {
    margin-top: 20px;
}
</style>
</head>
<body>
<?php include('includes/header.php');?>

<div class="hotel-history-container">
    <div class="container wow fadeInUp animated" data-wow-delay=".5s">
        <h1 class="page-title">My Hotel Booking History</h1>

        <h3 class="section-title-booking">Hotel Bookings</h3>
        <?php
        $sql_hotel = "SELECT tblhotelbooking.*, tblhotels.HotelName FROM tblhotelbooking JOIN tblhotels ON tblhotels.id = tblhotelbooking.HotelId WHERE tblhotelbooking.UserEmail = :useremail";
        $query_hotel = $dbh->prepare($sql_hotel);
        $query_hotel->bindParam(':useremail', $useremail, PDO::PARAM_STR);
        $query_hotel->execute();
        $hotel_bookings = $query_hotel->fetchAll(PDO::FETCH_OBJ);

        if ($query_hotel->rowCount() > 0) { ?>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Hotel Name</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Guests</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $cnt = 1;
                        foreach ($hotel_bookings as $booking) { ?>
                            <tr>
                                <td><?php echo htmlentities($cnt); ?></td>
                                <td><?php echo htmlentities($booking->HotelName); ?></td>
                                <td><?php echo htmlentities($booking->FromDate); ?></td>
                                <td><?php echo htmlentities($booking->ToDate); ?></td>
                                <td><?php echo htmlentities($booking->TotalGuests); ?></td>
                                <td>
                                    <?php
                                    if ($booking->BookingStatus == 0) {
                                        echo '<span class="status-pending">Pending</span>';
                                    } elseif ($booking->BookingStatus == 1) {
                                        echo '<span class="status-confirmed">Confirmed</span>';
                                    } elseif ($booking->BookingStatus == 2) {
                                        echo '<span class="status-cancelled">Cancelled</span>';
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
                <p>No hotel bookings found.</p>
            </div>
        <?php } ?>
    </div>
</div>

<?php include('includes/footer.php');?>
</body>
</html>