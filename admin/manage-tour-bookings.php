<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
} else {
    // Code for Deletion (Note: You may want to update this to change status instead of deleting)
    if(isset($_REQUEST['del'])) {
        $delid = intval($_GET['del']);
        $sql = "delete from tblbooking WHERE BookingId=:delid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':delid', $delid, PDO::PARAM_INT);
        $query->execute();
        $msg = "Booking deleted successfully";
    }

    // Payment review workflow actions
    if (isset($_GET['approve_payment'])) {
        $bid = intval($_GET['approve_payment']);
        try {
            $s = $dbh->prepare("UPDATE tblbooking SET PaymentStatus = 2, UpdationDate = CURRENT_TIMESTAMP WHERE BookingId = :bid");
            $s->bindParam(':bid', $bid, PDO::PARAM_INT);
            $s->execute();
            $msg = "Payment approved. You may confirm this booking.";
        } catch (PDOException $e) { $error = 'DB Error: '.$e->getMessage(); }
    }
    if (isset($_GET['reject_payment'])) {
        $bid = intval($_GET['reject_payment']);
        try {
            $s = $dbh->prepare("UPDATE tblbooking SET PaymentStatus = 3, UpdationDate = CURRENT_TIMESTAMP WHERE BookingId = :bid");
            $s->bindParam(':bid', $bid, PDO::PARAM_INT);
            $s->execute();
            $msg = "Payment rejected. Awaiting user to resubmit proof.";
        } catch (PDOException $e) { $error = 'DB Error: '.$e->getMessage(); }
    }
    if (isset($_GET['confirm_booking'])) {
        $bid = intval($_GET['confirm_booking']);
        try {
            // Only confirm if payment approved
            $chk = $dbh->prepare("SELECT PaymentStatus FROM tblbooking WHERE BookingId = :bid");
            $chk->bindParam(':bid', $bid, PDO::PARAM_INT);
            $chk->execute();
            $ps = (int)$chk->fetchColumn();
            if ($ps === 2) {
                $s = $dbh->prepare("UPDATE tblbooking SET status = 1, UpdationDate = CURRENT_TIMESTAMP WHERE BookingId = :bid");
                $s->bindParam(':bid', $bid, PDO::PARAM_INT);
                $s->execute();
                $msg = "Booking confirmed.";
            } else {
                $error = "Cannot confirm. Payment is not approved yet.";
            }
        } catch (PDOException $e) { $error = 'DB Error: '.$e->getMessage(); }
    }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Tour Bookings</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
<script src="js/jquery-2.1.4.min.js"></script>
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
</head> 
<body class="bg-gray-50">
<div class="app-container">
<?php include('includes/header.php');?>
<?php include('includes/sidebarmenu.php');?>
<div class="main-content">
    <!-- Page Header -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Tour Bookings</h1>
                <p class="text-gray-600 mt-1">Manage tour bookings and payment approvals</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="exportBookings()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <a href="create-tour-booking.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-plus mr-2"></i>New Booking
                </a>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    <?php if(isset($error) && $error){?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <strong>Error:</strong> <?php echo htmlentities($error); ?>
        </div>
    </div>
    <?php } else if(isset($msg) && $msg){?>
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <strong>Success:</strong> <?php echo htmlentities($msg); ?>
        </div>
    </div>
    <?php }?>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <?php 
        $totalBookings = $dbh->query("SELECT COUNT(*) FROM tblbooking")->fetchColumn();
        $pendingBookings = $dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=0")->fetchColumn();
        $confirmedBookings = $dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=1")->fetchColumn();
        $pendingPayments = $dbh->query("SELECT COUNT(*) FROM tblbooking WHERE PaymentStatus=1")->fetchColumn();
        ?>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-calendar-alt text-blue-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $totalBookings; ?></div>
                    <div class="text-sm text-gray-600">Total Bookings</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $pendingBookings; ?></div>
                    <div class="text-sm text-gray-600">Pending</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $confirmedBookings; ?></div>
                    <div class="text-sm text-gray-600">Confirmed</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-credit-card text-purple-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $pendingPayments; ?></div>
                    <div class="text-sm text-gray-600">Payment Review</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Search bookings..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">All Status</option>
                    <option value="0">Pending</option>
                    <option value="1">Confirmed</option>
                    <option value="2">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment</label>
                <select id="paymentFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">All Payments</option>
                    <option value="0">Awaiting</option>
                    <option value="1">Submitted</option>
                    <option value="2">Approved</option>
                    <option value="3">Rejected</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Date Range</label>
                <select id="dateFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">All Dates</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Actions</label>
                <button onclick="resetFilters()" class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-refresh mr-2"></i>Reset
                </button>
            </div>
        </div>
    </div>
    <!-- Bookings Table -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="bookingsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Booking</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Package</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Travel Dates</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php 
                    $sql = "SELECT 
                                b.BookingId,
                                b.UserEmail,
                                b.PackageId,
                                b.FromDate,
                                b.ToDate,
                                b.Comment,
                                b.status,
                                b.RegDate,
                                b.PaymentStatus,
                                b.PaymentProof,
                                u.FullName,
                                p.PackageName,
                                p.PackagePrice
                            FROM tblbooking b
                            LEFT JOIN tblusers u ON b.UserEmail = u.EmailId
                            LEFT JOIN tbltourpackages p ON b.PackageId = p.PackageId
                            ORDER BY b.RegDate DESC";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $cnt = 1;
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { 
                            $ps = isset($result->PaymentStatus) ? (int)$result->PaymentStatus : 0;
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="booking-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500" value="<?php echo $result->BookingId;?>">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">#BK-<?php echo htmlentities($result->BookingId);?></div>
                            <div class="text-sm text-gray-500"><?php echo date('M j, Y', strtotime($result->RegDate));?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold">
                                        <?php echo strtoupper(substr($result->FullName ? $result->FullName : $result->UserEmail, 0, 1)); ?>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->FullName ? $result->FullName : 'Guest');?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlentities($result->UserEmail);?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->PackageName);?></div>
                            <div class="text-sm text-gray-500">$<?php echo number_format($result->PackagePrice);?></div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-calendar text-gray-400 mr-2"></i>
                                    <?php echo date('M j', strtotime($result->FromDate));?>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-arrow-right text-gray-400 mr-2"></i>
                                    <?php echo date('M j, Y', strtotime($result->ToDate));?>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php 
                            if ($ps === 2) { 
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Approved</span>'; 
                            } elseif ($ps === 3) { 
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Rejected</span>'; 
                            } elseif ($ps === 1) { 
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Review</span>'; 
                            } else { 
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Awaiting</span>'; 
                            }
                            if (!empty($result->PaymentProof)) {
                                echo '<br><a href="paymentproof/'.htmlentities($result->PaymentProof).'" target="_blank" class="text-blue-600 hover:text-blue-900 text-xs"><i class="fas fa-eye mr-1"></i>View Proof</a>';
                            }
                            ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php 
                            if($result->status == 0) {
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>';
                            } elseif($result->status == 1) {
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Confirmed</span>';
                            } else {
                                echo '<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Cancelled</span>';
                            }
                            ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="update-tour-booking.php?bid=<?php echo htmlentities($result->BookingId);?>" 
                                   class="text-blue-600 hover:text-blue-900 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if($ps === 1) { ?>
                                <a href="manage-tour-bookings.php?approve_payment=<?php echo htmlentities($result->BookingId);?>" 
                                   class="text-green-600 hover:text-green-900 transition-colors" title="Approve Payment" 
                                   onclick="return confirm('Approve payment for this booking?')">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="manage-tour-bookings.php?reject_payment=<?php echo htmlentities($result->BookingId);?>" 
                                   class="text-red-600 hover:text-red-900 transition-colors" title="Reject Payment" 
                                   onclick="return confirm('Reject payment and request resubmission?')">
                                    <i class="fas fa-times"></i>
                                </a>
                                <?php } ?>
                                <?php if($ps === 2 && $result->status == 0) { ?>
                                <a href="manage-tour-bookings.php?confirm_booking=<?php echo htmlentities($result->BookingId);?>" 
                                   class="text-purple-600 hover:text-purple-900 transition-colors" title="Confirm Booking" 
                                   onclick="return confirm('Confirm this booking?')">
                                    <i class="fas fa-thumbs-up"></i>
                                </a>
                                <?php } ?>
                                <a href="manage-tour-bookings.php?del=<?php echo htmlentities($result->BookingId);?>" 
                                   class="text-red-600 hover:text-red-900 transition-colors" title="Delete" 
                                   onclick="return confirm('Delete this booking?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php $cnt++; } } else { ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-calendar-alt text-4xl text-gray-300 mb-4"></i>
                                <p class="text-lg font-medium">No bookings found</p>
                                <p class="text-sm">Bookings will appear here once customers make reservations</p>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div class="bg-white border border-gray-200 rounded-xl p-4 mt-6 shadow-sm" id="bulkActions" style="display: none;">
        <div class="flex items-center justify-between">
            <span class="text-sm text-gray-600" id="selectedCount">0 bookings selected</span>
            <div class="flex items-center space-x-2">
                <button onclick="bulkConfirm()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-check mr-2"></i>Confirm Selected
                </button>
                <button onclick="bulkExport()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Selected
                </button>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>
