<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/config.php');

// Debug: Check database connection
if (!$dbh) {
    die('Database connection failed');
}

// Debug: Check if table exists and has data
try {
    $debugSql = "SELECT COUNT(*) as count FROM tblcarrental";
    $debugQuery = $dbh->prepare($debugSql);
    $debugQuery->execute();
    $carCount = $debugQuery->fetch(PDO::FETCH_OBJ)->count;
    // echo "<!-- Debug: Found $carCount cars in database -->";
} catch (Exception $e) {
    echo "<!-- Debug Error: " . $e->getMessage() . " -->";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🚗 Rent Premium Cars - RwandaGo & Safaris | Luxury Vehicle Rentals</title>
  <meta name="description" content="Discover Rwanda's premium car rental fleet with revolutionary booking experience. SUVs, luxury sedans, and adventure vehicles."/>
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
    
    .neural-bg {
      background: radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 40% 80%, rgba(22, 163, 74, 0.1) 0%, transparent 50%);
    }
    
    .glass-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .smart-card {
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
      backdrop-filter: blur(25px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .smart-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(0, 255, 136, 0.1), transparent);
      transition: left 0.6s;
    }
    
    .smart-card:hover::before {
      left: 100%;
    }
    
    .smart-card:hover {
      transform: translateY(-12px) scale(1.02);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2), 0 0 40px rgba(0, 255, 136, 0.3);
    }
    
    .filter-chip {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(34, 197, 94, 0.2);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .filter-chip.active {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      color: white;
      box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
      transform: translateY(-2px);
    }
    
    .filter-chip:hover:not(.active) {
      background: rgba(34, 197, 94, 0.1);
      border-color: #22c55e;
      transform: translateY(-1px);
    }
    
    .search-box {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(15px);
      border: 2px solid rgba(255, 255, 255, 0.3);
      transition: all 0.3s ease;
    }
    
    .search-box:focus {
      border-color: #00ff88;
      box-shadow: 0 0 20px rgba(0, 255, 136, 0.2);
    }
    
    .price-badge {
      background: linear-gradient(135deg, rgba(0, 255, 136, 0.9), rgba(34, 197, 94, 0.9));
      backdrop-filter: blur(10px);
      animation: glow 3s ease-in-out infinite alternate;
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
    
    .hero-gradient {
      position: relative;
      overflow: hidden;
    }
    
    .hero-slider .slide {
      opacity: 0;
      transition: opacity 1.5s ease-in-out;
    }
    
    .hero-slider .slide.active {
      opacity: 1;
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
    
    .reveal-scale {
      opacity: 0;
      transform: scale(0.8);
      transition: all 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    
    .reveal-scale.active {
      opacity: 1;
      transform: scale(1);
    }
    
    .tilt-card {
      transform-style: preserve-3d;
      transition: transform 0.3s ease;
    }
    
    .glow-on-hover:hover {
      box-shadow: 0 0 30px rgba(0, 255, 136, 0.4), 0 0 60px rgba(0, 255, 136, 0.2);
      transition: box-shadow 0.3s ease;
    }
    
    .scroll-indicator {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, #22c55e, #00ff88);
      transform-origin: left;
      z-index: 1000;
    }
    
    .stats-counter {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    @media (max-width: 768px) {
      .smart-card:hover {
        transform: translateY(-6px) scale(1.01);
      }
    }
  </style>
</head>
<body class="bg-gray-50">
  <?php include('includes/header.php'); ?>

  <!-- Revolutionary Hero Section -->
  <section class="hero-gradient py-24 md:py-32 neural-bg relative overflow-hidden">
    <!-- Sliding Background Images -->
    <div class="absolute inset-0">
      <div class="hero-slider relative w-full h-full">
        <div class="slide active absolute inset-0">
          <img src="images/car-1.jpg" class="w-full h-full object-cover" alt="Luxury Car">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/car-2.jpg" class="w-full h-full object-cover" alt="SUV Rental">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/car-3.jpg" class="w-full h-full object-cover" alt="Adventure Vehicle">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/car-4.jpg" class="w-full h-full object-cover" alt="Premium Fleet">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
      </div>
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/10 to-black/20"></div>
    <div class="max-w-7xl mx-auto px-5 md:px-8 text-center text-white relative z-10">
      <div class="reveal">
        <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 mb-6">
          <i class="fas fa-car text-neon mr-2"></i>
          <span class="text-sm font-semibold">Premium Rentals</span>
        </div>
        <h1 class="text-5xl md:text-7xl font-black mb-6 bg-gradient-to-r from-white via-white to-neon bg-clip-text text-transparent">
          Drive Rwanda
        </h1>
        <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto mb-8 leading-relaxed">
          Experience Rwanda's premium car rental fleet with revolutionary booking, luxury vehicles, and 24/7 support
        </p>
        
        <!-- Live Stats -->
        <div class="grid grid-cols-3 gap-4 max-w-md mx-auto mt-12">
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon" id="carCount">0</div>
            <div class="text-sm opacity-80">Vehicles</div>
          </div>
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon">24/7</div>
            <div class="text-sm opacity-80">Support</div>
          </div>
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon">GPS</div>
            <div class="text-sm opacity-80">Included</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  
  <!-- Smart Filters & Search -->
  <section class="py-12 neural-bg relative">
    <div class="max-w-7xl mx-auto px-5 md:px-8">
      <div class="glass-card rounded-3xl p-6 md:p-8 reveal">
        <!-- Filter Chips -->
        <div class="flex flex-wrap gap-3 mb-6">
          <button class="filter-chip active px-6 py-3 rounded-full text-sm font-semibold" data-filter="all">
            <i class="fas fa-car mr-2"></i>All Cars
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="suv">
            <i class="fas fa-truck mr-2"></i>SUV
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="sedan">
            <i class="fas fa-car-side mr-2"></i>Sedan
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="luxury">
            <i class="fas fa-crown mr-2"></i>Luxury
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="economy">
            <i class="fas fa-dollar-sign mr-2"></i>Economy
          </button>
        </div>
        
        <!-- Search & Sort -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex-1 relative">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Search cars, brands, features..." 
                   class="search-box w-full pl-12 pr-4 py-4 rounded-2xl text-gray-700 placeholder-gray-400 focus:outline-none">
          </div>
          <div class="flex gap-3">
            <select id="sortSelect" class="search-box px-6 py-4 rounded-2xl text-gray-700 focus:outline-none cursor-pointer">
              <option value="name">🚗 Sort by Name</option>
              <option value="price-low">💰 Price: Low to High</option>
              <option value="price-high">💎 Price: High to Low</option>
              <option value="seats">👥 Most Seats</option>
              <option value="newest">🆕 Newest First</option>
            </select>
          </div>
        </div>
        
        <!-- Results Counter -->
        <div class="mt-6 flex items-center justify-between text-sm text-gray-600">
          <span id="resultsCount">Showing all vehicles</span>
          <div class="flex items-center gap-2">
            <span>View:</span>
            <button class="view-btn active" data-view="grid"><i class="fas fa-th"></i></button>
            <button class="view-btn" data-view="list"><i class="fas fa-list"></i></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Cars Grid -->
  <section class="py-12">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php 
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 9;
        $offset = ($page - 1) * $limit;
        
        $countSql = "SELECT COUNT(*) as total FROM tblcarrental WHERE IsActive = 1";
        $countQuery = $dbh->prepare($countSql);
        $countQuery->execute();
        $totalCars = $countQuery->fetch(PDO::FETCH_OBJ)->total;
        $totalPages = ceil($totalCars / $limit);
        
        $sql = "SELECT c.*, 
                       (SELECT COUNT(*) FROM tblcarroutes WHERE car_id = c.id) as route_count,
                       (SELECT MIN(price) FROM tblcarroutes WHERE car_id = c.id) as min_route_price,
                       (SELECT MAX(price) FROM tblcarroutes WHERE car_id = c.id) as max_route_price,
                       (SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = c.id ORDER BY DisplayOrder LIMIT 1) as MediaPath
                FROM tblcarrental c 
                WHERE c.IsActive = 1
                ORDER BY c.SortOrder ASC, c.CreationDate DESC 
                LIMIT :limit OFFSET :offset";
        $query = $dbh->prepare($sql);
        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        

        
        echo "<!-- Debug: Query returned " . $query->rowCount() . " rows -->";
        
        if($query->rowCount() > 0) {
          foreach($results as $result) { 
            // Use actual uploaded image or fallback to default
            if (!empty($result->MediaPath)) {
                $carImage = 'admin/carimages/' . htmlentities($result->MediaPath);
            } else {
                // Fallback to default images based on car type
                $carTypeL = strtolower($result->CarType);
                if (strpos($carTypeL, 'suv') !== false) {
                    $carImage = 'images/car-1.jpg';
                } elseif (strpos($carTypeL, 'van') !== false) {
                    $carImage = 'images/car-2.jpg';
                } elseif (strpos($carTypeL, 'sedan') !== false) {
                    $carImage = 'images/car-3.jpg';
                } else {
                    $carImage = 'images/car-4.jpg';
                }
            }
            $carName = htmlentities($result->CarName);
            $carType = htmlentities($result->CarType);
            $carSeats = htmlentities($result->SeatingCapacity);
            $carPrice = htmlentities($result->CarPricePerDay);
            $fuelType = htmlentities($result->FuelType ?? 'Petrol');
            $modelYear = htmlentities($result->ModelYear ?? '2020');
            $carId = htmlentities($result->id);
        ?>
        <div class="smart-card rounded-3xl shadow-xl overflow-hidden reveal-scale tilt-card glow-on-hover" data-name="<?php echo $carName; ?>" data-type="<?php echo $carType; ?>" data-price="<?php echo $carPrice; ?>" data-seats="<?php echo $carSeats; ?>">
          <div class="relative h-72 group">
            <img src="<?php echo $carImage; ?>" alt="<?php echo $carName; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
            
            <!-- Car Type Badge -->
            <div class="absolute top-4 left-4">
              <div class="bg-white/90 backdrop-blur-sm px-3 py-2 rounded-full">
                <span class="text-xs font-bold text-gray-700"><?php echo $carType; ?></span>
              </div>
            </div>
            
            <!-- Price Badge -->
            <div class="absolute top-4 right-4">
              <span class="price-badge text-white px-4 py-2 rounded-full text-sm font-black">
                $<?php echo number_format($carPrice, 0); ?>/day
              </span>
            </div>
            
            <!-- WhatsApp Quick Book -->
            <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <button onclick="quickWhatsAppBook('<?php echo addslashes($carName); ?>', '<?php echo $carPrice; ?>')" class="bg-green-500 hover:bg-green-600 text-white p-3 rounded-full shadow-lg transition" title="Quick WhatsApp Booking">
                <i class="fab fa-whatsapp text-lg"></i>
              </button>
            </div>
            
            <!-- Quick Actions -->
            <div class="absolute top-4 right-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition" title="Add to Favorites">
                <i class="fas fa-heart"></i>
              </button>
            </div>
            
            <!-- Car Features -->
            <div class="absolute bottom-4 left-4 right-4">
              <div class="flex items-center text-white mb-2">
                <i class="fas fa-users mr-2 text-neon"></i>
                <span class="text-sm font-medium"><?php echo $carSeats; ?> Seats</span>
                <span class="mx-2">•</span>
                <i class="fas fa-gas-pump mr-2 text-neon"></i>
                <span class="text-sm font-medium"><?php echo $fuelType; ?></span>
              </div>
              <div class="flex items-center text-white/80 text-xs">
                <i class="fas fa-calendar mr-1"></i>
                <span class="mr-3"><?php echo $modelYear; ?></span>
                <i class="fas fa-shield-check mr-1"></i>
                <span class="mr-3">Insured</span>
                <i class="fas fa-map-marked-alt mr-1"></i>
                <span>GPS</span>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2"><?php echo $carName; ?></h3>
            
            <!-- Car Features -->
            <div class="mb-4">
              <div class="flex flex-wrap gap-2">
                <span class="bg-primary-50 text-primary-700 px-3 py-1 rounded-full text-xs font-medium">
                  <i class="fas fa-snowflake mr-1"></i>AC
                </span>
                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-medium">
                  <i class="fas fa-bluetooth mr-1"></i>Bluetooth
                </span>
                <span class="bg-green-50 text-green-700 px-3 py-1 rounded-full text-xs font-medium">
                  <i class="fas fa-shield-check mr-1"></i>Insurance
                </span>
              </div>
            </div>
            
            <!-- Car Stats -->
            <div class="grid grid-cols-3 gap-3 mb-4 text-center">
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-tachometer-alt text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1">Auto</div>
              </div>
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-gas-pump text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1"><?php echo $fuelType; ?></div>
              </div>
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-users text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1"><?php echo $carSeats; ?> Seats</div>
              </div>
            </div>
            
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-600">
                <div class="flex items-center">
                  <span class="font-bold text-lg text-gray-900">$<?php echo number_format($carPrice, 0); ?></span>
                  <span class="ml-1">per day</span>
                </div>
              </div>
              <div class="flex gap-2">
                <button onclick="quickWhatsAppBook('<?php echo addslashes($carName); ?>', '<?php echo $carPrice; ?>')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center" title="WhatsApp Booking">
                  <i class="fab fa-whatsapp mr-1"></i>
                </button>
                <a href="car-details.php?carid=<?php echo $carId; ?>" class="cta-button text-white px-6 py-2 rounded-full font-semibold text-sm">
                  Details
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php } } else { 
          echo "<!-- Debug: No cars found in query result -->";
        ?>
        <div class="col-span-full text-center py-12">
          <i class="fa-solid fa-car text-6xl text-gray-300 mb-4"></i>
          <h3 class="text-xl font-semibold text-gray-600 mb-2">No vehicles found</h3>
          <p class="text-gray-500">Database may be empty or connection issue</p>
        </div>
        <?php } ?>
      </div>
      
      <!-- Pagination -->
      <?php if($totalPages > 1) { ?>
      <div class="flex justify-center items-center mt-12 gap-2">
        <?php if($page > 1) { ?>
        <a href="?page=<?php echo $page-1; ?>" class="glass-card px-4 py-2 rounded-2xl hover:bg-primary-50 transition flex items-center">
          <i class="fas fa-chevron-left mr-2"></i>Previous
        </a>
        <?php } ?>
        
        <div class="flex gap-2 mx-4">
          <?php for($i = 1; $i <= $totalPages; $i++) { ?>
          <a href="?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'bg-primary-600 text-white' : 'glass-card hover:bg-primary-50'; ?> w-10 h-10 rounded-2xl flex items-center justify-center font-semibold transition">
            <?php echo $i; ?>
          </a>
          <?php } ?>
        </div>
        
        <?php if($page < $totalPages) { ?>
        <a href="?page=<?php echo $page+1; ?>" class="glass-card px-4 py-2 rounded-2xl hover:bg-primary-50 transition flex items-center">
          Next<i class="fas fa-chevron-right ml-2"></i>
        </a>
        <?php } ?>
      </div>
      <?php } ?>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <script>
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      initializeAnimations();
      initializeFilters();
      initializeSearch();
      initializeSort();
      updateCarCount();
      initializeHeroSlider();
      initializeScrollEffects();
      initializeTiltCards();
      createScrollIndicator();
    });
    
    // Hero slider
    function initializeHeroSlider() {
      let currentSlide = 0;
      const slides = document.querySelectorAll('.hero-slider .slide');
      
      function showSlide(n) {
        if (slides.length > 0) {
          slides[currentSlide].classList.remove('active');
          currentSlide = (n + slides.length) % slides.length;
          slides[currentSlide].classList.add('active');
        }
      }
      
      if (slides.length > 1) {
        setInterval(() => showSlide(currentSlide + 1), 4000);
      }
    }
    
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
      
      document.querySelectorAll('.reveal, .reveal-scale').forEach(el => observer.observe(el));
      
      // Animate car count
      const countEl = document.getElementById('carCount');
      const totalCars = document.querySelectorAll('.smart-card').length;
      let count = 0;
      const duration = 2000;
      const startTime = performance.now();
      
      function animateCount(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        
        count = Math.floor(easeOutQuart * totalCars);
        countEl.textContent = count;
        
        if (progress < 1) {
          requestAnimationFrame(animateCount);
        }
      }
      
      requestAnimationFrame(animateCount);
    }
    
    // Smart filter functionality
    function initializeFilters() {
      document.querySelectorAll('.filter-chip').forEach(btn => {
        btn.addEventListener('click', function() {
          document.querySelectorAll('.filter-chip').forEach(b => b.classList.remove('active'));
          this.classList.add('active');
          
          const filter = this.dataset.filter;
          const cards = document.querySelectorAll('.smart-card');
          let visibleCount = 0;
          
          cards.forEach((card, index) => {
            const carName = card.dataset.name.toLowerCase();
            const carType = card.dataset.type.toLowerCase();
            
            if (filter === 'all' || carName.includes(filter) || carType.includes(filter)) {
              card.style.display = 'block';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });
          
          setTimeout(() => updateResultsCount(visibleCount), 300);
        });
      });
    }
    
    // Enhanced search
    function initializeSearch() {
      const searchInput = document.getElementById('searchInput');
      let searchTimeout;
      
      searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
          const searchTerm = this.value.toLowerCase();
          const cards = document.querySelectorAll('.smart-card');
          let visibleCount = 0;
          
          cards.forEach(card => {
            const name = card.dataset.name.toLowerCase();
            const type = card.dataset.type.toLowerCase();
            
            if (name.includes(searchTerm) || type.includes(searchTerm) || searchTerm === '') {
              card.style.display = 'block';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });
          
          setTimeout(() => updateResultsCount(visibleCount), 200);
        }, 300);
      });
    }
    
    // Advanced sort
    function initializeSort() {
      document.getElementById('sortSelect').addEventListener('change', function() {
        const sortBy = this.value;
        const grid = document.getElementById('carsGrid') || document.querySelector('.grid');
        const cards = Array.from(document.querySelectorAll('.smart-card'));
        
        cards.sort((a, b) => {
          switch(sortBy) {
            case 'name':
              return a.dataset.name.localeCompare(b.dataset.name);
            case 'price-low':
              return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            case 'price-high':
              return parseInt(b.dataset.price) - parseInt(a.dataset.price);
            case 'seats':
              return parseInt(b.dataset.seats) - parseInt(a.dataset.seats);
            case 'newest':
              return Math.random() - 0.5;
            default:
              return 0;
          }
        });
        
        cards.forEach((card, index) => {
          setTimeout(() => {
            card.style.animation = 'scaleIn 0.4s ease-out';
            grid.appendChild(card);
          }, index * 50);
        });
      });
    }
    
    // Update results count
    function updateResultsCount(count) {
      const resultsEl = document.getElementById('resultsCount');
      const total = document.querySelectorAll('.smart-card').length;
      
      if (count === total) {
        resultsEl.textContent = `Showing all ${total} vehicles`;
      } else {
        resultsEl.textContent = `Showing ${count} of ${total} vehicles`;
      }
    }
    
    // Update car count
    function updateCarCount() {
      const total = document.querySelectorAll('.smart-card').length;
      document.getElementById('carCount').textContent = total;
    }
    
    // Quick WhatsApp booking function
    function quickWhatsAppBook(carName, carPrice) {
      let message = `🚗 *Car Rental Inquiry*\n\n`;
      message += `*Vehicle:* ${carName}\n`;
      message += `*Price:* $${carPrice}/day\n\n`;
      message += `Hi! I'm interested in renting this vehicle. Please provide availability and booking details. Thank you!`;
      
      const whatsappUrl = `https://wa.me/250788437263?text=${encodeURIComponent(message)}`;
      window.open(whatsappUrl, '_blank');
    }
    
    // Quick preview function
    function quickPreview(carId, carName, carType, carPrice, carSeats) {
      const modal = document.createElement('div');
      modal.className = 'fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4';
      modal.innerHTML = `
        <div class="glass-card rounded-3xl p-8 max-w-md w-full animate-scale-in">
          <div class="text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">${carName}</h3>
            <div class="flex items-center justify-center text-gray-600 mb-4">
              <i class="fas fa-car mr-2 text-primary-600"></i>
              ${carType}
            </div>
            <div class="flex items-center justify-center mb-4">
              <div class="flex items-center mr-4">
                <i class="fas fa-users mr-2 text-primary-600"></i>
                <span class="text-sm">${carSeats} Seats</span>
              </div>
              <div class="flex items-center">
                <i class="fas fa-shield-check mr-2 text-primary-600"></i>
                <span class="text-sm">Insured</span>
              </div>
            </div>
            <div class="text-3xl font-bold text-primary-600 mb-6">$${parseInt(carPrice).toLocaleString()}<span class="text-sm font-normal">/day</span></div>
            <div class="flex gap-3">
              <button onclick="quickWhatsAppBook('${carName}', '${carPrice}')" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-2xl flex items-center">
                <i class="fab fa-whatsapp mr-2"></i>Book via WhatsApp
              </button>
              <a href="car-details.php?carid=${carId}" class="cta-button text-white px-6 py-2 rounded-2xl">
                View Details
              </a>
            </div>
            <button onclick="this.closest('.fixed').remove()" class="mt-3 px-6 py-2 border border-gray-300 rounded-2xl hover:bg-gray-50 transition">
              Close
            </button>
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
    
    // Advanced scroll effects
    function initializeScrollEffects() {
      let ticking = false;
      
      function updateScrollEffects() {
        const scrolled = window.pageYOffset;
        const heroImages = document.querySelectorAll('.hero-slider img');
        heroImages.forEach(img => {
          img.style.transform = `translateY(${scrolled * -0.3}px) scale(1.1)`;
        });
        ticking = false;
      }
      
      function requestTick() {
        if (!ticking) {
          requestAnimationFrame(updateScrollEffects);
          ticking = true;
        }
      }
      
      window.addEventListener('scroll', requestTick);
    }
    
    // 3D tilt effect for cards
    function initializeTiltCards() {
      document.querySelectorAll('.tilt-card').forEach(card => {
        card.addEventListener('mousemove', (e) => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          
          const centerX = rect.width / 2;
          const centerY = rect.height / 2;
          
          const rotateX = (y - centerY) / 10;
          const rotateY = (centerX - x) / 10;
          
          card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
        });
        
        card.addEventListener('mouseleave', () => {
          card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        });
      });
    }
    
    // Scroll progress indicator
    function createScrollIndicator() {
      const indicator = document.createElement('div');
      indicator.className = 'scroll-indicator';
      indicator.style.transform = 'scaleX(0)';
      document.body.appendChild(indicator);
      
      window.addEventListener('scroll', () => {
        const scrollTop = window.pageYOffset;
        const docHeight = document.body.offsetHeight - window.innerHeight;
        const scrollPercent = scrollTop / docHeight;
        
        indicator.style.transform = `scaleX(${scrollPercent})`;
      });
    }
  </script>
</body>
</html>