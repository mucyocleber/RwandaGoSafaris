<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0){ exit('Unauthorized'); }

$roomId = isset($_GET['room_id']) ? intval($_GET['room_id']) : 0;
if($roomId <= 0) exit('Invalid room ID');

$msg = ''; $error = '';

// Handle image upload
if(isset($_POST['upload_image'])) {
    $target_dir = 'roomimages/'; 
    if(!is_dir($target_dir)) @mkdir($target_dir, 0755, true);
    
    if(isset($_FILES['room_image']) && $_FILES['room_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $name = $_FILES['room_image']['name'];
        $tmp = $_FILES['room_image']['tmp_name'];
        $size = $_FILES['room_image']['size'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        
        if(!in_array($ext, $allowed)) {
            $error = 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.';
        } elseif($size > 5*1024*1024) {
            $error = 'File too large. Maximum 5MB.';
        } elseif(!@getimagesize($tmp)) {
            $error = 'Invalid image file.';
        } else {
            $base = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', pathinfo($name, PATHINFO_FILENAME));
            $new = $base.'_'.time().'.'.$ext;
            
            if(move_uploaded_file($tmp, $target_dir.$new)) {
                // Get max display order
                $orderq = $dbh->prepare("SELECT IFNULL(MAX(DisplayOrder), -1) FROM tblhotelroommedia WHERE RoomId=:rid");
                $orderq->bindParam(':rid', $roomId, PDO::PARAM_INT);
                $orderq->execute();
                $order = (int)$orderq->fetchColumn() + 1;
                
                $ins = $dbh->prepare("INSERT INTO tblhotelroommedia(RoomId, MediaPath, DisplayOrder) VALUES(:rid, :path, :ord)");
                $ins->bindParam(':rid', $roomId, PDO::PARAM_INT);
                $ins->bindParam(':path', $new, PDO::PARAM_STR);
                $ins->bindParam(':ord', $order, PDO::PARAM_INT);
                $ins->execute();
                $msg = 'Image uploaded successfully';
            } else {
                $error = 'Failed to upload image';
            }
        }
    } else {
        $error = 'Please select an image file';
    }
}

// Handle image deletion
if(isset($_GET['del_img'])) {
    $imgId = intval($_GET['del_img']);
    try {
        $q = $dbh->prepare("SELECT MediaPath FROM tblhotelroommedia WHERE id=:id AND RoomId=:rid");
        $q->bindParam(':id', $imgId, PDO::PARAM_INT);
        $q->bindParam(':rid', $roomId, PDO::PARAM_INT);
        $q->execute();
        $path = $q->fetchColumn();
        
        if($path) {
            $d = $dbh->prepare("DELETE FROM tblhotelroommedia WHERE id=:id AND RoomId=:rid");
            $d->bindParam(':id', $imgId, PDO::PARAM_INT);
            $d->bindParam(':rid', $roomId, PDO::PARAM_INT);
            $d->execute();
            
            $file = 'roomimages/'.$path;
            if(is_file($file)) @unlink($file);
            $msg = 'Image deleted successfully';
        }
    } catch(PDOException $e) {
        $error = 'Database error: '.$e->getMessage();
    }
}

// Get room info
try {
    $roomq = $dbh->prepare("SELECT r.*, h.HotelName FROM tblhotelrooms r JOIN tblhotels h ON r.HotelId=h.id WHERE r.id=:rid");
    $roomq->bindParam(':rid', $roomId, PDO::PARAM_INT);
    $roomq->execute();
    $room = $roomq->fetch(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    exit('Room not found');
}

// Get images
try {
    $imgq = $dbh->prepare("SELECT * FROM tblhotelroommedia WHERE RoomId=:rid ORDER BY DisplayOrder ASC, id ASC");
    $imgq->bindParam(':rid', $roomId, PDO::PARAM_INT);
    $imgq->execute();
    $images = $imgq->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $images = [];
}
?>

<div class="space-y-6">
    <div>
        <h4 class="font-medium text-gray-900 mb-2"><?php echo htmlentities($room['RoomTypeName']); ?></h4>
        <p class="text-sm text-gray-600"><?php echo htmlentities($room['HotelName']); ?></p>
    </div>

    <?php if($error) { ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded">
        <?php echo htmlentities($error); ?>
    </div>
    <?php } elseif($msg) { ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded">
        <?php echo htmlentities($msg); ?>
    </div>
    <?php } ?>

    <!-- Upload Form -->
    <form method="post" enctype="multipart/form-data" class="border border-gray-200 rounded-lg p-4">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Room Image</label>
                <input type="file" name="room_image" accept="image/*" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Maximum 5MB. Supported: JPG, PNG, GIF, WEBP</p>
            </div>
            <button type="submit" name="upload_image" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                <i class="fas fa-upload mr-2"></i>Upload Image
            </button>
        </div>
    </form>

    <!-- Images Grid -->
    <?php if(count($images) > 0) { ?>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php foreach($images as $img) { ?>
        <div class="relative group">
            <img src="roomimages/<?php echo htmlentities($img['MediaPath']); ?>" alt="Room Image" class="w-full h-32 object-cover rounded-lg">
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center">
                <a href="?room_id=<?php echo $roomId; ?>&del_img=<?php echo $img['id']; ?>" 
                   onclick="return confirm('Delete this image?')" 
                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                    <i class="fas fa-trash mr-1"></i>Delete
                </a>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php } else { ?>
    <div class="text-center py-8 text-gray-500">
        <i class="fas fa-image text-3xl mb-2"></i>
        <p>No images uploaded yet</p>
    </div>
    <?php } ?>
</div>

<script>
// Refresh parent page when modal is closed
window.addEventListener('beforeunload', function() {
    if(window.opener && !window.opener.closed) {
        window.opener.location.reload();
    }
});
</script>