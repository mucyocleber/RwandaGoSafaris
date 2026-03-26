<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); exit; }

$msg=''; $error='';

$hid = isset($_GET['hid']) ? intval($_GET['hid']) : 0;
if($hid<=0){ header('location:manage-hotels.php'); exit; }

// Fetch hotel
try {
    $hs = $dbh->prepare("SELECT * FROM tblhotels WHERE id=:id");
    $hs->bindParam(':id',$hid,PDO::PARAM_INT);
    $hs->execute();
    $hotel = $hs->fetch(PDO::FETCH_ASSOC);
    if(!$hotel){ header('location:manage-hotels.php'); exit; }
} catch (PDOException $e) { $error = 'Database Error: '.$e->getMessage(); }

// Actions: set default image
if(isset($_GET['set_default'])){
    $mid = intval($_GET['set_default']);
    try{
        $q = $dbh->prepare("SELECT MediaPath FROM tblhotelmedia WHERE id=:mid AND HotelId=:hid");
        $q->bindParam(':mid',$mid,PDO::PARAM_INT);
        $q->bindParam(':hid',$hid,PDO::PARAM_INT);
        $q->execute();
        $mp = $q->fetchColumn();
        if($mp){
            $u = $dbh->prepare("UPDATE tblhotels SET DefaultImage=:img WHERE id=:hid");
            $u->bindParam(':img',$mp,PDO::PARAM_STR);
            $u->bindParam(':hid',$hid,PDO::PARAM_INT);
            $u->execute();
            $hotel['DefaultImage'] = $mp;
            $msg = 'Default image updated successfully';
        }
    } catch(PDOException $e){ $error = 'Database Error: '.$e->getMessage(); }
}

// Actions: delete media
if(isset($_GET['delmedia'])){
    $mid = intval($_GET['delmedia']);
    try{
        $q = $dbh->prepare("SELECT MediaPath FROM tblhotelmedia WHERE id=:mid AND HotelId=:hid");
        $q->bindParam(':mid',$mid,PDO::PARAM_INT);
        $q->bindParam(':hid',$hid,PDO::PARAM_INT);
        $q->execute();
        $mp = $q->fetchColumn();
        if($mp){
            $d = $dbh->prepare("DELETE FROM tblhotelmedia WHERE id=:mid AND HotelId=:hid");
            $d->bindParam(':mid',$mid,PDO::PARAM_INT);
            $d->bindParam(':hid',$hid,PDO::PARAM_INT);
            $d->execute();
            if(!empty($hotel['DefaultImage']) && $hotel['DefaultImage']===$mp){
                $c = $dbh->prepare("UPDATE tblhotels SET DefaultImage=NULL WHERE id=:hid");
                $c->bindParam(':hid',$hid,PDO::PARAM_INT);
                $c->execute();
                $hotel['DefaultImage'] = null;
            }
            $file = 'hotelimages/'.$mp; if(is_file($file)) @unlink($file);
            $msg = 'Image removed successfully';
        }
    } catch(PDOException $e){ $error = 'Database Error: '.$e->getMessage(); }
}

// Save hotel info
if(isset($_POST['save_hotel'])){
    $HotelName     = trim($_POST['hotelname'] ?? '');
    $HotelLocation = trim($_POST['hotellocation'] ?? '');
    $StarRating    = (int)($_POST['starrating'] ?? 0);
    $Summary       = trim($_POST['summary'] ?? '');
    $Description   = trim($_POST['description'] ?? '');
    $IsActive      = isset($_POST['isactive']) ? 1 : 0;
    
    if($HotelName==='') { $error='Hotel name is required'; }
    if($HotelLocation==='') { $error='Hotel location is required'; }
    if($StarRating < 0 || $StarRating > 5) { $error='Star rating must be between 0 and 5'; }
    
    if(!$error){
        try{
            $u = $dbh->prepare("UPDATE tblhotels SET HotelName=:n, HotelLocation=:l, StarRating=:s, Summary=:sm, Description=:d, IsActive=:a WHERE id=:id");
            $u->bindParam(':n',$HotelName,PDO::PARAM_STR);
            $u->bindParam(':l',$HotelLocation,PDO::PARAM_STR);
            $u->bindParam(':s',$StarRating,PDO::PARAM_INT);
            $u->bindParam(':sm',$Summary,PDO::PARAM_STR);
            $u->bindParam(':d',$Description,PDO::PARAM_STR);
            $u->bindParam(':a',$IsActive,PDO::PARAM_INT);
            $u->bindParam(':id',$hid,PDO::PARAM_INT);
            $u->execute();
            $hotel['HotelName']=$HotelName; $hotel['HotelLocation']=$HotelLocation; $hotel['StarRating']=$StarRating; 
            $hotel['Summary']=$Summary; $hotel['Description']=$Description; $hotel['IsActive']=$IsActive;
            $msg = 'Hotel details updated successfully';
        } catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); }
    }
}

