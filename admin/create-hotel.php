<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) {	
    header('location:index.php');
    exit;
}

if(isset($_POST['submit'])) {
    $hotelname = $_POST['hotelname'];
    $hotellocation = $_POST['hotellocation'];
    $hoteldescription = $_POST['hoteldescription'];
    $summary = $_POST['summary'];
    $description = $_POST['description'];
    $pricepernight = $_POST['pricepernight'];
    $starrating = $_POST['starrating'];
    $sortorder = $_POST['sortorder'];
    
    $sql = "INSERT INTO tblhotels(HotelName, HotelLocation, HotelDescription, Summary, Description, HotelPricePerNight, StarRating, SortOrder) 
            VALUES(:hotelname, :hotellocation, :hoteldescription, :summary, :description, :pricepernight, :starrating, :sortorder)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':hotelname', $hotelname, PDO::PARAM_STR);
    $query->bindParam(':hotellocation', $hotellocation, PDO::PARAM_STR);
    $query->bindParam(':hoteldescription', $hoteldescription, PDO::PARAM_STR);
    $query->bindParam(':summary', $summary, PDO::PARAM_STR);
    $query->bindParam(':description', $description, PDO::PARAM_STR);
    $query->bindParam(':pricepernight', $pricepernight, PDO::PARAM_STR);
    $query->bindParam(':starrating', $starrating, PDO::PARAM_INT);
    $query->bindParam(':sortorder', $sortorder, PDO::PARAM_INT);
    $query->execute();
    $lastInsertId = $dbh->lastInsertId();
    
    if($lastInsertId) {
        // Handle multiple image uploads
        if(!empty($_FILES['hotelimages']['name'][0])) {
            $uploadDir = 'hotelimages/';
            $displayOrder = 0;
            
            foreach($_FILES['hotelimages']['name'] as $key => $filename) {
                if(!empty($filename)) {
                    $fileExt = pathinfo($filename, PATHINFO_EXTENSION);
                    $newFilename = time() . '_' . $displayOrder . '.' . $fileExt;
                    $targetPath = $uploadDir . $newFilename;
                    
                    if(move_uploaded_file($_FILES['hotelimages']['tmp_name'][$key], $targetPath)) {
                        $sql = "INSERT INTO tblhotelmedia(HotelId, MediaPath, MediaType, DisplayOrder) VALUES(:hotelid, :mediapath, 'image', :displayorder)";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':hotelid', $lastInsertId, PDO::PARAM_INT);
                        $query->bindParam(':mediapath', $newFilename, PDO::PARAM_STR);
                        $query->bindParam(':displayorder', $displayOrder, PDO::PARAM_INT);
                        $query->execute();
                        $displayOrder++;
                    }
                }
            }
        }
        $msg = "Hotel created successfully";
    } else {
        $error = "Something went wrong. Please try again";
    }
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Create Hotel</title>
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
.star-rating { display: flex; gap: 4px; }
.star-rating input[type="radio"] { display: none; }
.star-rating label { font-size: 20px; color: #d1d5db; cursor: pointer; transition: color 0.2s; }
.star-rating label:hover, .star-rating label.active { color: #fbbf24; }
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
          <i class="fas fa-building text-purple-600 mr-3"></i>Create New Hotel
        </h1>
        <p class="text-gray-600">Add a new hotel to your accommodation listings</p>
      </div>
      <a href="manage-hotels.php" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition">
        <i class="fas fa-arrow-left mr-2"></i>Back to Hotels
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
          <label class="block text-sm font-medium text-gray-700 mb-2">Hotel Name *</label>
          <input type="text" name="hotelname" placeholder="Enter hotel name" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
          <input type="text" name="hotellocation" placeholder="Enter hotel location" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Price per Night ($) *</label>
          <input type="number" step="0.01" name="pricepernight" placeholder="0.00" required
                 class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Star Rating *</label>
          <div class="star-rating">
            <input type="radio" name="starrating" value="1" id="star1" required>
            <label for="star1" class="fas fa-star"></label>
            <input type="radio" name="starrating" value="2" id="star2">
            <label for="star2" class="fas fa-star"></label>
            <input type="radio" name="starrating" value="3" id="star3">
            <label for="star3" class="fas fa-star"></label>
            <input type="radio" name="starrating" value="4" id="star4">
            <label for="star4" class="fas fa-star"></label>
            <input type="radio" name="starrating" value="5" id="star5">
            <label for="star5" class="fas fa-star"></label>
          </div>
          <p class="text-sm text-gray-500 mt-1">Click to select rating</p>
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
        <input type="number" name="sortorder" value="0" placeholder="Display order (0 = first)"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
        <p class="text-sm text-gray-500 mt-1">Lower numbers appear first</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Hotel Summary</label>
        <textarea name="summary" rows="3" placeholder="Brief hotel summary for listings"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Hotel Description</label>
        <textarea name="hoteldescription" rows="4" placeholder="Basic hotel description"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Detailed Description</label>
        <textarea name="description" rows="6" placeholder="Detailed description with amenities, features, etc."
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Hotel Images</label>
        <input type="file" name="hotelimages[]" multiple accept="image/*" onchange="previewImages(this)"
               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
        <p class="text-sm text-gray-500 mt-1">Select multiple images. First image will be the main image.</p>
        <div id="imagePreview" class="flex flex-wrap gap-2 mt-3"></div>
      </div>
      
      <div class="flex flex-col sm:flex-row gap-4 pt-6">
        <button type="submit" name="submit" 
                class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium transition">
          <i class="fas fa-building mr-2"></i>Create Hotel
        </button>
        <a href="manage-hotels.php" 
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
$(document).ready(function() {
    $('.star-rating label').click(function() {
        var rating = $(this).prev('input').val();
        $('.star-rating label').removeClass('active');
        for(var i = 1; i <= rating; i++) {
            $('#star' + i).next('label').addClass('active');
        }
    });
    
    $('.star-rating label').hover(function() {
        var rating = $(this).prev('input').val();
        $('.star-rating label').removeClass('active');
        for(var i = 1; i <= rating; i++) {
            $('#star' + i).next('label').addClass('active');
        }
    });
});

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
</script>
</body>
</html>