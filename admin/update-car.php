<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); exit; }

$msg=''; $error='';

$cid = isset($_GET['cid']) ? intval($_GET['cid']) : 0;
if($cid<=0){ header('location:manage-cars.php'); exit; }

// Fetch car
try {
    $cs = $dbh->prepare("SELECT * FROM tblcarrental WHERE id=:id");
    $cs->bindParam(':id',$cid,PDO::PARAM_INT);
    $cs->execute();
    $car = $cs->fetch(PDO::FETCH_ASSOC);
    if(!$car){ header('location:manage-cars.php'); exit; }
} catch (PDOException $e) { $error = 'Database Error: '.$e->getMessage(); }

// Actions: delete media
if(isset($_GET['delmedia'])){
    $mid = intval($_GET['delmedia']);
    try{
        $q = $dbh->prepare("SELECT MediaPath FROM tblcarrentalmedia WHERE id=:mid AND CarId=:cid");
        $q->bindParam(':mid',$mid,PDO::PARAM_INT);
        $q->bindParam(':cid',$cid,PDO::PARAM_INT);
        $q->execute();
        $mp = $q->fetchColumn();
        if($mp){
            $d = $dbh->prepare("DELETE FROM tblcarrentalmedia WHERE id=:mid AND CarId=:cid");
            $d->bindParam(':mid',$mid,PDO::PARAM_INT);
            $d->bindParam(':cid',$cid,PDO::PARAM_INT);
            $d->execute();
            $file = 'carimages/'.$mp; if(is_file($file)) @unlink($file);
            $msg = 'Image removed successfully';
        }
    } catch(PDOException $e){ $error = 'Database Error: '.$e->getMessage(); }
}

// Save car info
if(isset($_POST['save_car'])){
    $CarName = trim($_POST['carname'] ?? '');
    $CarType = trim($_POST['cartype'] ?? '');
    $SeatingCapacity = (int)($_POST['seatingcapacity'] ?? 0);
    $CarPricePerDay = floatval($_POST['carpriceperday'] ?? 0);
    $FuelType = trim($_POST['fueltype'] ?? '');
    $ModelYear = (int)($_POST['modelyear'] ?? 0);
    $Description = trim($_POST['description'] ?? '');
    $IsActive = isset($_POST['isactive']) ? 1 : 0;
    
    if($CarName==='') { $error='Car name is required'; }
    if($SeatingCapacity < 1) { $error='Seating capacity must be at least 1'; }
    if($CarPricePerDay <= 0) { $error='Price per day must be greater than 0'; }
    
    if(!$error){
        try{
            $u = $dbh->prepare("UPDATE tblcarrental SET CarName=:n, CarType=:t, SeatingCapacity=:s, CarPricePerDay=:p, FuelType=:f, ModelYear=:y, Description=:d, IsActive=:a WHERE id=:id");
            $u->bindParam(':n',$CarName,PDO::PARAM_STR);
            $u->bindParam(':t',$CarType,PDO::PARAM_STR);
            $u->bindParam(':s',$SeatingCapacity,PDO::PARAM_INT);
            $u->bindParam(':p',$CarPricePerDay,PDO::PARAM_STR);
            $u->bindParam(':f',$FuelType,PDO::PARAM_STR);
            $u->bindParam(':y',$ModelYear,PDO::PARAM_INT);
            $u->bindParam(':d',$Description,PDO::PARAM_STR);
            $u->bindParam(':a',$IsActive,PDO::PARAM_INT);
            $u->bindParam(':id',$cid,PDO::PARAM_INT);
            $u->execute();
            $car['CarName']=$CarName; $car['CarType']=$CarType; $car['SeatingCapacity']=$SeatingCapacity; 
            $car['CarPricePerDay']=$CarPricePerDay; $car['FuelType']=$FuelType; $car['ModelYear']=$ModelYear; 
            $car['Description']=$Description; $car['IsActive']=$IsActive;
            $msg = 'Car details updated successfully';
        } catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); }
    }
}

