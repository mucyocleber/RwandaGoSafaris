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
    $sql = "DELETE FROM tbltourpackages WHERE PackageId=:delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid',$delid,PDO::PARAM_STR);
    $query->execute();
    $msg="Package deleted successfully";
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Packages</title>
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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Tour Packages</h1>
        <p class="text-gray-600">Manage and organize your tour packages</p>
      </div>
      <div class="flex flex-col sm:flex-row gap-2">
        <a href="create-package.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition text-center">
          <i class="fas fa-plus mr-2"></i>Add Package
        </a>
      </div>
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

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Search packages..." 
                 class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
          <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
        <select id="typeFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
          <option value="">All Types</option>
          <option value="Regular">Regular</option>
          <option value="Holiday">Holiday</option>
          <option value="Adventure">Adventure</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
        <select id="priceFilter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
          <option value="">All Prices</option>
          <option value="0-500">$0 - $500</option>
          <option value="500-1000">$500 - $1000</option>
          <option value="1000+">$1000+</option>
        </select>
      </div>
    </div>
  </div>

  <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200" id="packagesTable">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Package</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php 
          $sql = "SELECT * FROM tbltourpackages ORDER BY Creationdate DESC";
          $query = $dbh->prepare($sql);
          $query->execute();
          $results = $query->fetchAll(PDO::FETCH_OBJ);
          $cnt = 1;
          if($query->rowCount() > 0) {
            foreach($results as $result) { 
              $packageImage = !empty($result->PackageImage) ? 'pacakgeimages/'.htmlentities($result->PackageImage) : '../images/placeholder.svg';
          ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-16 w-20">
                  <img class="h-16 w-20 rounded-lg object-cover" src="<?php echo $packageImage; ?>" alt="Package" onerror="this.src='../images/placeholder.svg'">
                </div>
                <div class="ml-4">
                  <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->PackageName);?></div>
                  <?php if(!empty($result->PackageFetures)) { ?>
                    <div class="text-sm text-gray-500"><?php echo htmlentities(substr($result->PackageFetures, 0, 50)) . (strlen($result->PackageFetures) > 50 ? '...' : ''); ?></div>
                  <?php } ?>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                <?php echo htmlentities($result->PackageType);?>
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
              <div class="flex items-center">
                <i class="fas fa-map-marker-alt text-gray-400 mr-2"></i>
                <?php echo htmlentities($result->PackageLocation);?>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
              $<?php echo number_format($result->PackagePrice);?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
              <?php echo date('M j, Y', strtotime($result->Creationdate));?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex space-x-2">
                <a href="update-package.php?pid=<?php echo $result->PackageId;?>" 
                   class="text-blue-600 hover:text-blue-900" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="manage-packages.php?del=<?php echo $result->PackageId;?>" 
                   onclick="return confirm('Are you sure you want to delete this package?');" 
                   class="text-red-600 hover:text-red-900" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
          <?php $cnt++; } } else { ?>
          <tr>
            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
              <div class="flex flex-col items-center">
                <i class="fas fa-suitcase text-4xl text-gray-300 mb-4"></i>
                <p class="text-lg font-medium">No packages found</p>
                <p class="text-sm">Get started by creating your first tour package</p>
                <a href="create-package.php" class="mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition">
                  <i class="fas fa-plus mr-2"></i>Create Package
                </a>
              </div>
            </td>
          </tr>
          <?php } ?>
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
        $("#packagesTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
    
    $("#typeFilter, #priceFilter").on("change", function() {
        var typeValue = $("#typeFilter").val();
        var priceValue = $("#priceFilter").val();
        
        $("#packagesTable tbody tr").each(function() {
            var row = $(this);
            var type = row.find("td:nth-child(2) span").text();
            var priceText = row.find("td:nth-child(4)").text().replace(/[^0-9]/g, '');
            var price = parseInt(priceText) || 0;
            
            var showRow = true;
            
            if (typeValue && type !== typeValue) showRow = false;
            
            if (priceValue) {
                if (priceValue === "0-500" && (price < 0 || price > 500)) showRow = false;
                if (priceValue === "500-1000" && (price < 500 || price > 1000)) showRow = false;
                if (priceValue === "1000+" && price < 1000) showRow = false;
            }
            
            row.toggle(showRow);
        });
    });
});
</script>
</body>
</html>