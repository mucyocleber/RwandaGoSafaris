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
    $sql = "DELETE FROM tblcarrental WHERE id=:delid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':delid',$delid,PDO::PARAM_STR);
    $query->execute();
    $msg="Car deleted successfully";
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Manage Cars</title>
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
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Manage Car Rentals</h1>
    <p class="text-gray-600">Manage your vehicle rental fleet</p>
  </div>
  
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <?php if(isset($error) && $error){?>
    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6">
      <div class="flex"><div class="ml-3"><p class="text-sm text-red-700"><strong>ERROR:</strong> <?php echo htmlentities($error); ?></p></div></div>
    </div>
    <?php } else if(isset($msg) && $msg){?>
    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
      <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><strong>SUCCESS:</strong> <?php echo htmlentities($msg); ?></p></div></div>
    </div>
    <?php }?>
    
    <div class="p-6 border-b border-gray-200">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <a href="create-car.php" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-plus mr-2"></i>Add New Car
        </a>
        <div class="relative">
          <input type="text" id="searchInput" placeholder="Search cars..." class="w-full sm:w-64 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
          <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </div>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200" id="carsTable">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Car Name</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Seats</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Day</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
<?php 
$sql = "SELECT c.*, (SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = c.id ORDER BY DisplayOrder LIMIT 1) as MediaPath FROM tblcarrental c ORDER BY c.SortOrder ASC, c.CreationDate DESC";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
$cnt = 1;
if($query->rowCount() > 0) {
    foreach($results as $result) { 
        $carImage = !empty($result->MediaPath) ? 'carimages/'.htmlentities($result->MediaPath) : '../images/placeholder.svg';
?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlentities($cnt);?></td>
            <td class="px-6 py-4 whitespace-nowrap">
              <img src="<?php echo $carImage; ?>" alt="Car Image" class="w-16 h-12 object-cover rounded-lg" onerror="this.src='../images/placeholder.svg'">
            </td>
            <td class="px-6 py-4">
              <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($result->CarName);?></div>
              <?php if(!empty($result->Description)) { ?>
                <div class="text-sm text-gray-500"><?php echo htmlentities(substr($result->Description, 0, 50)) . (strlen($result->Description) > 50 ? '...' : ''); ?></div>
              <?php } ?>
              <div class="text-xs text-gray-400 mt-1">
                <?php echo htmlentities($result->FuelType ?? 'Petrol'); ?> • <?php echo htmlentities($result->ModelYear ?? '2020'); ?>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"><?php echo htmlentities($result->CarType);?></span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlentities($result->SeatingCapacity);?> seats</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">$<?php echo number_format($result->CarPricePerDay, 2);?></div>
              <div class="text-sm text-gray-500">per day</div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <?php $isActive = isset($result->IsActive) ? $result->IsActive : 1; ?>
              <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full <?php echo $isActive ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $isActive ? 'Active' : 'Inactive'; ?>
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?php echo htmlentities(date('M j, Y', strtotime($result->CreationDate)));?></td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex space-x-2">
                <a href="update-car.php?cid=<?php echo $result->id;?>" class="text-blue-600 hover:text-blue-900" title="Edit">
                  <i class="fas fa-edit"></i>
                </a>
                <a href="manage-cars.php?del=<?php echo $result->id;?>" onclick="return confirm('Do you want to delete this car?');" class="text-red-600 hover:text-red-900" title="Delete">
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
        $("#carsTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>
</body>
</html>