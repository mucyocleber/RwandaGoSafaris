<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Admin payment contacts (customize)
$ADMIN_NAME = 'Steven RWAKAYIGAMBA';
$MTN_NUMBER = '+250 791 291 980';
$AIRTEL_NUMBER = '+250 791 291 980';
$PAYPAL_ADDRESS = 'rwandaechosafaris@gmail.com';
$BANKS = [
  ['name'=>'Bank of Kigali', 'account'=>'0000-1234-5678', 'holder'=>'RWAKAYIGAMBA Steven'],
  ['name'=>'Equity Bank Rwanda', 'account'=>'0000-9876-5432', 'holder'=>'RWAKAYIGAMBA Steven'],
  ['name'=>'I&M Bank Rwanda', 'account'=>'0000-4567-8910', 'holder'=>'RWAKAYIGAMBA Steven']
];

$alert = '';
$booking = $_SESSION['pending_booking'] ?? null;

// Allow starting flow via GET for convenience
if ($_SERVER['REQUEST_METHOD']==='GET' && isset($_GET['stage']) && $_GET['stage']==='start') {
  $type = trim($_GET['type'] ?? '');
  if (in_array($type, ['package','hotel','car'])) {
    $_SESSION['pending_booking'] = [
      'type'    => $type,
      'user'    => $_SESSION['login'] ?? '',
      'id'      => intval($_GET['id'] ?? 0),
      'room_id' => intval($_GET['room_id'] ?? 0),
      'from'    => trim($_GET['fromdate'] ?? ''),
      'to'      => trim($_GET['todate'] ?? ''),
      'guests'  => intval($_GET['guests'] ?? 0),
      'comment' => trim($_GET['comment'] ?? '')
    ];
    header('Location: pay.php');
    exit;
  }
}

// Start via POST (recommended from forms)
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['stage']) && $_POST['stage']==='start') {
  $type = trim($_POST['type'] ?? '');
  if (!in_array($type, ['package','hotel','car'])) {
    $alert = 'Invalid booking type.';
  } else {
    $data = [
      'type'    => $type,
      'user'    => $_SESSION['login'] ?? '',
      'id'      => intval($_POST['id'] ?? 0),
      'room_id' => intval($_POST['room_id'] ?? 0),
      'from'    => trim($_POST['fromdate'] ?? ''),
      'to'      => trim($_POST['todate'] ?? ''),
      'guests'  => intval($_POST['guests'] ?? 0),
      'comment' => trim($_POST['comment'] ?? '')
    ];
    $_SESSION['pending_booking'] = $data;
    header('Location: pay.php');
    exit;
  }
}

