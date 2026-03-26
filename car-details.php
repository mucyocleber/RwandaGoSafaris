<?php
session_start();
error_reporting(0);
include('includes/config.php');

$carId = isset($_GET['carid']) ? intval($_GET['carid']) : 0;
$car = null;
$images = [];

if ($carId > 0) {
  // Fetch car
  $sql = "SELECT c.* FROM tblcarrental c WHERE c.id = :id LIMIT 1";
  $stmt = $dbh->prepare($sql);
  $stmt->bindParam(':id', $carId, PDO::PARAM_INT);
  $stmt->execute();
  $car = $stmt->fetch(PDO::FETCH_OBJ);

  // Fetch media gallery
  $sqlImg = "SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = :id ORDER BY DisplayOrder ASC, id ASC";
  $simg = $dbh->prepare($sqlImg);
  $simg->bindParam(':id', $carId, PDO::PARAM_INT);
  $simg->execute();
  $images = $simg->fetchAll(PDO::FETCH_COLUMN);
  
  // Fetch routes
  $sqlRoutes = "SELECT * FROM tblcarroutes WHERE car_id = :id ORDER BY from_location, to_location";
  $routeStmt = $dbh->prepare($sqlRoutes);
  $routeStmt->bindParam(':id', $carId, PDO::PARAM_INT);
  $routeStmt->execute();
  $routes = $routeStmt->fetchAll(PDO::FETCH_OBJ);
}

// Helper: safely output
function e($str) {
  return htmlentities($str, ENT_QUOTES, 'UTF-8');
}

$hasCar = $car && isset($car->id);
$primaryImage = null;
if (!empty($images) && !empty($images[0])) {
  $primaryImage = 'admin/carimages/' . e($images[0]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🚗 <?php echo $hasCar ? e($car->CarName) . ' – Premium Car Rental' : 'Vehicle Not Found'; ?> | RwandaGo & Safaris</title>
  <meta name="description" content="<?php echo $hasCar ? 'Rent ' . e($car->CarName) . ' in Rwanda. Luxury vehicle with GPS, insurance, and 24/7 support included.' : 'Requested vehicle not found.'; ?>"/>
  <link rel="icon" type="image/x-icon" href="images/favicon.ico">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d'},
            dark: '#0A4A0A', accent: '#00ff88', neon: '#00ff88'
          },
          animation: {
            'float': 'float 6s ease-in-out infinite',
            'glow': 'glow 2s ease-in-out infinite alternate',
            'slide-up': 'slideUp 0.6s ease-out',
            'fade-in': 'fadeIn 0.8s ease-out',
            'scale-in': 'scaleIn 0.5s ease-out',
            'shimmer': 'shimmer 2s linear infinite',
            'bounce-in': 'bounceIn 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55)',
            'pulse-scale': 'pulseScale 2s ease-in-out infinite'
          },
          keyframes: {
            float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
            glow: { '0%': { boxShadow: '0 0 20px rgba(0, 255, 136, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.6)' } },
            slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
            shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
            bounceIn: { '0%': { opacity: '0', transform: 'scale(0.3) translateY(50px)' }, '50%': { opacity: '1', transform: 'scale(1.05)' }, '70%': { transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1) translateY(0)' } },
            pulseScale: { '0%, 100%': { transform: 'scale(1)' }, '50%': { transform: 'scale(1.05)' } }
          }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    body { font-family: Inter, system-ui, sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .neural-bg {
      background: radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 40% 80%, rgba(22, 163, 74, 0.1) 0%, transparent 50%);
    }
    
    .cta-button {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .cta-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .cta-button:hover::before {
      left: 100%;
    }
    
    .cta-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
    }
    
    .whatsapp-button {
      background: linear-gradient(135deg, #25d366, #128c7e);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .whatsapp-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .whatsapp-button:hover::before {
      left: 100%;
    }
    
    .whatsapp-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4);
    }
    
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease-out;
    }
    
    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
    
    .price-badge {
      background: linear-gradient(135deg, rgba(0, 255, 136, 0.9), rgba(34, 197, 94, 0.9));
      backdrop-filter: blur(10px);
      animation: glow 3s ease-in-out infinite alternate;
    }
    
    .feature-card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.3s ease;
    }
    
    .feature-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
    
    .spec-item {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.3s ease;
    }
    
    .spec-item:hover {
      background: rgba(34, 197, 94, 0.05);
      border-color: rgba(34, 197, 94, 0.2);
    }
  </style>
