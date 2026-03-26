<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0){ header('location:index.php'); exit; }

$msg=''; $error='';
$hotelId = isset($_GET['hotel']) ? intval($_GET['hotel']) : (isset($_GET['hid']) ? intval($_GET['hid']) : 0);

// If no hotel specified, let admin pick one
if($hotelId<=0){
    try{
        $h = $dbh->query("SELECT id, HotelName FROM tblhotels ORDER BY CreationDate DESC")->fetchAll(PDO::FETCH_OBJ);
    } catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); $h=[]; }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Hotel Rooms</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="utf-8" />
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
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Select Hotel</h1>
    <p class="text-gray-600 mb-6">Choose a hotel to manage its rooms</p>
    <form method="get" class="flex flex-col sm:flex-row gap-4">
      <select name="hotel" required class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <option value="">-- Choose a hotel --</option>
        <?php foreach($h as $row){ echo '<option value="'.(int)$row->id.'">'.htmlentities($row->HotelName).'</option>'; } ?>
      </select>
      <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
        <i class="fas fa-arrow-right mr-2"></i>Manage Rooms
      </button>
    </form>
  </div>
</div>
</body></html>
<?php exit; }

// Handle create/update room
if(isset($_POST['save_room'])){
    $roomId   = intval($_POST['room_id'] ?? 0);
    $name     = trim($_POST['room_name'] ?? '');
    $bed      = trim($_POST['bed_type'] ?? '');
    $guests   = intval($_POST['max_guests'] ?? 2);
    $price    = (float)($_POST['base_price'] ?? 0);
    $count    = intval($_POST['room_count'] ?? 1);
    $area     = $_POST['area_sqm']!=='' ? intval($_POST['area_sqm']) : null;
    $breakf   = isset($_POST['breakfast']) ? 1 : 0;
    $refund   = isset($_POST['refundable']) ? 1 : 0;
    $notes    = trim($_POST['notes'] ?? '');
    
    if($name===''){ $error='Room Type Name is required'; }
    if($price <= 0){ $error='Base price must be greater than 0'; }
    if($guests < 1){ $error='Max guests must be at least 1'; }
    if($count < 1){ $error='Room count must be at least 1'; }
    
    if(!$error){
        try{
            if($roomId>0){
                $sql = "UPDATE tblhotelrooms SET RoomTypeName=:n,BedType=:b,MaxGuests=:g,BasePricePerNight=:p,RoomCount=:c,AreaSqm=:a,BreakfastIncluded=:bf,Refundable=:rf,Notes=:nt WHERE id=:id AND HotelId=:hid";
                $q=$dbh->prepare($sql);
                $q->bindParam(':id',$roomId,PDO::PARAM_INT);
                $q->bindParam(':hid',$hotelId,PDO::PARAM_INT);
            } else {
                $sql = "INSERT INTO tblhotelrooms(HotelId,RoomTypeName,BedType,MaxGuests,BasePricePerNight,RoomCount,AreaSqm,BreakfastIncluded,Refundable,Notes) VALUES(:hid,:n,:b,:g,:p,:c,:a,:bf,:rf,:nt)";
                $q=$dbh->prepare($sql);
                $q->bindParam(':hid',$hotelId,PDO::PARAM_INT);
            }
            $q->bindParam(':n',$name,PDO::PARAM_STR);
            $q->bindParam(':b',$bed,PDO::PARAM_STR);
            $q->bindParam(':g',$guests,PDO::PARAM_INT);
            $q->bindParam(':p',$price);
            $q->bindParam(':c',$count,PDO::PARAM_INT);
            if($area===null){ $q->bindValue(':a', null, PDO::PARAM_NULL); } else { $q->bindParam(':a',$area,PDO::PARAM_INT); }
            $q->bindParam(':bf',$breakf,PDO::PARAM_INT);
            $q->bindParam(':rf',$refund,PDO::PARAM_INT);
            $q->bindParam(':nt',$notes,PDO::PARAM_STR);
            $q->execute();
            $msg = $roomId>0? 'Room updated successfully' : 'Room created successfully';
        } catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); }
    }
}

// Delete room
if(isset($_GET['del'])){
    $rid = intval($_GET['del']);
    try{
        $d=$dbh->prepare("DELETE FROM tblhotelrooms WHERE id=:id AND HotelId=:hid");
        $d->bindParam(':id',$rid,PDO::PARAM_INT);
        $d->bindParam(':hid',$hotelId,PDO::PARAM_INT);
        $d->execute();
        $msg = 'Room deleted successfully';
    } catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); }
}

// Load hotel info
try{
    $h = $dbh->prepare("SELECT * FROM tblhotels WHERE id=:id");
    $h->bindParam(':id',$hotelId,PDO::PARAM_INT);
    $h->execute();
    $hotel = $h->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); $hotel=null; }