// Build booking summary if available
$summary = null;
if ($booking && !empty($booking['id'])) {
  try {
    if ($booking['type'] === 'package') {
      $q = $dbh->prepare("SELECT PackageName AS name, PackageLocation AS location, PackagePrice AS price, PackageImage AS image FROM tbltourpackages WHERE PackageId = :id");
      $q->bindParam(':id', $booking['id'], PDO::PARAM_INT);
      $q->execute();
      $summary = $q->fetch(PDO::FETCH_ASSOC);
      if ($summary) {
        $summary['price_label'] = '$'.$summary['price'];
        $summary['image_path'] = !empty($summary['image']) ? 'admin/pacakgeimages/'.htmlentities($summary['image']) : '';
      }
    } elseif ($booking['type'] === 'hotel') {
      $roomId = intval($booking['room_id'] ?? 0);
      if ($roomId > 0) {
        $q = $dbh->prepare("SELECT h.HotelName AS name, h.HotelLocation AS location, r.BasePricePerNight AS price
                             FROM tblhotels h JOIN tblhotelrooms r ON r.HotelId = h.id
                             WHERE h.id = :hid AND r.id = :rid");
        $q->bindParam(':hid', $booking['id'], PDO::PARAM_INT);
        $q->bindParam(':rid', $roomId, PDO::PARAM_INT);
      } else {
        $q = $dbh->prepare("SELECT h.HotelName AS name, h.HotelLocation AS location, v.StartingPrice AS price
                             FROM tblhotels h LEFT JOIN v_hotel_starting_price v ON v.HotelId = h.id
                             WHERE h.id = :hid");
        $q->bindParam(':hid', $booking['id'], PDO::PARAM_INT);
      }
      $q->execute();
      $summary = $q->fetch(PDO::FETCH_ASSOC);
      if ($summary) {
        $p = isset($summary['price']) && $summary['price']!==null ? (float)$summary['price'] : 0;
        $summary['price_label'] = $p>0 ? ('$'.number_format($p,2).'/night') : '';
        // get cover image
        $qi = $dbh->prepare("SELECT MediaPath FROM tblhotelmedia WHERE HotelId = :id ORDER BY SortOrder ASC, id ASC LIMIT 1");
        $qi->bindParam(':id', $booking['id'], PDO::PARAM_INT);
        $qi->execute();
        $ip = $qi->fetchColumn();
        $summary['image_path'] = $ip ? 'admin/hotelimages/'.htmlentities($ip) : '';
      }
    } else { // car
      $q = $dbh->prepare("SELECT CarName AS name, SeatingCapacity AS seats, CarPricePerDay AS price FROM tblcarrental WHERE id = :id");
      $q->bindParam(':id', $booking['id'], PDO::PARAM_INT);
      $q->execute();
      $summary = $q->fetch(PDO::FETCH_ASSOC);
      if ($summary) {
        $summary['location'] = 'Rwanda';
        $summary['price_label'] = '$'.$summary['price'].'/day';
        $qi = $dbh->prepare("SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = :id ORDER BY id ASC LIMIT 1");
        $qi->bindParam(':id', $booking['id'], PDO::PARAM_INT);
        $qi->execute();
        $ip = $qi->fetchColumn();
        $summary['image_path'] = $ip ? 'admin/carimages/'.htmlentities($ip) : '';
      }
    }
  } catch (PDOException $e) {
    $alert = 'Error building summary: '.$e->getMessage();
  }
}

// Finalize payment submission
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['confirm_payment'])) {
  $booking = $_SESSION['pending_booking'] ?? null;
  if (!$booking || empty($_SESSION['login'])) {
    $alert = 'Session expired. Please start your booking again.';
  } else {
    $method = trim($_POST['payment_method'] ?? '');
    $bank   = trim($_POST['bank_name'] ?? '');
    if (!$method) {
      $alert = 'Please select a payment method.';
    } elseif (!isset($_FILES['payment_proof']) || empty($_FILES['payment_proof']['name'])) {
      $alert = 'Payment proof is required. Upload a clear receipt matching your booking details.';
    } else {
      // Upload proof
      $proofName = null;
      if ($_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['payment_proof']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif','pdf'];
        if (in_array($ext, $allowed)) {
          $dir = 'admin/paymentproof/';
          if (!is_dir($dir)) { @mkdir($dir,0755,true); }
          $safeBase = preg_replace('/[^a-zA-Z0-9-_\.]/','_', pathinfo($_FILES['payment_proof']['name'], PATHINFO_FILENAME));
          $proofName = $safeBase.'_'.time().'.'.$ext;
          @move_uploaded_file($_FILES['payment_proof']['tmp_name'], $dir.$proofName);
        }
      }
      if (!$proofName) {
        $alert = 'Failed to upload payment proof. Please try again.';
      } else {
        try {
          $user = $_SESSION['login'];
          $insertId = null;
          if ($booking['type']==='package') {
            $sql = "INSERT INTO tblbooking(PackageId,UserEmail,FromDate,ToDate,Comment,status,PaymentStatus,PaymentProof) 
                    VALUES(:id,:email,:fd,:td,:cmt,0,1,:proof)";
            $q = $dbh->prepare($sql);
            $q->bindParam(':id',$booking['id'],PDO::PARAM_INT);
            $q->bindParam(':email',$user,PDO::PARAM_STR);
            $q->bindParam(':fd',$booking['from'],PDO::PARAM_STR);
            $q->bindParam(':td',$booking['to'],PDO::PARAM_STR);
            $q->bindParam(':cmt',$booking['comment'],PDO::PARAM_STR);
            $q->bindParam(':proof',$proofName,PDO::PARAM_STR);
            $q->execute();
            $insertId = $dbh->lastInsertId();
          } elseif ($booking['type']==='hotel') {
            // Ensure a room is chosen; if missing, pick the cheapest room
            $roomId = intval($booking['room_id'] ?? 0);
            if ($roomId <= 0) {
              $qr = $dbh->prepare("SELECT id FROM tblhotelrooms WHERE HotelId=:hid ORDER BY BasePricePerNight ASC LIMIT 1");
              $qr->bindParam(':hid',$booking['id'],PDO::PARAM_INT);
              $qr->execute();
              $roomId = (int)$qr->fetchColumn();
            }
            $sql = "INSERT INTO tblhotelbooking(HotelId,HotelRoomId,UserEmail,CheckInDate,CheckOutDate,Guests,Comment,BookingStatus,PaymentStatus,TotalCost) 
                    VALUES(:hid,:rid,:email,:ci,:co,:guests,:cmt,0,1,0)";
            $q = $dbh->prepare($sql);
            $q->bindParam(':hid',$booking['id'],PDO::PARAM_INT);
            $q->bindParam(':rid',$roomId,PDO::PARAM_INT);
            $q->bindParam(':email',$user,PDO::PARAM_STR);
            $q->bindParam(':ci',$booking['from'],PDO::PARAM_STR);
            $q->bindParam(':co',$booking['to'],PDO::PARAM_STR);
            $q->bindParam(':guests',$booking['guests'],PDO::PARAM_INT);
            $q->bindParam(':cmt',$booking['comment'],PDO::PARAM_STR);
            $q->execute();
            $insertId = $dbh->lastInsertId();
          } else { // car
            $sql = "INSERT INTO tblcarbooking(CarId,UserEmail,FromDate,ToDate,BookingStatus,Comment,PaymentStatus,PaymentProof) 
                    VALUES(:id,:email,:fd,:td,0,:cmt,1,:proof)";
            $q = $dbh->prepare($sql);
            $q->bindParam(':id',$booking['id'],PDO::PARAM_INT);
            $q->bindParam(':email',$user,PDO::PARAM_STR);
            $q->bindParam(':fd',$booking['from'],PDO::PARAM_STR);
            $q->bindParam(':td',$booking['to'],PDO::PARAM_STR);
            $q->bindParam(':cmt',$booking['comment'],PDO::PARAM_STR);
            $q->bindParam(':proof',$proofName,PDO::PARAM_STR);
            $q->execute();
            $insertId = $dbh->lastInsertId();
          }

          // Build last booking summary for thank you page
          $labelType = ucfirst($booking['type']);
          $itemName = '';
          $price = '';
          if ($summary && !empty($summary['name'])) { $itemName = $summary['name']; }
          if ($summary && !empty($summary['price_label'])) { $price = $summary['price_label']; }

          $_SESSION['last_booking'] = [
            'reference' => $insertId,
            'type'      => $labelType,
            'item_id'   => $booking['id'],
            'item_name' => $itemName,
            'price'     => $price,
            'from'      => $booking['from'],
            'to'        => $booking['to'],
            'guests'    => $booking['guests'],
            'comment'   => $booking['comment'],
            'method'    => $method,
            'bank'      => $bank,
            'proof'     => $proofName,
            'time'      => date('Y-m-d H:i:s')
          ];

          unset($_SESSION['pending_booking']);
          $_SESSION['flash_success'] = 'Thank you. Your payment will be reviewed within 24 hours.';
          header('Location: thankyou.php');
          exit;
        } catch (PDOException $e) {
          $alert = 'Database Error: '.$e->getMessage();
        }
      }
    }
  }
}

