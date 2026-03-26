<?php
session_start();
error_reporting(0);
include('includes/config.php');

$flash = $_SESSION['flash_success'] ?? '';
$last = $_SESSION['last_booking'] ?? null;
// Clean flash but preserve in local scope
unset($_SESSION['flash_success']);

function h($v){ return htmlentities((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Thank You | Visit Rwanda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style> body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif} .modal{position:fixed; inset:0; display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,.5);} </style>
</head>
<body class="bg-gray-50 text-gray-800">
  <?php include('includes/header.php'); ?>

  <main class="py-16">
    <div class="max-w-3xl mx-auto px-4">
      <div class="bg-white rounded-2xl shadow border border-gray-100 p-8 text-center">
        <div class="mx-auto w-16 h-16 rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-4"><i class="fa-solid fa-check text-2xl"></i></div>
        <h1 class="text-3xl font-extrabold text-gray-900">Thank you!</h1>
        <p class="text-gray-600 mt-2"><?php echo $flash ? h($flash) : 'Your submission was received.'; ?></p>
        <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg">
          Your payment will be reviewed within 24 hours. We will contact you via email for confirmation.
        </div>

        <?php if($last){ ?>
        <div class="mt-8 text-left">
          <h2 class="text-xl font-bold mb-3">Booking Summary</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
            <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Reference:</span> <span class="font-semibold"><?php echo h($last['reference']); ?></span></div>
            <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Type:</span> <span class="font-semibold"><?php echo h($last['type']); ?></span></div>
            <div class="p-3 bg-gray-50 rounded-lg sm:col-span-2"><span class="text-gray-500">Item:</span> <span class="font-semibold"><?php echo h($last['item_name'] ?: ('#'.$last['item_id'])); ?></span></div>
            <?php if(!empty($last['from'])){ ?><div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">From:</span> <span class="font-semibold"><?php echo h($last['from']); ?></span></div><?php } ?>
            <?php if(!empty($last['to'])){ ?><div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">To:</span> <span class="font-semibold"><?php echo h($last['to']); ?></span></div><?php } ?>
            <?php if(!empty($last['guests'])){ ?><div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Guests:</span> <span class="font-semibold"><?php echo h($last['guests']); ?></span></div><?php } ?>
            <?php if(!empty($last['price'])){ ?><div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Price:</span> <span class="font-semibold"><?php echo h($last['price']); ?></span></div><?php } ?>
            <div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Method:</span> <span class="font-semibold"><?php echo strtoupper(h($last['method'])); ?></span></div>
            <?php if(!empty($last['bank'])){ ?><div class="p-3 bg-gray-50 rounded-lg"><span class="text-gray-500">Bank:</span> <span class="font-semibold"><?php echo h($last['bank']); ?></span></div><?php } ?>
            <div class="p-3 bg-gray-50 rounded-lg sm:col-span-2"><span class="text-gray-500">Submitted:</span> <span class="font-semibold"><?php echo h($last['time']); ?></span></div>
          </div>
        </div>
        <?php } ?>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
          <a href="index.php" class="px-6 py-3 rounded-full bg-primary-600 text-white hover:bg-primary-700">Go to Home</a>
          <?php if(isset($_SESSION['login']) && $_SESSION['login']) { ?>
            <a href="tour-history.php" class="px-6 py-3 rounded-full border border-gray-300 hover:border-primary-300 hover:text-primary-700">View Bookings</a>
          <?php } ?>
        </div>
      </div>
    </div>
  </main>

  <?php include('includes/footer.php'); ?>

  <script>
    // Optional popup modal on load to emphasize success
    window.addEventListener('load', function(){
      const last = <?php echo json_encode((bool)$last); ?>;
      if(last){
        const modal = document.createElement('div');
        modal.className = 'modal';
        modal.innerHTML = `
          <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6 mx-4 text-center">
            <div class="mx-auto w-14 h-14 rounded-full bg-green-100 flex items-center justify-center text-green-600 mb-3"><i class="fa-solid fa-check text-xl"></i></div>
            <h3 class="text-xl font-bold mb-2">Payment Submitted</h3>
            <p class="text-gray-600">We are reviewing your proof. Expect an update within 24 hours.</p>
            <div class="mt-5 flex justify-center gap-3">
              <button id="modal-close" class="px-5 py-2 rounded-full bg-primary-600 text-white hover:bg-primary-700">Continue</button>
              <a href="index.php" class="px-5 py-2 rounded-full border border-gray-300 hover:border-primary-300">Home</a>
            </div>
          </div>`;
        document.body.appendChild(modal);
        document.getElementById('modal-close').addEventListener('click', ()=> modal.remove());
      }
    });
  </script>
</body>
</html>
<?php unset($_SESSION['last_booking']); ?>