// Upload images
if(isset($_POST['upload_images'])){
    $target_dir = 'carimages/'; if(!is_dir($target_dir)) @mkdir($target_dir,0755,true);
    $allowed = ['jpg','jpeg','png','gif','webp']; $max = 5*1024*1024; $added=0;
    if(isset($_FILES['carmedia']) && !empty($_FILES['carmedia']['name'][0])){
        $count = count($_FILES['carmedia']['name']);
        $cur = 0; $curq = $dbh->prepare("SELECT IFNULL(MAX(DisplayOrder),-1) FROM tblcarrentalmedia WHERE CarId=:cid");
        $curq->bindParam(':cid',$cid,PDO::PARAM_INT); $curq->execute(); $cur = (int)$curq->fetchColumn();
        for($i=0;$i<$count;$i++){
            $name = $_FILES['carmedia']['name'][$i]; if(!$name) continue;
            $tmp  = $_FILES['carmedia']['tmp_name'][$i];
            $size = $_FILES['carmedia']['size'][$i];
            $err  = $_FILES['carmedia']['error'][$i];
            if($err!==UPLOAD_ERR_OK){ $error='Upload error on file: '.$name; break; }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if(!in_array($ext,$allowed)){ $error='Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'; break; }
            if($size>$max){ $error='File too large. Maximum 5MB per image.'; break; }
            $check = @getimagesize($tmp); if($check===false){ $error='Invalid image file: '.$name; break; }
            $base = preg_replace('/[^a-zA-Z0-9-_\\.]/','_', pathinfo($name, PATHINFO_FILENAME));
            $new  = $base.'_'.time().'_'.$i.'.'.$ext;
            if(!move_uploaded_file($tmp, $target_dir.$new)){ $error='Failed to upload: '.$name; break; }
            $cur++;
            $ins = $dbh->prepare("INSERT INTO tblcarrentalmedia(CarId, MediaPath, MediaType, DisplayOrder) VALUES(:cid,:mp,'image',:do)");
            $ins->bindParam(':cid',$cid,PDO::PARAM_INT);
            $ins->bindParam(':mp',$new,PDO::PARAM_STR);
            $ins->bindParam(':do',$cur,PDO::PARAM_INT);
            $ins->execute();
            $added++;
        }
        if($added>0 && !$error){ $msg = "Successfully uploaded $added image(s)"; }
    } else {
        $error = 'Please select at least one image to upload';
    }
}