function h($v){return htmlentities((string)$v, ENT_QUOTES, 'UTF-8');}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Complete Payment | Visit Rwanda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d'},
            dark: '#0A4A0A',
            accent: '#8DC242',
          },
          fontFamily: { sans: ['Inter','ui-sans-serif','system-ui'] }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style> body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif} .chip{display:inline-flex;align-items:center;padding:.25rem .6rem;border-radius:9999px;background:#f1f5f9;color:#334155;font-size:.75rem;font-weight:600;gap:.4rem} .method-card{cursor:pointer} .method-card input:checked + label{border-color:#16a34a; box-shadow: 0 0 0 4px rgba(34,197,94,0.15);} </style>
</head>
<body class="bg-gray-50 text-gray-800">
  <?php include('includes/header.php'); ?>

  <section class="py-14">
    <div class="max-w-5xl mx-auto px-4">
      <div class="text-center max-w-2xl mx-auto mb-8">
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900">Complete Your Payment</h1>
        <p class="text-gray-600 mt-2">Choose a method below and upload your payment proof. We will review within 24 hours.</p>
      </div>

      <?php if($alert){ echo '<div class="mb-6 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">'.h($alert).'</div>'; } ?>

      <?php if(!$booking || empty($_SESSION['login'])){ ?>
        <div class="p-6 bg-white rounded-2xl shadow border border-gray-100 text-center">Session expired or not logged in. <a href="index.php" class="text-primary-700 font-semibold">Start again</a>.</div>
      <?php } else { ?>

      <!-- Booking Summary -->
      <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 bg-white rounded-2xl shadow border border-gray-100 p-5">
          <div class="flex items-start gap-4">
            <?php if($summary && !empty($summary['image_path'])) { ?>
              <img src="<?php echo $summary['image_path']; ?>" alt="Cover" class="w-28 h-28 rounded-lg object-cover">
            <?php } else { ?>
              <div class="w-28 h-28 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400"><i class="fa-solid fa-image text-2xl"></i></div>
            <?php } ?>
            <div class="flex-1">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900"><?php echo h($summary['name'] ?? ucfirst($booking['type']).' Booking'); ?></h3>
                <div class="chip"><i class="fa-solid fa-receipt"></i> <?php echo strtoupper(h($booking['type'])); ?></div>
              </div>
              <div class="mt-1 text-gray-600 text-sm">Ref will be generated after submission.</div>
              <div class="mt-3 flex flex-wrap gap-2 text-sm">
                <?php if(!empty($summary['location'])){ ?><span class="chip"><i class="fa-solid fa-location-dot"></i> <?php echo h($summary['location']); ?></span><?php } ?>
                <?php if(!empty($summary['price_label'])){ ?><span class="chip"><i class="fa-solid fa-tag"></i> <?php echo h($summary['price_label']); ?></span><?php } ?>
                <?php if(!empty($summary['seats'])){ ?><span class="chip"><i class="fa-solid fa-users"></i> <?php echo h($summary['seats']); ?> seats</span><?php } ?>
                <?php if(!empty($booking['from'])){ ?><span class="chip"><i class="fa-solid fa-calendar"></i> From: <?php echo h($booking['from']); ?></span><?php } ?>
                <?php if(!empty($booking['to'])){ ?><span class="chip"><i class="fa-solid fa-calendar-day"></i> To: <?php echo h($booking['to']); ?></span><?php } ?>
                <?php if(!empty($booking['guests'])){ ?><span class="chip"><i class="fa-solid fa-user-friends"></i> Guests: <?php echo h($booking['guests']); ?></span><?php } ?>
              </div>
              <?php if(!empty($booking['comment'])){ ?><p class="mt-3 text-gray-700 text-sm">Note: <?php echo h($booking['comment']); ?></p><?php } ?>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-2xl shadow border border-gray-100 p-5">
          <h4 class="font-semibold text-gray-900 mb-2">Need help?</h4>
          <p class="text-sm text-gray-600">Contact our support if you have issues with payment.</p>
          <div class="mt-3 space-y-2 text-sm">
            <div><i class="fa-solid fa-phone text-primary-600 mr-2"></i> <?php echo h($MTN_NUMBER); ?></div>
            <div><i class="fa-solid fa-envelope text-primary-600 mr-2"></i> <?php echo h($PAYPAL_ADDRESS); ?></div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Methods -->
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-white rounded-2xl shadow border border-gray-100 p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Choose a Payment Method</h3>
            <form method="post" enctype="multipart/form-data">
              <input type="hidden" name="confirm_payment" value="1"/>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="method-card border border-gray-200 rounded-xl p-3">
                  <input hidden type="radio" id="mtn" name="payment_method" value="mtn">
                  <label for="mtn" class="flex items-center gap-3 cursor-pointer">
                    <img src="images/mtn.png" alt="MTN" class="h-10 w-auto">
                    <div>
                      <div class="font-semibold">MTN Rwanda Mobile Money</div>
                      <div class="text-sm text-gray-600"><?php echo h($MTN_NUMBER); ?></div>
                    </div>
                  </label>
                </div>
                <div class="method-card border border-gray-200 rounded-xl p-3">
                  <input hidden type="radio" id="airtel" name="payment_method" value="airtel">
                  <label for="airtel" class="flex items-center gap-3 cursor-pointer">
                    <img src="images/airtel.png" alt="Airtel" class="h-10 w-auto">
                    <div>
                      <div class="font-semibold">Airtel Money</div>
                      <div class="text-sm text-gray-600"><?php echo h($AIRTEL_NUMBER); ?></div>
                    </div>
                  </label>
                </div>
                <div class="method-card border border-gray-200 rounded-xl p-3">
                  <input hidden type="radio" id="bank" name="payment_method" value="bank">
                  <label for="bank" class="flex items-center gap-3 cursor-pointer">
                    <i class="fa-solid fa-building-columns text-3xl text-primary-600"></i>
                    <div>
                      <div class="font-semibold">Bank Transfer</div>
                      <div class="text-sm text-gray-600">Select a bank below</div>
                    </div>
                  </label>
                  <div class="mt-2">
                    <select name="bank_name" class="w-full border border-gray-300 rounded-lg p-2 text-sm">
                      <option value="">Select a bank</option>
                      <?php foreach($BANKS as $b){ echo '<option value="'.h($b['name']).'">'.h($b['name']).' ('.h($b['account']).')</option>'; } ?>
                    </select>
                    <ul class="mt-2 space-y-2 text-sm text-gray-600">
                      <?php foreach($BANKS as $b){ ?>
                        <li class="border border-gray-100 rounded-lg p-2"><span class="font-medium"><?php echo h($b['name']); ?></span> – Account: <?php echo h($b['account']); ?> (<?php echo h($b['holder']); ?>)</li>
                      <?php } ?>
                    </ul>
                  </div>
                </div>
                <div class="method-card border border-gray-200 rounded-xl p-3">
                  <input hidden type="radio" id="paypal" name="payment_method" value="paypal">
                  <label for="paypal" class="flex items-center gap-3 cursor-pointer">
                    <i class="fa-brands fa-paypal text-3xl text-blue-600"></i>
                    <div>
                      <div class="font-semibold">PayPal</div>
                      <div class="text-sm text-gray-600">Send to: <?php echo h($PAYPAL_ADDRESS); ?></div>
                    </div>
                  </label>
                </div>
              </div>

              <div class="mt-5">
                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Payment Proof (required)</label>
                <input type="file" name="payment_proof" accept="image/*,application/pdf" class="w-full border border-gray-300 rounded-lg p-2" required>
                <p class="text-xs text-gray-600 mt-1">Upload a screenshot/receipt that clearly shows the transaction details.</p>
              </div>

              <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg text-sm">
                After submission, your payment will be reviewed within 24 hours. You will receive confirmation or further instructions.
              </div>

              <div class="mt-5 flex justify-end gap-2">
                <a href="index.php" class="px-4 py-2 rounded-full border border-gray-300">Cancel</a>
                <button type="submit" class="px-6 py-2 rounded-full bg-primary-600 text-white hover:bg-primary-700 transition">Book Now</button>
              </div>
            </form>
          </div>
        </div>

        <!-- Help / Tips -->
        <div class="space-y-6">
          <div class="bg-white rounded-2xl shadow border border-gray-100 p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">How to pay</h3>
            <ul class="space-y-2 text-sm text-gray-700 list-disc pl-5">
              <li>For Mobile Money: Use the number above and include your name in the reference.</li>
              <li>For Bank Transfer: Upload a clear snapshot of the transfer confirmation.</li>
              <li>For PayPal: Send to our address and attach the PayPal receipt.</li>
            </ul>
          </div>
          <div class="bg-white rounded-2xl shadow border border-gray-100 p-5">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Security note</h3>
            <p class="text-sm text-gray-700">We never store your full payment details. Proof uploads are kept securely for verification only.</p>
          </div>
        </div>
      </div>

      <?php } ?>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>
</body>
</html>