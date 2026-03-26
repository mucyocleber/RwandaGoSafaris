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
    $sql = "DELETE FROM tblhotels WHERE id=:delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid',$delid,PDO::PARAM_STR);
    $query->execute();
    $msg="Hotel deleted successfully";
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Hotels</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
<script src="js/jquery-2.1.4.min.js"></script>
<style>
body { font-family: 'Inter', system-ui, sans-serif; background: #f8fafc; }
.main-content { margin-left: 300px; margin-top: 75px; min-height: calc(100vh - 75px); padding: 24px; transition: all 0.4s ease; }
@media (max-width: 768px) { .main-content { margin-left: 0; margin-top: 60px; padding: 16px; } }
</style>
</head> 
<body>
<?php include('includes/header.php');?>
<?php include('includes/sidebarmenu.php');?>
<div class="main-content">
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Manage Hotels</h1>
    <p class="text-gray-600">Manage your hotel listings and accommodations</p>
  </div>
  
  <?php if(isset($error) && $error){?>
  <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-red-700"><strong>ERROR:</strong> <?php echo htmlentities($error); ?></p></div></div>
  </div>
  <?php } else if(isset($msg) && $msg){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>
  
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="create-hotel.php" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-plus mr-2"></i>Add New Hotel
        </a>
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Search hotels..." class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200" id="hotelsTable">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hotel</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Night</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rating</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
<?php 
$sql = "SELECT h.*, 
        (SELECT MediaPath FROM tblhotelmedia WHERE HotelId = h.id ORDER BY DisplayOrder LIMIT 1) as DefaultImage
        FROM tblhotels h 
        ORDER BY h.SortOrder ASC, h.CreationDate DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
    foreach($results as $result) { 
        $hotelImage = !empty($result->DefaultImage) ? 'hotelimages/'.htmlentities($result->DefaultImage) : '../images/placeholder.svg';
?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlentities($cnt);?></td>
            <td class="px-6 py-4">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-20">
                  <img class="h-16 w-20 rounded-lg object-cover" src="<?php echo $hotelImage; ?>" alt="Hotel" onerror="this.src='../images/placeholder.svg'">
                </div>
                <div class="ml-4">
                  <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->HotelName);?></div>
                  <?php if(!empty($result->Summary)) { ?>
                    <div class="text-sm text-gray-500"><?php echo htmlentities(substr($result->Summary, 0, 40)) . (strlen($result->Summary) > 40 ? '...' : ''); ?></div>
                  <?php } ?>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              <div class="flex items-center">
                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                <?php echo htmlentities($result->HotelLocation);?>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">$<?php echo number_format($result->HotelPricePerNight, 2);?></div>
              <div class="text-sm text-gray-500">per night</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center">
                <div class="flex text-yellow-400">
                  <?php 
                  $rating = (int)$result->StarRating;
                  for($i = 1; $i <= 5; $i++) {
                      if($i <= $rating) {
                          echo '<i class="fas fa-star"></i>';
                      } else {
                          echo '<i class="far fa-star"></i>';
                      }
                  }
                  ?>
                </div>
                <span class="ml-2 text-sm text-gray-600"><?php echo $rating; ?>/5</span>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              <?php echo date('M j, Y', strtotime($result->CreationDate));?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex space-x-2">
                <a href="update-hotel.php?hid=<?php echo $result->id;?>" class="text-blue-600 hover:text-blue-900" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="hotel-rooms.php?hotel=<?php echo $result->id;?>" class="text-purple-600 hover:text-purple-900" title="Manage Rooms">
                  <i class="fas fa-bed"></i>
                </a>
                <a href="manage-hotels.php?del=<?php echo $result->id;?>" onclick="return confirm('Do you want to delete this hotel?');" class="text-red-600 hover:text-red-900" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
<?php $cnt++; } } ?>
        </tbody>
      </table>
    </div>
  </div>
  
  <div class="mt-6 bg-white border-t border-gray-200 px-6 py-3 text-center">
    <p class="text-sm text-gray-500">&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>

<script>
$(document).ready(function(){
    $("#searchInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#hotelsTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>
</body>
</html>