<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

$error = '';
$msg = '';

if(isset($_POST['submit'])) {
    echo "<script>console.log('Form submitted');</script>";
    $packagename = $_POST['packagename'];
    $packagetype = $_POST['packagetype'];
    $packagelocation = $_POST['packagelocation'];
    $packageprice = $_POST['packageprice'];
    $packagefeatures = $_POST['packagefeatures'];
    $packagedetails = $_POST['packagedetails'];
    $sortorder = $_POST['sortorder'];
    
    $packageimage = $_FILES["packageimage"]["name"];
    $extension = substr($packageimage, strlen($packageimage)-4, strlen($packageimage));
    $allowed_extensions = array(".jpg","jpeg",".png",".gif");
    if(!in_array($extension, $allowed_extensions)) {
        echo "<script>alert('Invalid format. Only jpg / jpeg/ png /gif format allowed');</script>";
    } else {
        $imgnewfile = md5($packageimage).time().$extension;
        // Create directory if it doesn't exist
        if (!file_exists('pacakgeimages')) {
            mkdir('pacakgeimages', 0755, true);
        }
        move_uploaded_file($_FILES["packageimage"]["tmp_name"], "pacakgeimages/".$imgnewfile);
        
        $sql = "INSERT INTO tbltourpackages(PackageName,PackageType,PackageLocation,PackagePrice,PackageFetures,PackageDetails,PackageImage,SortOrder) VALUES(:packagename,:packagetype,:packagelocation,:packageprice,:packagefeatures,:packagedetails,:packageimage,:sortorder)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':packagename',$packagename,PDO::PARAM_STR);
        $query->bindParam(':packagetype',$packagetype,PDO::PARAM_STR);
        $query->bindParam(':packagelocation',$packagelocation,PDO::PARAM_STR);
        $query->bindParam(':packageprice',$packageprice,PDO::PARAM_STR);
        $query->bindParam(':packagefeatures',$packagefeatures,PDO::PARAM_STR);
        $query->bindParam(':packagedetails',$packagedetails,PDO::PARAM_STR);
        $query->bindParam(':packageimage',$imgnewfile,PDO::PARAM_STR);
        $query->bindParam(':sortorder',$sortorder,PDO::PARAM_INT);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId) {
            $msg="Package Created Successfully";
        } else {
            $error="Something went wrong. Please try again";
        }
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Package</title>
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
        <h1 class="text-2xl font-bold text-gray-900">Create Tour Package</h1>
        <p class="text-gray-600">Add a new tour package to your collection</p>
      </div>
      <a href="manage-packages.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Packages
      </a>
    </div>
  </div>

  <?php if($error){?>
  <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-red-700"><strong>ERROR:</strong> <?php echo htmlentities($error); ?></p></div></div>
  </div>
  <?php } else if($msg){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <form method="post" enctype="multipart/form-data" class="space-y-6">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Name *</label>
          <input type="text" name="packagename" placeholder="Enter package name" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Type *</label>
          <select name="packagetype" required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
            <option value="">Select Package Type</option>
            <option value="Family Package">Family Package</option>
            <option value="Couple Package">Couple Package</option>
            <option value="Friends Package">Friends Package</option>
            <option value="Adventure">Adventure</option>
            <option value="Leisure">Leisure</option>
            <option value="Cultural">Cultural</option>
            <option value="Wildlife">Wildlife</option>
            <option value="Holiday">Holiday</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Location *</label>
          <input type="text" name="packagelocation" placeholder="Enter location" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Price ($) *</label>
          <input type="number" name="packageprice" placeholder="Enter price" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Package Features *</label>
        <input type="text" name="packagefeatures" placeholder="Enter features (comma separated)" required
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Package Details *</label>
        <textarea name="packagedetails" rows="5" placeholder="Enter detailed description" required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"></textarea>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Image *</label>
          <input type="file" name="packageimage" accept=".jpg,.jpeg,.png,.gif" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
          <p class="text-sm text-gray-500 mt-1">Supported formats: JPG, JPEG, PNG, GIF</p>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
          <input type="number" name="sortorder" value="0" placeholder="Display order (0 = first)"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
          <p class="text-sm text-gray-500 mt-1">Lower numbers appear first</p>
        </div>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-save mr-2"></i>Create Package
        </button>
        <a href="manage-packages.php" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition text-center">
          <i class="fas fa-times mr-2"></i>Cancel
        </a>
      </div>

    </form>
  </div>
  
  <div class="mt-6 bg-white border-t border-gray-200 px-6 py-3 text-center">
    <p class="text-sm text-gray-500">&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>
</body>
</html>