</head>
<body class="font-sans antialiased text-gray-800 neural-bg">
  <?php include('includes/header.php'); ?>

  <main>
    <?php if (!$hasCar) { ?>
      <section class="py-20">
        <div class="container mx-auto px-4 text-center">
          <h1 class="text-3xl md:text-4xl font-bold mb-4">Vehicle not found</h1>
          <p class="text-gray-600 mb-8">The vehicle you are looking for does not exist or may have been removed.</p>
          <a href="car-list.php" class="inline-flex items-center px-6 py-3 rounded-full bg-primary-600 text-white hover:bg-primary-700 transition">Back to Car List</a>
        </div>
      </section>
    <?php } else { ?>

    <!-- Revolutionary Hero Section -->
    <section class="relative w-full min-h-[400px] md:min-h-[500px] flex items-end overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-black/70"></div>
      <?php if ($primaryImage) { ?>
        <img src="<?php echo $primaryImage; ?>" alt="<?php echo e($car->CarName); ?>" class="absolute inset-0 w-full h-full object-cover">
      <?php } else { ?>
        <div class="absolute inset-0 bg-gradient-to-r from-primary-700 to-accent"></div>
      <?php } ?>
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
      <div class="relative z-10 container mx-auto px-4 py-12">
        <nav class="text-white/80 text-sm mb-4 reveal">
          <a href="index.php" class="hover:text-neon transition">Home</a>
          <span class="mx-2">•</span>
          <a href="car-list.php" class="hover:text-neon transition">Car Rentals</a>
          <span class="mx-2">•</span>
          <span class="font-semibold text-neon"><?php echo e($car->CarName); ?></span>
        </nav>
        <div class="reveal">
          <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 mb-4">
            <i class="fas fa-car text-neon mr-2"></i>
            <span class="text-sm font-semibold text-white">Premium Rental</span>
          </div>
          <h1 class="text-4xl md:text-6xl font-black text-white drop-shadow-lg mb-4 bg-gradient-to-r from-white via-white to-neon bg-clip-text text-transparent">
            <?php echo e($car->CarName); ?>
          </h1>
          <div class="flex flex-wrap items-center gap-3 text-white/90">
            <?php if (isset($car->CarType) && $car->CarType !== '') { ?>
              <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30">
                <i class="fa-solid fa-car-side mr-2 text-neon"></i> <?php echo e($car->CarType); ?>
              </span>
            <?php } ?>
            <?php if (isset($car->SeatingCapacity) && $car->SeatingCapacity !== '') { ?>
              <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30">
                <i class="fa-solid fa-users mr-2 text-neon"></i> <?php echo e($car->SeatingCapacity); ?> Seats
              </span>
            <?php } ?>
            <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30">
              <i class="fa-solid fa-shield-check mr-2 text-neon"></i> Fully Insured
            </span>
            <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30">
              <i class="fa-solid fa-map-marked-alt mr-2 text-neon"></i> GPS Included
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- Content -->
    <section class="py-12 md:py-16">
      <div class="container mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Gallery + Description -->
        <div class="lg:col-span-2">
          <!-- Gallery -->
          <div class="glass-card rounded-3xl shadow-xl overflow-hidden relative reveal">
            <?php if ($primaryImage) { ?>
              <img id="mainImage" src="<?php echo $primaryImage; ?>" alt="<?php echo e($car->CarName); ?>" class="w-full h-72 md:h-[420px] object-cover cursor-pointer" onclick="<?php echo count($images) > 1 ? 'openGalleryModal()' : 'openImageModal("' . $primaryImage . '")'; ?>">
              <div class="absolute top-4 right-4">
                <button onclick="<?php echo count($images) > 1 ? 'openGalleryModal()' : 'openImageModal("' . $primaryImage . '")'; ?>" class="bg-white/20 backdrop-blur-sm text-white px-4 py-2 rounded-lg hover:bg-white/30 transition">
                  <i class="fa-solid fa-<?php echo count($images) > 1 ? 'images' : 'expand'; ?> mr-2"></i><?php echo count($images) > 1 ? 'View All ' . count($images) . ' Photos' : 'View Full Size'; ?>
                </button>
              </div>
            <?php } else { ?>
              <div class="w-full h-72 md:h-[420px] bg-gray-100 flex items-center justify-center">
                <div class="text-center">
                  <i class="fa-solid fa-car-side text-5xl text-gray-400 mb-3"></i>
                  <p class="text-gray-500">No image available</p>
                </div>
              </div>
            <?php } ?>

            <?php if (!empty($images) && count($images) > 1) { ?>
              <div class="p-4 grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                <?php foreach ($images as $idx => $imgPath) {
                  if (!$imgPath) continue;
                  $src = 'admin/carimages/' . e($imgPath);
                ?>
                <button type="button" class="thumb border-2 border-transparent hover:border-primary-600 rounded-lg overflow-hidden cursor-pointer" onclick="showImage(<?php echo $idx; ?>)">
                  <img src="<?php echo $src; ?>" alt="<?php echo e($car->CarName); ?> image <?php echo $idx+1; ?>" class="w-full h-20 object-cover">
                </button>
                <?php } ?>
              </div>
            <?php } ?>
          </div>

          <!-- Description -->
          <div class="mt-8 glass-card rounded-3xl shadow-xl p-8 reveal">
            <h2 class="text-2xl font-bold mb-6 text-gray-900">About this vehicle</h2>
            <?php if (isset($car->Description) && trim($car->Description) !== '') { ?>
              <div class="prose max-w-none">
                <p class="text-gray-700 leading-relaxed"><?php echo nl2br(e($car->Description)); ?></p>
              </div>
            <?php } else { ?>
              <p class="text-gray-600">Experience a reliable and comfortable ride across Rwanda with this vehicle. Perfect for city drives and scenic countryside routes.</p>
            <?php } ?>
          </div>

          <!-- Specifications -->
          <div class="mt-8 glass-card rounded-3xl shadow-xl p-8 reveal">
            <h2 class="text-2xl font-bold mb-6 text-gray-900">Vehicle Specifications</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
              <?php
                $specs = [
                  'CarType' => ['label' => 'Type', 'icon' => 'fa-car-side'],
                  'SeatingCapacity' => ['label' => 'Seating Capacity', 'icon' => 'fa-users'],
                  'FuelType' => ['label' => 'Fuel Type', 'icon' => 'fa-gas-pump'],
                  'ModelYear' => ['label' => 'Model Year', 'icon' => 'fa-calendar'],
                  'CarPricePerDay' => ['label' => 'Daily Rate', 'icon' => 'fa-dollar-sign', 'prefix' => '$', 'suffix' => '/day'],
                ];
                
                // Add default features
                $defaultFeatures = [
                  'AirConditioner' => 'Yes',
                  'Transmission' => 'Automatic',
                  'Insurance' => 'Fully Covered',
                  'GPS' => 'Included',
                  'Support' => '24/7 Available'
                ];
                
                foreach($defaultFeatures as $key => $value) {
                  if(!isset($car->$key) || empty($car->$key)) {
                    $car->$key = $value;
                  }
                }
                
                $specs = array_merge($specs, [
                  'AirConditioner' => ['label' => 'Air Conditioner', 'icon' => 'fa-snowflake'],
                  'Transmission' => ['label' => 'Transmission', 'icon' => 'fa-gears'],
                  'Insurance' => ['label' => 'Insurance', 'icon' => 'fa-shield-check'],
                  'GPS' => ['label' => 'GPS Navigation', 'icon' => 'fa-map-marked-alt'],
                  'Support' => ['label' => 'Support', 'icon' => 'fa-headset']
                ]);
                foreach ($specs as $key => $meta) {
                  if (isset($car->$key) && $car->$key !== '') {
                    $val = $car->$key;
                    if ($key === 'AirConditioner' || $key === 'DriverIncluded') {
                      // normalize boolean-ish values
                      $valLower = strtolower((string)$val);
                      if ($valLower === '1' || $valLower === 'yes' || $valLower === 'true') {
                        $val = 'Yes';
                      } elseif ($valLower === '0' || $valLower === 'no' || $valLower === 'false') {
                        $val = 'No';
                      }
                    }
                    $display = (isset($meta['prefix']) ? $meta['prefix'] : '') . e($val) . (isset($meta['suffix']) ? $meta['suffix'] : '');
                    echo '<div class="spec-item flex items-center p-4 rounded-2xl"><i class="fa-solid ' . $meta['icon'] . ' text-primary-600 w-5 mr-3"></i><span class="text-gray-500 mr-2">' . e($meta['label']) . ':</span><span class="font-semibold text-gray-900">' . $display . '</span></div>';
                  }
                }
              ?>
            </div>
          </div>
        </div>

        <!-- Sidebar -->
        <aside class="lg:col-span-1 space-y-8">
          <!-- Booking Card -->
          <div class="glass-card rounded-3xl shadow-xl p-8 reveal">
            <div class="text-center mb-6">
              <div class="inline-flex items-center px-4 py-2 rounded-full bg-primary-50 text-primary-700 text-sm font-semibold mb-4">
                <i class="fas fa-car mr-2"></i>Premium Rental
              </div>
              <?php if(!empty($routes)) { ?>
                <div class="bg-primary-50 text-primary-700 px-6 py-3 rounded-2xl text-sm font-semibold inline-block mb-2">
                  Route-Based Pricing
                </div>
                <div class="text-sm text-gray-600">
                  Select route below for pricing
                </div>
              <?php } else { ?>
                <div class="price-badge text-white px-6 py-3 rounded-2xl text-lg font-black inline-block">
                  $<?php echo number_format($car->CarPricePerDay, 0); ?>/day
                </div>
              <?php } ?>
              <?php if (isset($car->SeatingCapacity) && $car->SeatingCapacity !== '') { ?>
              <div class="mt-4">
                <span class="inline-flex items-center px-4 py-2 rounded-full bg-primary-50 text-primary-700 text-sm font-medium">
                  <i class="fa-solid fa-users mr-2"></i><?php echo e($car->SeatingCapacity); ?> Seats
                </span>
              </div>
              <?php } ?>
            </div>
            
            <!-- Smart Booking Form -->
            <div class="space-y-4 mb-6">
              <?php if(!empty($routes)) { ?>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">🗺️ Select Route</label>
                <select id="routeSelect" class="w-full border-2 border-gray-200 rounded-2xl p-3 focus:border-primary-500 focus:outline-none transition" onchange="updatePrice()">
                  <option value="">Choose pickup and destination</option>
                  <?php foreach($routes as $route) { ?>
                    <option value="<?php echo e($route->price); ?>" data-from="<?php echo e($route->from_location); ?>" data-to="<?php echo e($route->to_location); ?>">
                      <?php echo e($route->from_location); ?> → <?php echo e($route->to_location); ?> - $<?php echo number_format($route->price, 0); ?>
                    </option>
                  <?php } ?>
                </select>
                <div id="selectedPrice" class="mt-2 text-center hidden">
                  <span class="price-badge text-white px-4 py-2 rounded-2xl text-lg font-black inline-block">
                    $<span id="priceAmount">0</span>
                  </span>
                </div>
              </div>
              <?php } ?>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">📅 Pickup Date</label>
                <input type="date" id="pickupDate" class="w-full border-2 border-gray-200 rounded-2xl p-3 focus:border-primary-500 focus:outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">📅 Return Date</label>
                <input type="date" id="returnDate" class="w-full border-2 border-gray-200 rounded-2xl p-3 focus:border-primary-500 focus:outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">💬 Special Requests</label>
                <textarea id="specialRequests" rows="3" class="w-full border-2 border-gray-200 rounded-2xl p-3 focus:border-primary-500 focus:outline-none transition" placeholder="Airport pickup, child seats, etc."></textarea>
              </div>
            </div>
            
            <!-- Primary: WhatsApp Booking Button -->
            <button onclick="bookViaWhatsApp()" class="whatsapp-button w-full text-white px-6 py-4 rounded-2xl font-bold text-lg flex items-center justify-center mb-3">
              <i class="fab fa-whatsapp mr-3 text-xl"></i> Book via WhatsApp
            </button>
            
            <!-- Secondary: Email Booking Button -->
            <button onclick="bookViaEmail()" class="w-full border-2 border-primary-600 text-primary-600 hover:bg-primary-50 px-6 py-3 rounded-2xl font-semibold flex items-center justify-center">
              <i class="fas fa-envelope mr-3"></i> Book via Email
            </button>
            
            <div class="mt-4 text-center text-sm text-gray-600">
              <i class="fas fa-shield-check text-primary-600 mr-1"></i>
              Secure booking • No hidden fees
            </div>
          </div>

          <!-- Why Choose Us -->
          <div class="glass-card rounded-3xl shadow-xl p-8 reveal">
            <h3 class="text-xl font-bold mb-6 text-gray-900">Why Choose Us</h3>
            <div class="space-y-4">
              <div class="feature-card p-4 rounded-2xl">
                <div class="flex items-center">
                  <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4">
                    <i class="fa-solid fa-shield-check text-primary-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">Fully Insured</h4>
                    <p class="text-sm text-gray-600">Comprehensive coverage included</p>
                  </div>
                </div>
              </div>
              <div class="feature-card p-4 rounded-2xl">
                <div class="flex items-center">
                  <div class="w-12 h-12 bg-blue-100 rounded-2xl flex items-center justify-center mr-4">
                    <i class="fa-solid fa-headset text-blue-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">24/7 Support</h4>
                    <p class="text-sm text-gray-600">Round-the-clock assistance</p>
                  </div>
                </div>
              </div>
              <div class="feature-card p-4 rounded-2xl">
                <div class="flex items-center">
                  <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center mr-4">
                    <i class="fa-solid fa-map-marked-alt text-green-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">GPS Navigation</h4>
                    <p class="text-sm text-gray-600">Latest GPS system included</p>
                  </div>
                </div>
              </div>
              <div class="feature-card p-4 rounded-2xl">
                <div class="flex items-center">
                  <div class="w-12 h-12 bg-purple-100 rounded-2xl flex items-center justify-center mr-4">
                    <i class="fa-solid fa-gas-pump text-purple-600 text-xl"></i>
                  </div>
                  <div>
                    <h4 class="font-semibold text-gray-900">Fuel Efficient</h4>
                    <p class="text-sm text-gray-600">Save on fuel costs</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </aside>
      </div>
    </section>

    <!-- Similar Vehicles -->
    <section class="py-12 neural-bg">
      <div class="container mx-auto px-4">
        <div class="flex items-center justify-between mb-6">
          <h2 class="text-2xl font-bold">Similar vehicles</h2>
          <a class="text-primary-600 hover:text-primary-800" href="car-list.php">View all</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php
            $sqlSim = "SELECT c.*, (SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = c.id ORDER BY DisplayOrder LIMIT 1) AS MediaPath FROM tblcarrental c WHERE c.id <> :id ORDER BY c.SortOrder ASC, c.CreationDate DESC LIMIT 3";
            $qs = $dbh->prepare($sqlSim);
            $qs->bindParam(':id', $carId, PDO::PARAM_INT);
            $qs->execute();
            $sim = $qs->fetchAll(PDO::FETCH_OBJ);
            foreach ($sim as $s) {
              $img = !empty($s->MediaPath) ? 'admin/carimages/' . e($s->MediaPath) : '';
          ?>
          <div class="glass-card rounded-3xl shadow-xl overflow-hidden reveal">
            <div class="h-48 relative">
              <?php if ($img) { ?>
                <img src="<?php echo $img; ?>" alt="<?php echo e($s->CarName); ?>" class="w-full h-full object-cover">
              <?php } else { ?>
                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400"><i class="fa-solid fa-car-side text-3xl"></i></div>
              <?php } ?>
              <?php if (isset($s->CarType) && $s->CarType !== '') { ?>
                <span class="absolute bottom-3 left-3 inline-flex items-center px-3 py-1 text-xs font-semibold text-white bg-accent rounded-full"><?php echo e($s->CarType); ?></span>
              <?php } ?>
            </div>
            <div class="p-4">
              <h3 class="font-semibold text-lg mb-1"><?php echo e($s->CarName); ?></h3>
              <div class="flex items-center text-sm text-gray-600">
                <span><i class="fa-solid fa-users mr-1 text-accent"></i><?php echo isset($s->SeatingCapacity) ? e($s->SeatingCapacity) : '—'; ?> seats</span>
              </div>
              <a href="car-details.php?carid=<?php echo e($s->id); ?>" class="mt-3 inline-flex items-center text-primary-600 hover:text-primary-800">View details <i class="fa-solid fa-arrow-right ml-2"></i></a>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
    </section>

    <?php } // end has car ?>
  </main>

  <!-- Image Gallery Modal -->
  <div id="galleryModal" class="fixed inset-0 bg-black/95 z-50 hidden">
    <div class="flex items-center justify-center h-full p-4">
      <div class="relative max-w-6xl w-full">
        <!-- Close Button -->
        <button onclick="closeGalleryModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 text-2xl z-10">
          <i class="fa-solid fa-times"></i>
        </button>
        
        <!-- Main Image -->
        <div class="relative mb-4">
          <img id="mainGalleryImage" src="" alt="" class="w-full max-h-96 object-contain rounded-lg">
          
          <!-- Navigation Arrows -->
          <button onclick="previousImage()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button onclick="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 backdrop-blur-sm text-white p-3 rounded-full hover:bg-white/30 transition">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
          
          <!-- Image Counter -->
          <div class="absolute bottom-4 left-4 bg-black/50 text-white px-3 py-1 rounded-full text-sm">
            <span id="imageCounter">1</span> / <span id="totalImages"><?php echo count($images); ?></span>
          </div>
        </div>
        
        <!-- Thumbnail Strip -->
        <div class="flex gap-2 overflow-x-auto pb-2" id="thumbnailStrip">
          <?php foreach($images as $index => $imgPath) { 
            if (!$imgPath) continue;
            $src = 'admin/carimages/' . e($imgPath);
          ?>
          <img src="<?php echo $src; ?>" 
               alt="Thumbnail" 
               class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-transparent hover:border-white/50 transition thumbnail" 
               data-index="<?php echo $index; ?>"
               onclick="showImage(<?php echo $index; ?>)">
          <?php } ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Single Image Modal -->
  <div id="imageModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
    <div class="relative max-w-4xl max-h-full">
      <button onclick="closeImageModal()" class="absolute -top-12 right-0 text-white hover:text-gray-300 text-2xl">
        <i class="fa-solid fa-times"></i>
      </button>
      <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
    </div>
  </div>

  <?php include('includes/footer.php'); ?>

  <script>
    // Car images array
    const carImages = [
      <?php foreach($images as $imgPath) { 
        if (!$imgPath) continue;
        $src = 'admin/carimages/' . e($imgPath);
      ?>
      '<?php echo $src; ?>',
      <?php } ?>
    ];
    let currentImageIndex = 0;
    
    // Initialize animations
    document.addEventListener('DOMContentLoaded', function() {
      initializeAnimations();
    });
    
    // Advanced reveal animations
    function initializeAnimations() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
          if (entry.isIntersecting) {
            setTimeout(() => {
              entry.target.classList.add('active');
            }, index * 100);
          }
        });
      }, { threshold: 0.1 });
      
      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    }
    
    // Update price display
    function updatePrice() {
      const routeSelect = document.getElementById('routeSelect');
      const selectedPrice = document.getElementById('selectedPrice');
      const priceAmount = document.getElementById('priceAmount');
      
      if (routeSelect && routeSelect.value) {
        priceAmount.textContent = parseInt(routeSelect.value).toLocaleString();
        selectedPrice.classList.remove('hidden');
      } else {
        selectedPrice.classList.add('hidden');
      }
    }
    
    // Smart WhatsApp booking
    function bookViaWhatsApp() {
      const carName = '<?php echo addslashes(e($car->CarName)); ?>';
      const carType = '<?php echo addslashes(e($car->CarType)); ?>';
      const carSeats = '<?php echo e($car->SeatingCapacity); ?>';
      const pickupDate = document.getElementById('pickupDate').value;
      const returnDate = document.getElementById('returnDate').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let message = `🚗 *Car Rental Inquiry*\n\n`;
      message += `*Vehicle:* ${carName}\n`;
      message += `*Type:* ${carType}\n`;
      message += `*Capacity:* ${carSeats} seats\n\n`;
      
      // Add route information if selected
      const routeSelect = document.getElementById('routeSelect');
      if (routeSelect && routeSelect.value) {
        const selectedOption = routeSelect.options[routeSelect.selectedIndex];
        const fromLocation = selectedOption.dataset.from;
        const toLocation = selectedOption.dataset.to;
        const price = routeSelect.value;
        message += `*Route:* ${fromLocation} → ${toLocation}\n`;
        message += `*Price:* $${parseInt(price).toLocaleString()}\n\n`;
      }
      
      if (pickupDate) message += `*Pickup Date:* ${pickupDate}\n`;
      if (returnDate) message += `*Return Date:* ${returnDate}\n`;
      if (specialRequests) message += `*Special Requests:* ${specialRequests}\n\n`;
      
      message += `Please confirm availability and booking details. Thank you!`;
      
      const whatsappUrl = `https://wa.me/250788437263?text=${encodeURIComponent(message)}`;
      window.open(whatsappUrl, '_blank');
    }
    
    // Email booking function
    function bookViaEmail() {
      const carName = '<?php echo addslashes(e($car->CarName)); ?>';
      const carType = '<?php echo addslashes(e($car->CarType)); ?>';
      const carSeats = '<?php echo e($car->SeatingCapacity); ?>';
      const pickupDate = document.getElementById('pickupDate').value;
      const returnDate = document.getElementById('returnDate').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let subject = `Car Rental Inquiry - ${carName}`;
      let body = `Dear RwandaGo & Safaris Team,\n\n`;
      body += `I am interested in renting the following vehicle:\n\n`;
      body += `Vehicle: ${carName}\n`;
      body += `Type: ${carType}\n`;
      body += `Capacity: ${carSeats} seats\n\n`;
      
      // Add route information if selected
      const routeSelect = document.getElementById('routeSelect');
      if (routeSelect && routeSelect.value) {
        const selectedOption = routeSelect.options[routeSelect.selectedIndex];
        const fromLocation = selectedOption.dataset.from;
        const toLocation = selectedOption.dataset.to;
        const price = routeSelect.value;
        body += `Route: ${fromLocation} → ${toLocation}\n`;
        body += `Price: $${parseInt(price).toLocaleString()}\n\n`;
      }
      
      if (pickupDate) body += `Pickup Date: ${pickupDate}\n`;
      if (returnDate) body += `Return Date: ${returnDate}\n`;
      if (specialRequests) body += `Special Requests: ${specialRequests}\n\n`;
      
      body += `Please provide availability, pricing details, and booking procedures.\n\n`;
      body += `Thank you for your time.\n\nBest regards`;
      
      const emailUrl = `mailto:info@rwandago.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      window.location.href = emailUrl;
    }
    
    // Show login prompt
    function showLoginPrompt() {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
      modal.innerHTML = `
        <div class="glass-card rounded-3xl p-8 max-w-md w-full">
          <div class="text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <i class="fas fa-sign-in-alt text-primary-600 text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Login Required</h3>
            <p class="text-gray-600 mb-6">Please login to book this vehicle and enjoy our premium rental services.</p>
            <div class="flex gap-3">
              <button onclick="this.closest('.fixed').remove()" class="px-6 py-2 border border-gray-300 rounded-2xl hover:bg-gray-50 transition">
                Cancel
              </button>
              <button onclick="document.getElementById('signinModal').classList.remove('hidden'); this.closest('.fixed').remove();" class="cta-button text-white px-6 py-2 rounded-2xl">
                Login Now
              </button>
            </div>
          </div>
        </div>
      `;
      
      modal.addEventListener('click', function(e) {
        if (e.target === modal) {
          modal.remove();
        }
      });
      
      document.body.appendChild(modal);
    }

    // Simple gallery switcher for main image
    function showImage(index) {
      currentImageIndex = index;
      const mainImage = document.getElementById('mainImage');
      if (mainImage && carImages[index]) {
        mainImage.src = carImages[index];
      }
      
      // Update gallery modal if open
      const galleryImage = document.getElementById('mainGalleryImage');
      if (galleryImage && carImages[index]) {
        galleryImage.src = carImages[index];
        document.getElementById('imageCounter').textContent = index + 1;
        
        // Update thumbnail selection
        document.querySelectorAll('.thumbnail').forEach((thumb, i) => {
          if (i === index) {
            thumb.classList.add('border-white');
            thumb.classList.remove('border-transparent');
          } else {
            thumb.classList.remove('border-white');
            thumb.classList.add('border-transparent');
          }
        });
      }
    }

    // Gallery modal functions
    function openGalleryModal() {
      document.getElementById('galleryModal').classList.remove('hidden');
      showImage(0);
      document.body.style.overflow = 'hidden';
    }

    function closeGalleryModal() {
      document.getElementById('galleryModal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    function nextImage() {
      currentImageIndex = (currentImageIndex + 1) % carImages.length;
      showImage(currentImageIndex);
    }

    function previousImage() {
      currentImageIndex = (currentImageIndex - 1 + carImages.length) % carImages.length;
      showImage(currentImageIndex);
    }

    // Single image modal functions
    function openImageModal(imageSrc) {
      document.getElementById('modalImage').src = imageSrc;
      document.getElementById('imageModal').classList.remove('hidden');
      document.getElementById('imageModal').classList.add('flex');
      document.body.style.overflow = 'hidden';
    }

    function closeImageModal() {
      document.getElementById('imageModal').classList.add('hidden');
      document.getElementById('imageModal').classList.remove('flex');
      document.body.style.overflow = 'auto';
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
      if (document.getElementById('galleryModal').classList.contains('hidden') === false) {
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') previousImage();
        if (e.key === 'Escape') closeGalleryModal();
      }
      if (document.getElementById('imageModal').classList.contains('hidden') === false) {
        if (e.key === 'Escape') closeImageModal();
      }
    });

    // Close modals on background click
    document.getElementById('galleryModal').addEventListener('click', function(e) {
      if (e.target === this) closeGalleryModal();
    });
    
    document.getElementById('imageModal').addEventListener('click', function(e) {
      if (e.target === this) closeImageModal();
    });
    
    // Set minimum dates
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('pickupDate').min = today;
    document.getElementById('returnDate').min = today;
    
    // Update return date minimum when pickup date changes
    document.getElementById('pickupDate').addEventListener('change', function() {
      document.getElementById('returnDate').min = this.value;
    });
  </script>
</body>
</html>
