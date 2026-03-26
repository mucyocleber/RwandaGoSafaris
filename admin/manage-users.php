<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
	{	
header('location:index.php');
}
else{ 
	?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Users</title>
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
                <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
                <p class="text-gray-600 mt-1">Manage registered users and their activities</p>
            </div>
            <div class="flex items-center gap-3">
                <button onclick="exportUsers()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
                <button onclick="sendBulkEmail()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-envelope mr-2"></i>Send Email
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <?php 
        $totalUsers = $dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();
        $newUsers = $dbh->query("SELECT COUNT(*) FROM tblusers WHERE DATE(RegDate) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)")->fetchColumn();
        $activeUsers = $dbh->query("SELECT COUNT(DISTINCT EmailId) FROM tblbooking")->fetchColumn();
        ?>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $totalUsers; ?></div>
                    <div class="text-sm text-gray-600">Total Users</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-user-plus text-green-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $newUsers; ?></div>
                    <div class="text-sm text-gray-600">New (30 days)</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-user-check text-purple-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $activeUsers; ?></div>
                    <div class="text-sm text-gray-600">Active Users</div>
                </div>
            </div>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="bg-orange-100 p-3 rounded-lg">
                    <i class="fas fa-percentage text-orange-600 text-xl"></i>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-gray-900"><?php echo $totalUsers > 0 ? round(($activeUsers/$totalUsers)*100) : 0; ?>%</div>
                    <div class="text-sm text-gray-600">Conversion Rate</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Search Users</label>
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Search by name, email..." 
                           class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Registration Date</label>
                <select id="dateFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">User Status</label>
                <select id="statusFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option value="">All Users</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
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

    <!-- Users Table -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="usersTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-green-600 focus:ring-green-500">
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registration</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Update</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php 
                    $sql = "SELECT u.*, COUNT(b.BookingId) as booking_count FROM tblusers u LEFT JOIN tblbooking b ON u.EmailId = b.UserEmail GROUP BY u.id ORDER BY u.RegDate DESC";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $results = $query->fetchAll(PDO::FETCH_OBJ);
                    $cnt = 1;
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { 
                            $isActive = $result->booking_count > 0;
                            $lastUpdate = $result->UpdationDate ? date('M j, Y', strtotime($result->UpdationDate)) : 'Never';
                    ?>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <input type="checkbox" class="user-checkbox rounded border-gray-300 text-green-600 focus:ring-green-500" value="<?php echo $result->id;?>">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-12 w-12">
                                    <div class="h-12 w-12 rounded-full bg-gradient-to-r from-green-400 to-blue-500 flex items-center justify-center text-white font-bold text-lg">
                                        <?php echo strtoupper(substr($result->FullName, 0, 1)); ?>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->FullName);?></div>
                                    <div class="text-sm text-gray-500"><?php echo htmlentities($result->EmailId);?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                <div class="flex items-center mb-1">
                                    <i class="fas fa-phone text-gray-400 mr-2"></i>
                                    <?php echo htmlentities($result->MobileNumber);?>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-envelope text-gray-400 mr-2"></i>
                                    <span class="text-xs"><?php echo htmlentities($result->EmailId);?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo date('M j, Y', strtotime($result->RegDate));?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo $lastUpdate; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php if($isActive) { ?>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    <i class="fas fa-circle text-green-400 mr-1"></i>Active
                                </span>
                            <?php } else { ?>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                    <i class="fas fa-circle text-gray-400 mr-1"></i>Inactive
                                </span>
                            <?php } ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-3">
                                <a href="user-bookings.php?uid=<?php echo htmlentities($result->EmailId);?>&&uname=<?php echo htmlentities($result->FullName);?>" 
                                   class="text-blue-600 hover:text-blue-900 transition-colors" title="View Bookings">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span class="ml-1"><?php echo $result->booking_count; ?></span>
                                </a>
                                <button onclick="sendEmail('<?php echo htmlentities($result->EmailId);?>')" 
                                        class="text-green-600 hover:text-green-900 transition-colors" title="Send Email">
                                    <i class="fas fa-envelope"></i>
                                </button>
                                <button onclick="viewProfile('<?php echo $result->id;?>')" 
                                        class="text-purple-600 hover:text-purple-900 transition-colors" title="View Profile">
                                    <i class="fas fa-user"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php $cnt++; } } else { ?>
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                <p class="text-lg font-medium">No users found</p>
                                <p class="text-sm">Users will appear here once they register</p>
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
            <span class="text-sm text-gray-600" id="selectedCount">0 users selected</span>
            <div class="flex items-center space-x-2">
                <button onclick="bulkEmail()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-envelope mr-2"></i>Send Email
                </button>
                <button onclick="bulkExport()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                    <i class="fas fa-download mr-2"></i>Export Selected
                </button>
            </div>
        </div>
    </div>
<!-- script-for sticky-nav -->
		<script>
		$(document).ready(function() {
			 var navoffeset=$(".header-main").offset().top;
			 $(window).scroll(function(){
				var scrollpos=$(window).scrollTop(); 
				if(scrollpos >=navoffeset){
					$(".header-main").addClass("fixed");
				}else{
					$(".header-main").removeClass("fixed");
				}
			 });
			 
		});
		</script>
		<!-- /script-for sticky-nav -->
    <?php include('includes/footer.php');?>
</div>
</div>
<script>
$(document).ready(function(){
    // Search functionality
    $("#searchInput").on("keyup", function() {
        filterTable();
    });
    
    // Filter functionality
    $("#dateFilter, #statusFilter").on("change", function() {
        filterTable();
    });
    
    // Select all functionality
    $("#selectAll").on("change", function() {
        $(".user-checkbox").prop("checked", this.checked);
        updateBulkActions();
    });
    
    // Individual checkbox functionality
    $(document).on("change", ".user-checkbox", function() {
        updateBulkActions();
    });
});

function filterTable() {
    var searchValue = $("#searchInput").val().toLowerCase();
    var dateValue = $("#dateFilter").val();
    var statusValue = $("#statusFilter").val();
    
    $("#usersTable tbody tr").each(function() {
        var row = $(this);
        var text = row.text().toLowerCase();
        var showRow = true;
        
        // Search filter
        if (searchValue && text.indexOf(searchValue) === -1) {
            showRow = false;
        }
        
        // Add date and status filtering logic here
        
        row.toggle(showRow);
    });
}

function updateBulkActions() {
    var checkedBoxes = $(".user-checkbox:checked").length;
    if (checkedBoxes > 0) {
        $("#bulkActions").show();
        $("#selectedCount").text(checkedBoxes + " users selected");
    } else {
        $("#bulkActions").hide();
    }
}

function resetFilters() {
    $("#searchInput").val('');
    $("#dateFilter").val('');
    $("#statusFilter").val('');
    filterTable();
}

function sendEmail(email) {
    // Implement send email functionality
    alert('Send email to: ' + email);
}

function viewProfile(userId) {
    // Implement view profile functionality
    alert('View profile for user ID: ' + userId);
}

function exportUsers() {
    // Implement export functionality
    console.log('Exporting users');
}

function sendBulkEmail() {
    // Implement bulk email functionality
    console.log('Sending bulk email');
}

function bulkEmail() {
    var selected = $(".user-checkbox:checked").map(function() {
        return this.value;
    }).get();
    
    if (selected.length > 0) {
        alert('Send email to ' + selected.length + ' users');
    }
}

function bulkExport() {
    var selected = $(".user-checkbox:checked").map(function() {
        return this.value;
    }).get();
    
    if (selected.length > 0) {
        console.log('Exporting users:', selected);
    }
}
</script>
<!--js -->
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<!-- Bootstrap Core JavaScript -->
   <script src="js/bootstrap.min.js"></script>
   <!-- /Bootstrap Core JavaScript -->	   

</body>
</html>
<?php } ?>