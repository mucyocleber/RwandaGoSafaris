<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

$packageid = intval($_GET['pid']);
if(empty($packageid)) {
    header('location:manage-holiday-packages.php');
    exit;
}

if(isset($_POST['submit'])) {
    $packagename = $_POST['packagename'];
    $packagetype = $_POST['packagetype'];
    $packagelocation = $_POST['packagelocation'];
    $packageprice = $_POST['packageprice'];
    $packagefeatures = $_POST['packagefeatures'];
    $packagedetails = $_POST['packagedetails'];
    $sortorder = $_POST['sortorder'];
    $isactive = isset($_POST['isactive']) ? 1 : 0;
    
    $sql = "UPDATE tbltourpackages SET PackageName=:packagename, PackageType=:packagetype, PackageLocation=:packagelocation, PackagePrice=:packageprice, PackageFetures=:packagefeatures, PackageDetails=:packagedetails, SortOrder=:sortorder, IsActive=:isactive WHERE PackageId=:packageid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':packagename', $packagename, PDO::PARAM_STR);
    $query->bindParam(':packagetype', $packagetype, PDO::PARAM_STR);
    $query->bindParam(':packagelocation', $packagelocation, PDO::PARAM_STR);
    $query->bindParam(':packageprice', $packageprice, PDO::PARAM_INT);
    $query->bindParam(':packagefeatures', $packagefeatures, PDO::PARAM_STR);
    $query->bindParam(':packagedetails', $packagedetails, PDO::PARAM_STR);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->bindParam(':isactive', $isactive, PDO::PARAM_INT);
    $query->bindParam(':packageid', $packageid, PDO::PARAM_INT);
    $query->execute();
    
    // Handle image upload
    if(!empty($_FILES['packageimage']['name'])) {
        $extension = pathinfo($_FILES['packageimage']['name'], PATHINFO_EXTENSION);
        $newFilename = md5(uniqid()) . time() . '.' . $extension;
        $targetPath = 'pacakgeimages/' . $newFilename;
        
        if(move_uploaded_file($_FILES['packageimage']['tmp_name'], $targetPath)) {
            $updateImageSql = "UPDATE tbltourpackages SET PackageImage=:packageimage WHERE PackageId=:packageid";
            $updateImageQuery = $dbh->prepare($updateImageSql);
            $updateImageQuery->bindParam(':packageimage', $newFilename, PDO::PARAM_STR);
            $updateImageQuery->bindParam(':packageid', $packageid, PDO::PARAM_INT);
            $updateImageQuery->execute();
        }
    }
    
    $msg = "Holiday package updated successfully";
}

$sql = "SELECT * FROM tbltourpackages WHERE PackageId=:packageid";
$query = $dbh->prepare($sql);
$query->bindParam(':packageid', $packageid, PDO::PARAM_INT);
$query->execute();
$result = $query->fetch(PDO::FETCH_OBJ);

if(!$result) {
    header('location:manage-holiday-packages.php');
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Update Holiday Package</title>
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
          <i class="fas fa-gift text-purple-600 mr-3"></i>Update Holiday Package
        </h1>
        <p class="text-gray-600">Edit holiday package information</p>
      </div>
      <a href="manage-holiday-packages.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Packages
      </a>
    </div>
  </div>

  <?php if(isset($msg)){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <form method="post" enctype="multipart/form-data" class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Name *</label>
          <input type="text" name="packagename" value="<?php echo htmlentities($result->PackageName);?>" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Package Type *</label>
          <select name="packagetype" required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Select Type</option>
            <option value="Adventure" <?php echo ($result->PackageType == 'Adventure') ? 'selected' : ''; ?>>Adventure</option>
            <option value="Cultural" <?php echo ($result->PackageType == 'Cultural') ? 'selected' : ''; ?>>Cultural</option>
            <option value="Wildlife" <?php echo ($result->PackageType == 'Wildlife') ? 'selected' : ''; ?>>Wildlife</option>
            <option value="Leisure" <?php echo ($result->PackageType == 'Leisure') ? 'selected' : ''; ?>>Leisure</option>
            <option value="Family Package" <?php echo ($result->PackageType == 'Family Package') ? 'selected' : ''; ?>>Family Package</option>
            <option value="Couple Package" <?php echo ($result->PackageType == 'Couple Package') ? 'selected' : ''; ?>>Couple Package</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
          <input type="text" name="packagelocation" value="<?php echo htmlentities($result->PackageLocation);?>" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Price ($) *</label>
          <input type="number" name="packageprice" value="<?php echo htmlentities($result->PackagePrice);?>" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Package Features</label>
        <textarea name="packagefeatures" rows="3"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlentities($result->PackageFetures);?></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Package Details</label>
        <textarea name="packagedetails" rows="4"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"><?php echo htmlentities($result->PackageDetails);?></textarea>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Current Image</label>
          <?php if(!empty($result->PackageImage)) { ?>
            <img src="pacakgeimages/<?php echo htmlentities($result->PackageImage);?>" alt="Package Image" class="w-32 h-24 object-cover rounded-lg mb-2">
          <?php } ?>
          <input type="file" name="packageimage" accept="image/*"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <p class="text-sm text-gray-500 mt-1">Leave empty to keep current image</p>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
          <input type="number" name="sortorder" value="<?php echo htmlentities($result->SortOrder);?>"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <div class="flex items-center mt-4">
            <input type="checkbox" name="isactive" id="isactive" <?php echo (isset($result->IsActive) && $result->IsActive) ? 'checked' : ''; ?>
                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="isactive" class="ml-2 block text-sm text-gray-700">Active</label>
          </div>
        </div>
      </div>
      
      <div class="flex gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-save mr-2"></i>Update Package
        </button>
        <a href="manage-holiday-packages.php" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-medium transition text-center">
          <i class="fas fa-times mr-2"></i>Cancel
        </a>
      </div>
    </form>
  </div>
</div>
</body>
</html>