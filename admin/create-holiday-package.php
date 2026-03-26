<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
} else {
    if(isset($_POST['submit'])){
        $pname      = $_POST['packagename'];
        $ptype      = 'Holiday'; // Force Holiday type
        $plocation  = $_POST['packagelocation'];
        $pprice     = $_POST['packageprice'];
        $pfeatures  = $_POST['packagefeatures'];
        $pdetails   = $_POST['packagedetails'];
        $pimage     = $_FILES["packageimage"]["name"];

        // Ensure upload directory exists
        $uploadDir = "pacakgeimages/"; // keep existing dir name for compatibility
        if(!is_dir($uploadDir)){
            @mkdir($uploadDir, 0755, true);
        }

        if($pimage){
            move_uploaded_file($_FILES["packageimage"]["tmp_name"], $uploadDir.$_FILES["packageimage"]["name"]);
        }

        $sql = "INSERT INTO tbltourpackages(PackageName,PackageType,PackageLocation,PackagePrice,PackageFetures,PackageDetails,PackageImage)
                VALUES(:pname,:ptype,:plocation,:pprice,:pfeatures,:pdetails,:pimage)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pname',$pname,PDO::PARAM_STR);
        $query->bindParam(':ptype',$ptype,PDO::PARAM_STR);
        $query->bindParam(':plocation',$plocation,PDO::PARAM_STR);
        $query->bindParam(':pprice',$pprice,PDO::PARAM_STR);
        $query->bindParam(':pfeatures',$pfeatures,PDO::PARAM_STR);
        $query->bindParam(':pdetails',$pdetails,PDO::PARAM_STR);
        $query->bindParam(':pimage',$pimage,PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId){
            $msg = "Holiday package created successfully";
        } else {
            $error = "Something went wrong. Please try again";
        }
    }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Holiday Package</title>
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
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center">
          <i class="fas fa-sun text-orange-500 mr-3"></i>Create Holiday Package
        </h1>
        <p class="text-gray-600">Create special holiday packages for seasonal offers</p>
      </div>
      <a href="manage-holiday-packages.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Holiday Packages
      </a>
    </div>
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

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <form method="post" enctype="multipart/form-data" class="space-y-6">
      <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mb-6">
        <div class="flex items-center">
          <i class="fas fa-info-circle text-orange-600 mr-2"></i>
          <p class="text-sm text-orange-800">Holiday packages are automatically categorized as "Holiday" type and are perfect for seasonal promotions.</p>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Holiday Package Name *</label>
          <input type="text" name="packagename" placeholder="e.g. Christmas Rwanda Safari" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Type</label>
          <div class="relative">
            <input type="text" value="Holiday" disabled
                   class="w-full px-3 py-2 bg-orange-50 border border-orange-200 rounded-lg text-orange-800 font-medium">
            <i class="fas fa-sun absolute right-3 top-3 text-orange-500"></i>
          </div>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Location *</label>
          <input type="text" name="packagelocation" placeholder="e.g. Kigali, Musanze, Lake Kivu" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Holiday Price ($) *</label>
          <input type="number" name="packageprice" placeholder="e.g. 799" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Holiday Features *</label>
        <input type="text" name="packagefeatures" placeholder="e.g. All meals included, Airport transfers, Holiday decorations" required
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <p class="text-sm text-gray-500 mt-1">Separate features with commas</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Holiday Package Details *</label>
        <textarea name="packagedetails" rows="5" placeholder="Describe the complete holiday experience, itinerary, special activities, and what makes this package perfect for holidays..." required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500"></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Holiday Package Image *</label>
        <input type="file" name="packageimage" accept=".jpg,.jpeg,.png,.gif" required
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500">
        <p class="text-sm text-gray-500 mt-1">Upload a festive image that represents the holiday spirit</p>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-gift mr-2"></i>Create Holiday Package
        </button>
        <button type="reset" 
                class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-undo mr-2"></i>Reset Form
        </button>
      </div>
    </form>
  </div>
  
  <div class="mt-6 bg-white border-t border-gray-200 px-6 py-3 text-center">
    <p class="text-sm text-gray-500">&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>
</body>
</html>
<?php } ?>