// Load media list
$media = [];
try{
    $mq = $dbh->prepare("SELECT * FROM tblcarrentalmedia WHERE CarId=:cid ORDER BY DisplayOrder ASC, id ASC");
    $mq->bindParam(':cid',$cid,PDO::PARAM_INT);
    $mq->execute();
    $media = $mq->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e){ $error = 'Database Error: '.$e->getMessage(); }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Update Car</title>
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
.image-preview { position: relative; overflow: hidden; border-radius: 12px; }
.image-preview img { transition: transform 0.3s ease; }
.image-preview:hover img { transform: scale(1.05); }
.delete-btn { position: absolute; top: 8px; right: 8px; background: rgba(239, 68, 68, 0.9); color: white; border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease; }
.delete-btn:hover { background: rgba(220, 38, 38, 1); transform: scale(1.1); }
</style>
</head>
<body>
<?php include('includes/header.php');?>
<?php include('includes/sidebarmenu.php');?>
<div class="main-content">
  <!-- Header -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Update Car</h1>
        <p class="text-gray-600">Edit car details and manage gallery</p>
      </div>
      <a href="manage-cars.php" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Cars
      </a>
    </div>
  </div>

  <!-- Messages -->
  <?php if($error){?>
  <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-6 rounded-r-lg">
    <div class="flex"><div class="ml-3"><p class="text-sm text-red-700"><i class="fas fa-exclamation-circle mr-2"></i><strong>Error:</strong> <?php echo htmlentities($error); ?></p></div></div>
  </div>
  <?php } elseif($msg){?>
  <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6 rounded-r-lg">
    <div class="flex"><div class="ml-3"><p class="text-sm text-green-700"><i class="fas fa-check-circle mr-2"></i><strong>Success:</strong> <?php echo htmlentities($msg); ?></p></div></div>
  </div>
  <?php }?>

  <!-- Car Details Form -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
      <i class="fas fa-car mr-2 text-blue-600"></i>Car Information
    </h2>
    <form method="post" class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Car Name *</label>
          <input type="text" name="carname" value="<?php echo htmlentities($car['CarName']);?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Car Type *</label>
          <select name="cartype" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">Select Type</option>
            <option value="SUV" <?php echo ($car['CarType']=='SUV')?'selected':'';?>>SUV</option>
            <option value="Sedan" <?php echo ($car['CarType']=='Sedan')?'selected':'';?>>Sedan</option>
            <option value="Hatchback" <?php echo ($car['CarType']=='Hatchback')?'selected':'';?>>Hatchback</option>
            <option value="Coupe" <?php echo ($car['CarType']=='Coupe')?'selected':'';?>>Coupe</option>
            <option value="Convertible" <?php echo ($car['CarType']=='Convertible')?'selected':'';?>>Convertible</option>
            <option value="Minivan" <?php echo ($car['CarType']=='Minivan')?'selected':'';?>>Minivan</option>
            <option value="Pickup" <?php echo ($car['CarType']=='Pickup')?'selected':'';?>>Pickup Truck</option>
            <option value="Luxury" <?php echo ($car['CarType']=='Luxury')?'selected':'';?>>Luxury</option>
          </select>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Seating Capacity *</label>
          <input type="number" name="seatingcapacity" value="<?php echo htmlentities($car['SeatingCapacity']);?>" min="1" max="50" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Price Per Day ($) *</label>
          <input type="number" step="0.01" name="carpriceperday" value="<?php echo htmlentities($car['CarPricePerDay']);?>" min="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Fuel Type</label>
          <select name="fueltype" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">Select Fuel</option>
            <option value="Petrol" <?php echo ($car['FuelType']=='Petrol')?'selected':'';?>>Petrol</option>
            <option value="Diesel" <?php echo ($car['FuelType']=='Diesel')?'selected':'';?>>Diesel</option>
            <option value="Electric" <?php echo ($car['FuelType']=='Electric')?'selected':'';?>>Electric</option>
            <option value="Hybrid" <?php echo ($car['FuelType']=='Hybrid')?'selected':'';?>>Hybrid</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Model Year</label>
          <input type="number" name="modelyear" value="<?php echo htmlentities($car['ModelYear']);?>" min="1990" max="2030" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Enter car description..."><?php echo htmlentities($car['Description']);?></textarea>
      </div>
      
      <div class="flex items-center">
        <input type="checkbox" name="isactive" id="isactive" <?php echo (isset($car['IsActive']) && $car['IsActive']) ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
        <label for="isactive" class="ml-2 block text-sm text-gray-700">Active (Available for booking)</label>
      </div>
      
      <div class="flex space-x-4">
        <button type="submit" name="save_car" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-save mr-2"></i>Update Car
        </button>
        <a href="manage-cars.php" class="inline-flex items-center px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
          <i class="fas fa-times mr-2"></i>Cancel
        </a>
      </div>
    </form>
  </div>

  <!-- Car Gallery -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
      <i class="fas fa-images mr-2 text-green-600"></i>Car Gallery
      <span class="ml-2 text-sm font-normal text-gray-500">(<?php echo count($media); ?> images)</span>
    </h2>
    
    <?php if(count($media) > 0){ ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8">
      <?php foreach($media as $m){ ?>
      <div class="image-preview bg-gray-100 aspect-square">
        <img src="carimages/<?php echo htmlentities($m['MediaPath']);?>" alt="Car Image" class="w-full h-full object-cover" onerror="this.src='../images/placeholder.svg'">
        <button onclick="deleteImage(<?php echo $m['id']; ?>)" class="delete-btn" title="Delete Image">
          <i class="fas fa-trash text-xs"></i>
        </button>
      </div>
      <?php } ?>
    </div>
    <?php } else { ?>
    <div class="text-center py-12 text-gray-500">
      <i class="fas fa-image text-4xl mb-4"></i>
      <p>No images uploaded yet</p>
    </div>
    <?php } ?>
    
    <!-- Upload Form -->
    <div class="border-t border-gray-200 pt-6">
      <h3 class="text-md font-medium text-gray-900 mb-4">Add New Images</h3>
      <form method="post" enctype="multipart/form-data" class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Select Images</label>
          <input type="file" name="carmedia[]" multiple accept="image/*" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
          <p class="text-sm text-gray-500 mt-2">
            <i class="fas fa-info-circle mr-1"></i>
            Maximum 5MB per image. Supported formats: JPG, PNG, GIF, WEBP
          </p>
        </div>
        <button type="submit" name="upload_images" class="inline-flex items-center px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-upload mr-2"></i>Upload Images
        </button>
      </form>
    </div>
  </div>
  
  <!-- Footer -->
  <div class="mt-6 text-center text-sm text-gray-500">
    <p>&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>

<script>
function deleteImage(imageId) {
  if(confirm('Are you sure you want to delete this image?')) {
    window.location.href = 'update-car.php?cid=<?php echo $cid; ?>&delmedia=' + imageId;
  }
}

// Form validation
$(document).ready(function() {
  $('form').on('submit', function(e) {
    const carName = $('input[name="carname"]').val().trim();
    const seatingCapacity = parseInt($('input[name="seatingcapacity"]').val());
    const pricePerDay = parseFloat($('input[name="carpriceperday"]').val());
    
    if(!carName) {
      alert('Car name is required');
      e.preventDefault();
      return false;
    }
    
    if(seatingCapacity < 1 || seatingCapacity > 50) {
      alert('Seating capacity must be between 1 and 50');
      e.preventDefault();
      return false;
    }
    
    if(pricePerDay <= 0) {
      alert('Price per day must be greater than 0');
      e.preventDefault();
      return false;
    }
  });
});
</script>
</body>
</html>