// Load rooms
$rooms=[];
try{
    $q=$dbh->prepare("SELECT * FROM tblhotelrooms WHERE HotelId=:hid ORDER BY CreatedAt DESC, id DESC");
    $q->bindParam(':hid',$hotelId,PDO::PARAM_INT);
    $q->execute();
    $rooms=$q->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e){ $error='Database Error: '.$e->getMessage(); }
?>
<!DOCTYPE HTML>
<html>
<head>
<title>RwandaGo & Safaris | Hotel Rooms</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="utf-8" />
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
  <!-- Header -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Hotel Rooms</h1>
        <p class="text-gray-600"><?php echo htmlentities($hotel['HotelName']);?></p>
      </div>
      <div class="flex space-x-3">
        <a href="update-hotel.php?hid=<?php echo $hotelId; ?>" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-edit mr-2"></i>Edit Hotel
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
  <!-- Room Form -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-900 mb-6 flex items-center">
      <i class="fas fa-bed mr-2 text-blue-600"></i><span id="formTitle">Add New Room</span>
    </h2>
    <form method="post" class="space-y-6">
      <input type="hidden" name="room_id" id="room_id" value="">
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Room Type Name *</label>
          <input type="text" name="room_name" id="room_name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="e.g. Deluxe Suite">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Bed Type</label>
          <select name="bed_type" id="bed_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">Select Bed Type</option>
            <option value="Single">Single</option>
            <option value="Twin">Twin</option>
            <option value="Double">Double</option>
            <option value="Queen">Queen</option>
            <option value="King">King</option>
            <option value="Bunk Bed">Bunk Bed</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Max Guests *</label>
          <input type="number" name="max_guests" id="max_guests" value="2" min="1" max="10" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Base Price/Night ($) *</label>
          <input type="number" step="0.01" name="base_price" id="base_price" min="0.01" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Room Count *</label>
          <input type="number" name="room_count" id="room_count" value="1" min="1" max="100" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Area (sqm)</label>
          <input type="number" name="area_sqm" id="area_sqm" min="1" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="flex items-center space-x-6">
          <div class="flex items-center">
            <input type="checkbox" name="breakfast" id="breakfast" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="breakfast" class="ml-2 block text-sm text-gray-700">Breakfast Included</label>
          </div>
          <div class="flex items-center">
            <input type="checkbox" name="refundable" id="refundable" checked class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
            <label for="refundable" class="ml-2 block text-sm text-gray-700">Refundable</label>
          </div>
        </div>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
        <textarea name="notes" id="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Additional room information..."></textarea>
      </div>
      
      <div class="flex space-x-4">
        <button type="submit" name="save_room" class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
          <i class="fas fa-save mr-2"></i><span id="saveButtonText">Save Room</span>
        </button>
        <button type="button" onclick="clearForm()" class="inline-flex items-center px-6 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-lg transition">
          <i class="fas fa-times mr-2"></i>Clear
        </button>
      </div>
    </form>
  </div>

  <!-- Rooms List -->
  <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-200">
      <h2 class="text-lg font-semibold text-gray-900 flex items-center">
        <i class="fas fa-list mr-2 text-green-600"></i>Room Types
        <span class="ml-2 text-sm font-normal text-gray-500">(<?php echo count($rooms); ?> rooms)</span>
      </h2>
    </div>
    
    <?php if(count($rooms) > 0){ ?>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room Type</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Features</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
        <?php $i=1; foreach($rooms as $r){ ?>
          <tr class="hover:bg-gray-50">
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo $i++;?></td>
            <td class="px-6 py-4">
              <div class="flex items-center">
                <?php 
                // Get first room image
                try {
                  $imgq = $dbh->prepare("SELECT MediaPath FROM tblhotelroommedia WHERE RoomId=:rid ORDER BY DisplayOrder LIMIT 1");
                  $imgq->bindParam(':rid', $r['id'], PDO::PARAM_INT);
                  $imgq->execute();
                  $roomImg = $imgq->fetchColumn();
                } catch(PDOException $e) { $roomImg = false; }
                ?>
                <img src="<?php echo $roomImg ? 'roomimages/'.htmlentities($roomImg) : '../images/placeholder.svg'; ?>" alt="Room" class="w-12 h-12 object-cover rounded-lg mr-3" onerror="this.src='../images/placeholder.svg'">
                <div>
                  <div class="text-sm font-medium text-gray-900"><?php echo htmlentities($r['RoomTypeName']);?></div>
                  <?php if($r['BedType']){ ?><div class="text-sm text-gray-500"><?php echo htmlentities($r['BedType']);?> bed</div><?php } ?>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm text-gray-900"><?php echo (int)$r['MaxGuests'];?> guests • <?php echo (int)$r['RoomCount'];?> rooms</div>
              <?php if($r['AreaSqm']){ ?><div class="text-sm text-gray-500"><?php echo (int)$r['AreaSqm'];?> sqm</div><?php } ?>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="text-sm font-medium text-gray-900">$<?php echo number_format((float)$r['BasePricePerNight'],2);?></div>
              <div class="text-sm text-gray-500">per night</div>
            </td>
            <td class="px-6 py-4">
              <div class="flex flex-wrap gap-1">
                <?php if($r['BreakfastIncluded']){ ?><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Breakfast</span><?php } ?>
                <?php if($r['Refundable']){ ?><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Refundable</span><?php } ?>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex space-x-2">
                <button onclick='fillRoom(<?php echo json_encode($r,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT);?>)' class="text-blue-600 hover:text-blue-900" title="Edit">
                  <i class="fas fa-edit"></i>
                </button>
                <button onclick='manageImages(<?php echo $r['id']; ?>)' class="text-green-600 hover:text-green-900" title="Manage Images">
                  <i class="fas fa-images"></i>
                </button>
                <a href="hotel-rooms.php?hotel=<?php echo (int)$hotelId; ?>&del=<?php echo (int)$r['id']; ?>" onclick="return confirm('Delete this room type?')" class="text-red-600 hover:text-red-900" title="Delete">
                  <i class="fas fa-trash"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
    <?php } else { ?>
    <div class="text-center py-12 text-gray-500">
      <i class="fas fa-bed text-4xl mb-4"></i>
      <p>No room types created yet</p>
      <p class="text-sm">Add your first room type using the form above</p>
    </div>
    <?php } ?>
  </div>
  
  <!-- Image Management Modal -->
  <div id="imageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen p-4">
      <div class="bg-white rounded-lg shadow-xl max-w-4xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Manage Room Images</h3>
            <button onclick="closeImageModal()" class="text-gray-400 hover:text-gray-600">
              <i class="fas fa-times text-xl"></i>
            </button>
          </div>
        </div>
        <div class="p-6">
          <div id="imageContent">Loading...</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <div class="mt-6 text-center text-sm text-gray-500">
    <p>&copy; 2024 RwandaGo & Safaris. All Rights Reserved</p>
  </div>
</div>

<script>
function fillRoom(r){
  document.getElementById('room_id').value = r.id;
  document.getElementById('room_name').value = r.RoomTypeName||'';
  document.getElementById('bed_type').value = r.BedType||'';
  document.getElementById('max_guests').value = r.MaxGuests||2;
  document.getElementById('base_price').value = r.BasePricePerNight||'';
  document.getElementById('room_count').value = r.RoomCount||1;
  document.getElementById('area_sqm').value = r.AreaSqm||'';
  document.getElementById('breakfast').checked = (r.BreakfastIncluded==1);
  document.getElementById('refundable').checked = (r.Refundable==1);
  document.getElementById('notes').value = r.Notes||'';
  
  // Update form title
  document.getElementById('formTitle').textContent = 'Edit Room';
  document.getElementById('saveButtonText').textContent = 'Update Room';
  
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function clearForm(){
  document.getElementById('room_id').value = '';
  document.getElementById('room_name').value = '';
  document.getElementById('bed_type').value = '';
  document.getElementById('max_guests').value = '2';
  document.getElementById('base_price').value = '';
  document.getElementById('room_count').value = '1';
  document.getElementById('area_sqm').value = '';
  document.getElementById('breakfast').checked = false;
  document.getElementById('refundable').checked = true;
  document.getElementById('notes').value = '';
  
  // Reset form title
  document.getElementById('formTitle').textContent = 'Add New Room';
  document.getElementById('saveButtonText').textContent = 'Save Room';
}

function manageImages(roomId) {
  document.getElementById('imageModal').classList.remove('hidden');
  document.getElementById('imageContent').innerHTML = 'Loading...';
  
  // Load images via AJAX
  $.get('room-images-ajax.php', {room_id: roomId}, function(data) {
    document.getElementById('imageContent').innerHTML = data;
  }).fail(function() {
    document.getElementById('imageContent').innerHTML = '<p class="text-red-500">Error loading images</p>';
  });
}

function closeImageModal() {
  document.getElementById('imageModal').classList.add('hidden');
}

// Form validation
$(document).ready(function() {
  $('form').on('submit', function(e) {
    const roomName = $('#room_name').val().trim();
    const basePrice = parseFloat($('#base_price').val());
    const maxGuests = parseInt($('#max_guests').val());
    const roomCount = parseInt($('#room_count').val());
    
    if(!roomName) {
      alert('Room type name is required');
      e.preventDefault();
      return false;
    }
    
    if(basePrice <= 0) {
      alert('Base price must be greater than 0');
      e.preventDefault();
      return false;
    }
    
    if(maxGuests < 1) {
      alert('Max guests must be at least 1');
      e.preventDefault();
      return false;
    }
    
    if(roomCount < 1) {
      alert('Room count must be at least 1');
      e.preventDefault();
      return false;
    }
  });
});
</script>
</body>
</html>
