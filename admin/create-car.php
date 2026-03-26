<?php
session_start();
error_reporting(0);
include('includes/config.php');

$error = '';
$msg = '';
if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

if(isset($_POST['submit'])) {
    $carname = $_POST['carname'];
    $cartype = $_POST['cartype'];
    $seatingcapacity = $_POST['seatingcapacity'];
    $carpriceperday = $_POST['carpriceperday'];
    $fueltype = $_POST['fueltype'];
    $modelyear = $_POST['modelyear'];
    $description = $_POST['description'];
    $carfeatures = $_POST['carfeatures'];
    $sortorder = $_POST['sortorder'];
    $isactive = isset($_POST['isactive']) ? 1 : 0;
    
    // Create car routes table if it doesn't exist
    try {
        $dbh->exec("CREATE TABLE IF NOT EXISTS tblcarroutes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            car_id INT NOT NULL,
            from_location VARCHAR(255) NOT NULL,
            to_location VARCHAR(255) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (car_id) REFERENCES tblcarrental(id) ON DELETE CASCADE
        )");
    } catch(Exception $e) {}
    
    $sql = "INSERT INTO tblcarrental(CarName, CarType, SeatingCapacity, CarPricePerDay, FuelType, ModelYear, Description, CarFeatures, SortOrder, IsActive) VALUES(:carname, :cartype, :seatingcapacity, :carpriceperday, :fueltype, :modelyear, :description, :carfeatures, :sortorder, :isactive)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':carname', $carname, PDO::PARAM_STR);
    $query->bindParam(':cartype', $cartype, PDO::PARAM_STR);
    $query->bindParam(':seatingcapacity', $seatingcapacity, PDO::PARAM_INT);
    $query->bindParam(':carpriceperday', $carpriceperday, PDO::PARAM_STR);
    $query->bindParam(':fueltype', $fueltype, PDO::PARAM_STR);
    $query->bindParam(':modelyear', $modelyear, PDO::PARAM_INT);
    $query->bindParam(':description', $description, PDO::PARAM_STR);
    $query->bindParam(':carfeatures', $carfeatures, PDO::PARAM_STR);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->bindParam(':isactive', $isactive, PDO::PARAM_INT);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    
    if($lastInsertId) {
        // Handle route pricing
        if(isset($_POST['from_location']) && is_array($_POST['from_location'])) {
            for($i = 0; $i < count($_POST['from_location']); $i++) {
                $from = trim($_POST['from_location'][$i]);
                $to = trim($_POST['to_location'][$i]);
                $price = trim($_POST['route_price'][$i]);
                
                if(!empty($from) && !empty($to) && !empty($price)) {
                    $routeSql = "INSERT INTO tblcarroutes(car_id, from_location, to_location, price) VALUES(:car_id, :from_location, :to_location, :price)";
                    $routeQuery = $dbh->prepare($routeSql);
                    $routeQuery->bindParam(':car_id', $lastInsertId, PDO::PARAM_INT);
                    $routeQuery->bindParam(':from_location', $from, PDO::PARAM_STR);
                    $routeQuery->bindParam(':to_location', $to, PDO::PARAM_STR);
                    $routeQuery->bindParam(':price', $price, PDO::PARAM_STR);
                    $routeQuery->execute();
                }
            }
        }
        
        // Handle multiple image uploads
        if(!empty($_FILES['carimages']['name'][0])) {
            $uploadDir = 'carimages/';
            $displayOrder = 0;
            
            foreach($_FILES['carimages']['name'] as $key => $filename) {
                if(!empty($filename)) {
                    $extension = pathinfo($filename, PATHINFO_EXTENSION);
                    $newFilename = time() . '_' . $displayOrder . '.' . $extension;
                    $targetPath = $uploadDir . $newFilename;
                    
                    if(move_uploaded_file($_FILES['carimages']['tmp_name'][$key], $targetPath)) {
                        $sql = "INSERT INTO tblcarrentalmedia(CarId, MediaPath, MediaType, DisplayOrder) VALUES(:carid, :mediapath, 'image', :displayorder)";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':carid', $lastInsertId, PDO::PARAM_INT);
                        $query->bindParam(':mediapath', $newFilename, PDO::PARAM_STR);
                        $query->bindParam(':displayorder', $displayOrder, PDO::PARAM_INT);
                        $query->execute();
                        $displayOrder++;
                    }
                }
            }
        }
        $msg = "Car created successfully";
    } else {
        $error = "Something went wrong. Please try again";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Car</title>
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
          <i class="fas fa-car text-blue-600 mr-3"></i>Create New Car
        </h1>
        <p class="text-gray-600">Add a new vehicle to your rental fleet</p>
      </div>
      <a href="manage-cars.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Cars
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
          <label class="block text-sm font-medium text-gray-700 mb-2">Car Name *</label>
          <input type="text" name="carname" placeholder="e.g. Toyota Land Cruiser V8" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Car Type *</label>
          <select name="cartype" required
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Select Car Type</option>
            <option value="SUV">SUV</option>
            <option value="Sedan">Sedan</option>
            <option value="Van">Van</option>
            <option value="Minibus">Minibus</option>
            <option value="Coaster">Coaster</option>
            <option value="4WD">4WD</option>
            <option value="Luxury">Luxury</option>
            <option value="Safari Vehicle">Safari Vehicle</option>
            <option value="Tour Bus">Tour Bus</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Seating Capacity *</label>
          <input type="number" name="seatingcapacity" placeholder="Number of seats" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Default Price per Day ($) *</label>
          <input type="number" step="0.01" name="carpriceperday" placeholder="0.00" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <p class="text-sm text-gray-500 mt-1">Default price when no specific route is selected</p>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
          <select name="fueltype"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">Select Fuel Type</option>
            <option value="Petrol">Petrol</option>
            <option value="Diesel">Diesel</option>
            <option value="Hybrid">Hybrid</option>
            <option value="Electric">Electric</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Model Year</label>
          <input type="number" name="modelyear" placeholder="2024" min="2000" max="2030"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="3" placeholder="Car description and specifications"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Car Features</label>
        <textarea name="carfeatures" rows="3" placeholder="e.g. Air Conditioning, GPS, Bluetooth, Leather Seats"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
          <input type="number" name="sortorder" value="0" placeholder="Display order (0 = first)"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <p class="text-sm text-gray-500 mt-1">Lower numbers appear first</p>
        </div>
        
        <div class="flex items-center">
          <input type="checkbox" name="isactive" id="isactive" checked
                 class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
          <label for="isactive" class="ml-2 block text-sm text-gray-700">Active (visible to customers)</label>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Car Images</label>
          <input type="file" name="carimages[]" multiple accept="image/*" onchange="previewImages(this)"
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
          <p class="text-sm text-gray-500 mt-1">Select multiple images. First image will be the main image.</p>
        </div>
      </div>
      
      <div id="imagePreview" class="flex flex-wrap gap-2 mt-3"></div>
      
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <h3 class="text-lg font-semibold text-blue-900 mb-3 flex items-center">
          <i class="fas fa-route mr-2"></i>Route-Based Pricing
        </h3>
        <p class="text-sm text-gray-600 mb-4">Set total price for specific routes (replaces default price for these routes)</p>
        
        <div id="routesContainer">
          <div class="route-item bg-white p-4 rounded-lg border border-gray-200 mb-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">From Location</label>
                <input type="text" name="from_location[]" placeholder="e.g. Kigali Airport"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">To Location</label>
                <input type="text" name="to_location[]" placeholder="e.g. City Center"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Total Price ($)</label>
                <input type="number" step="0.01" name="route_price[]" placeholder="0.00"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-xs text-gray-500 mt-1">Complete price for this route</p>
              </div>
              <div>
                <button type="button" onclick="removeRoute(this)" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                  <i class="fas fa-trash"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
        
        <button type="button" onclick="addRoute()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
          <i class="fas fa-plus mr-2"></i>Add Route
        </button>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-car mr-2"></i>Create Car
        </button>
        <a href="manage-cars.php" 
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

<script>
let routeIndex = 1;

function previewImages(input) {
    var preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    
    if (input.files) {
        for (var i = 0; i < input.files.length; i++) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.createElement('img');
                img.className = 'w-20 h-16 object-cover rounded border-2 border-gray-300';
                img.src = e.target.result;
                preview.appendChild(img);
            }
            reader.readAsDataURL(input.files[i]);
        }
    }
}

function addRoute() {
    const container = document.getElementById('routesContainer');
    const routeHtml = `
        <div class="route-item bg-white p-4 rounded-lg border border-gray-200 mb-3">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">From Location</label>
                    <input type="text" name="from_location[]" placeholder="e.g. Kigali Airport"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">To Location</label>
                    <input type="text" name="to_location[]" placeholder="e.g. City Center"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Price ($)</label>
                    <input type="number" step="0.01" name="route_price[]" placeholder="0.00"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-500 mt-1">Complete price for this route</p>
                </div>
                <div>
                    <button type="button" onclick="removeRoute(this)" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-lg">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', routeHtml);
}

function removeRoute(button) {
    const routeItem = button.closest('.route-item');
    if (document.querySelectorAll('.route-item').length > 1) {
        routeItem.remove();
    } else {
        alert('At least one route is required');
    }
}
</script>
</body>
</html>