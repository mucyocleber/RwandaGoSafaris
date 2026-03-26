<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

$tourid = intval($_GET['tid']);
if(empty($tourid)) {
    header('location:manage-tours.php');
    exit;
}

if(isset($_POST['submit'])) {
    $tourname = $_POST['tourname'];
    $tourlocation = $_POST['tourlocation'];
    $tourdescription = $_POST['tourdescription'];
    $tourprice = $_POST['tourprice'];
    $tourduration = $_POST['tourduration'];
    $sortorder = $_POST['sortorder'];
    $isactive = isset($_POST['isactive']) ? 1 : 0;
    
    $sql = "UPDATE tbltours SET TourName=:tourname, TourLocation=:tourlocation, TourDescription=:tourdescription, TourPrice=:tourprice, TourDuration=:tourduration, SortOrder=:sortorder, IsActive=:isactive WHERE TourId=:tourid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':tourname', $tourname, PDO::PARAM_STR);
    $query->bindParam(':tourlocation', $tourlocation, PDO::PARAM_STR);
    $query->bindParam(':tourdescription', $tourdescription, PDO::PARAM_STR);
    $query->bindParam(':tourprice', $tourprice, PDO::PARAM_STR);
    $query->bindParam(':tourduration', $tourduration, PDO::PARAM_STR);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->bindParam(':isactive', $isactive, PDO::PARAM_INT);
    $query->bindParam(':tourid', $tourid, PDO::PARAM_INT);
    $query->execute();
    
    $msg = "Tour updated successfully";
}

$sql = "SELECT * FROM tbltours WHERE TourId=:tourid";
$query = $dbh->prepare($sql);
$query->bindParam(':tourid', $tourid, PDO::PARAM_INT);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

if(!$result) {
    header('location:manage-tours.php');
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Update Tour</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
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
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-map-marked-alt text-blue-600 mr-3"></i>Update Tour
        </h1>
        <p class="text-gray-600">Edit tour information</p>
      </div>
      <a href="manage-tours.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Tours
      </a>
    </div>
  </div>

  <?php if(isset($msg)){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <form method="post" class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Tour Name *</label>
          <input type="text" name="tourname" value="<?php echo htmlentities($result->TourName);?>" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
          <input type="text" name="tourlocation" value="<?php echo htmlentities($result->TourLocation);?>"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Price ($)</label>
          <input type="number" step="0.01" name="tourprice" value="<?php echo htmlentities($result->TourPrice);?>"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
          <input type="text" name="tourduration" value="<?php echo htmlentities($result->TourDuration);?>" placeholder="e.g. Half Day, Full Day"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea name="tourdescription" rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlentities($result->TourDescription);?></textarea>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
          <input type="number" name="sortorder" value="<?php echo htmlentities($result->SortOrder);?>"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div class="flex items-center">
          <input type="checkbox" name="isactive" id="isactive" <?php echo (isset($result->IsActive) && $result->IsActive) ? 'checked' : ''; ?>
                 class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
          <label for="isactive" class="ml-2 block text-sm text-gray-700">Active</label>
        </div>
      </div>
      
      <div class="flex gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-save mr-2"></i>Update Tour
        </button>
        <a href="manage-tours.php" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition text-center">
          <i class="fas fa-times mr-2"></i>Cancel
        </a>
      </div>
    </form>
  </div>
</div>
</body>
</html>