</div>
</div>
<script>
$(document).ready(function(){
    // Search and filter functionality
    $("#searchInput").on("keyup", function() {
        filterTable();
    });
    
    $("#statusFilter, #paymentFilter, #dateFilter").on("change", function() {
        filterTable();
    });
    
    // Select all functionality
    $("#selectAll").on("change", function() {
        $(".booking-checkbox").prop("checked", this.checked);
        updateBulkActions();
    });
    
    $(document).on("change", ".booking-checkbox", function() {
        updateBulkActions();
    });
});

function filterTable() {
    var searchValue = $("#searchInput").val().toLowerCase();
    var statusValue = $("#statusFilter").val();
    var paymentValue = $("#paymentFilter").val();
    
    $("#bookingsTable tbody tr").each(function() {
        var row = $(this);
        var text = row.text().toLowerCase();
        var showRow = true;
        
        if (searchValue && text.indexOf(searchValue) === -1) {
            showRow = false;
        }
        
        row.toggle(showRow);
    });
}

function updateBulkActions() {
    var checkedBoxes = $(".booking-checkbox:checked").length;
    if (checkedBoxes > 0) {
        $("#bulkActions").show();
        $("#selectedCount").text(checkedBoxes + " bookings selected");
    } else {
        $("#bulkActions").hide();
    }
}

function resetFilters() {
    $("#searchInput").val('');
    $("#statusFilter").val('');
    $("#paymentFilter").val('');
    $("#dateFilter").val('');
    filterTable();
}

function exportBookings() {
    console.log('Exporting bookings');
}

function bulkConfirm() {
    var selected = $(".booking-checkbox:checked").map(function() {
        return this.value;
    }).get();
    
    if (selected.length > 0 && confirm('Confirm ' + selected.length + ' bookings?')) {
        console.log('Confirming bookings:', selected);
    }
}

function bulkExport() {
    var selected = $(".booking-checkbox:checked").map(function() {
        return this.value;
    }).get();
    
    if (selected.length > 0) {
        console.log('Exporting bookings:', selected);
    }
}
</script>
<!--js -->
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script>
</body>
</html>
<?php } ?>