// Upload images
if(isset($_POST['upload_images'])){
    $target_dir = 'hotelimages/'; if(!is_dir($target_dir)) @mkdir($target_dir,0755,true);
    $allowed = ['jpg','jpeg','png','gif','webp']; $max = 5*1024*1024; $added=0;
    if(isset($_FILES['hotelmedia']) && !empty($_FILES['hotelmedia']['name'][0])){
        $count = count($_FILES['hotelmedia']['name']);
        $cur = 0; $curq = $dbh->prepare("SELECT IFNULL(MAX(DisplayOrder),-1) FROM tblhotelmedia WHERE HotelId=:hid");
        $curq->bindParam(':hid',$hid,PDO::PARAM_INT); $curq->execute(); $cur = (int)$curq->fetchColumn();
        for($i=0;$i<$count;$i++){
            $name = $_FILES['hotelmedia']['name'][$i]; if(!$name) continue;
            $tmp  = $_FILES['hotelmedia']['tmp_name'][$i];
            $size = $_FILES['hotelmedia']['size'][$i];
            $err  = $_FILES['hotelmedia']['error'][$i];
            if($err!==UPLOAD_ERR_OK){ $error='Upload error on file: '.$name; break; }
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if(!in_array($ext,$allowed)){ $error='Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'; break; }
            if($size>$max){ $error='File too large. Maximum 5MB per image.'; break; }
            $check = @getimagesize($tmp); if($check===false){ $error='Invalid image file: '.$name; break; }
            $base = preg_replace('/[^a-zA-Z0-9-_\.]/','_', pathinfo($name, PATHINFO_FILENAME));
            $new  = $base.'_'.time().'_'.$i.'.'.$ext;
            if(!move_uploaded_file($tmp, $target_dir.$new)){ $error='Failed to upload: '.$name; break; }
            $cur++;
            $ins = $dbh->prepare("INSERT INTO tblhotelmedia(HotelId, MediaPath, DisplayOrder) VALUES(:hid,:mp,:do)");
            $ins->bindParam(':hid',$hid,PDO::PARAM_INT);
            $ins->bindParam(':mp',$new,PDO::PARAM_STR);
            $ins->bindParam(':do',$cur,PDO::PARAM_INT);
            $ins->execute();
            $added++;
            if(empty($hotel['DefaultImage'])){
                $set = $dbh->prepare("UPDATE tblhotels SET DefaultImage=:mp WHERE id=:hid");
                $set->bindParam(':mp',$new,PDO::PARAM_STR); $set->bindParam(':hid',$hid,PDO::PARAM_INT); $set->execute();
                $hotel['DefaultImage']=$new;
            }
        }
        if($added>0 && !$error){ $msg = "Successfully uploaded $added image(s)"; }
    } else {
        $error = 'Please select at least one image to upload';
    }
}

// Load media list
$media = [];
try{
    $mq = $dbh->prepare("SELECT * FROM tblhotelmedia WHERE HotelId=:hid ORDER BY DisplayOrder ASC, id ASC");
    $mq->bindParam(':hid',$hid,PDO::PARAM_INT);
    $mq->execute();
    $media = $mq->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e){ $error = 'Database Error: '.$e->getMessage(); }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Update Hotel</title>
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
.action-btn { position: absolute; top: 8px; color: white; border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s ease; }
.default-btn { right: 48px; background: rgba(34, 197, 94, 0.9); }
.default-btn:hover { background: rgba(22, 163, 74, 1); transform: scale(1.1); }
.delete-btn { right: 8px; background: rgba(239, 68, 68, 0.9); }
.delete-btn:hover { background: rgba(220, 38, 38, 1); transform: scale(1.1); }
.default-badge { position: absolute; top: 8px; left: 8px; background: rgba(34, 197, 94, 0.9); color: white; padding: 4px 8px; border-radius: 12px; font-size: 10px; font-weight: 600; }
.star-rating { display: flex; gap: 2px; }
.star { color: #d1d5db; cursor: pointer; transition: color 0.2s; }
.star.active, .star:hover { color: #fbbf24; }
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
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Update Hotel</h1>
        <p class="text-gray-600">Edit hotel details and manage gallery</p>
      </div>
      <div class="flex space-x-3">
        <a href="hotel-rooms.php?hid=<?php echo $hid; ?>" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-bed mr-2"></i>Manage Rooms
        </a>
        <a href="manage-hotels.php" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
          <i class="fas fa-arrow-left mr-2"></i>Back to Hotels
        </a>
      </div>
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

  <!-- Hotel Details Form -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
      <i class="fas fa-hotel mr-2 text-blue-600"></i>Hotel Information
    </h2>
    <form method="post" class="space-y-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Hotel Name *</label>
          <input type="text" name="hotelname" value="<?php echo htmlentities($hotel['HotelName']);?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
          <input type="text" name="hotellocation" value="<?php echo htmlentities($hotel['HotelLocation']);?>" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Star Rating</label>
          <div class="star-rating" id="starRating">
            <?php for($i=1;$i<=5;$i++){ ?>
            <i class="fas fa-star star <?php echo ($i <= (int)$hotel['StarRating']) ? 'active' : ''; ?>" data-rating="<?php echo $i; ?>"></i>
            <?php } ?>
          </div>
          <input type="hidden" name="starrating" id="starRatingInput" value="<?php echo (int)$hotel['StarRating']; ?>">
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">Summary</label>
          <input type="text" name="summary" maxlength="255" value="<?php echo htmlentities($hotel['Summary']);?>" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Brief hotel summary...">
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
        <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Detailed hotel description..."><?php echo htmlentities($hotel['Description']);?></textarea>
      </div>
      
      <div class="flex items-center">
        <input type="checkbox" name="isactive" id="isactive" <?php echo (isset($hotel['IsActive']) && $hotel['IsActive']) ? 'checked' : ''; ?> class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
        <label for="isactive" class="ml-2 block text-sm text-gray-700">Active (Available for booking)</label>
      </div>
      
      <div class="flex space-x-4">
        <button type="submit" name="save_hotel" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-save mr-2"></i>Update Hotel
        </button>
        <a href="manage-hotels.php" class="inline-flex items-center px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
          <i class="fas fa-times mr-2"></i>Cancel
        </a>
      </div>
    </form>
  </div>

  <!-- Hotel Gallery -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
      <i class="fas fa-images mr-2 text-green-600"></i>Hotel Gallery
      <span class="ml-2 text-sm font-normal text-gray-500">(<?php echo count($media); ?> images)</span>
      <?php if(!empty($hotel['DefaultImage'])){ ?>
      <span class="ml-4 text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Featured: <?php echo htmlentities(basename($hotel['DefaultImage'])); ?></span>
      <?php } ?>
    </h2>
    
    <?php if(count($media) > 0){ ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8">
      <?php foreach($media as $m){ 
        $isDef = (!empty($hotel['DefaultImage']) && $hotel['DefaultImage']===$m['MediaPath']); 
      ?>
      <div class="image-preview bg-gray-100 aspect-square">
        <img src="hotelimages/<?php echo htmlentities($m['MediaPath']);?>" alt="Hotel Image" class="w-full h-full object-cover" onerror="this.src='../images/placeholder.svg'">
        <?php if($isDef){ ?>
        <div class="default-badge">Featured</div>
        <?php } else { ?>
        <button onclick="setDefault(<?php echo $m['id']; ?>)" class="action-btn default-btn" title="Set as Featured">
          <i class="fas fa-star text-xs"></i>
        </button>
        <?php } ?>
        <button onclick="deleteImage(<?php echo $m['id']; ?>)" class="action-btn delete-btn" title="Delete Image">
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
          <input type="file" name="hotelmedia[]" multiple accept="image/*" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent">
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
// Star rating functionality
$(document).ready(function() {
  $('.star').on('click', function() {
    const rating = $(this).data('rating');
    $('#starRatingInput').val(rating);
    $('.star').removeClass('active');
    for(let i = 1; i <= rating; i++) {
      $(`.star[data-rating="${i}"]`).addClass('active');
    }
  });
  
  $('.star').on('mouseenter', function() {
    const rating = $(this).data('rating');
    $('.star').removeClass('active');
    for(let i = 1; i <= rating; i++) {
      $(`.star[data-rating="${i}"]`).addClass('active');
    }
  });
  
  $('#starRating').on('mouseleave', function() {
    const currentRating = $('#starRatingInput').val();
    $('.star').removeClass('active');
    for(let i = 1; i <= currentRating; i++) {
      $(`.star[data-rating="${i}"]`).addClass('active');
    }
  });
});

function setDefault(imageId) {
  if(confirm('Set this image as the featured hotel image?')) {
    window.location.href = 'update-hotel.php?hid=<?php echo $hid; ?>&set_default=' + imageId;
  }
}

function deleteImage(imageId) {
  if(confirm('Are you sure you want to delete this image?')) {
    window.location.href = 'update-hotel.php?hid=<?php echo $hid; ?>&delmedia=' + imageId;
  }
}

// Form validation
$(document).ready(function() {
  $('form').on('submit', function(e) {
    const hotelName = $('input[name="hotelname"]').val().trim();
    const hotelLocation = $('input[name="hotellocation"]').val().trim();
    
    if(!hotelName) {
      alert('Hotel name is required');
      e.preventDefault();
      return false;
    }
    
    if(!hotelLocation) {
      alert('Hotel location is required');
      e.preventDefault();
      return false;
    }
  });
});
</script>
</body>
</html>