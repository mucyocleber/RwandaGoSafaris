<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_GET['hotelid'])) {
    $hid = intval($_GET['hotelid']);
    $sql = "SELECT * FROM tblhotels WHERE id=:hid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':hid', $hid, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    if(!$result) {
        header('location:hotel-list.php');
        exit;
    }
    
    // Get hotel images
    $sql = "SELECT * FROM tblhotelmedia WHERE HotelId=:hid ORDER BY DisplayOrder";
    $query = $dbh->prepare($sql);
    $query->bindParam(':hid', $hid, PDO::PARAM_STR);
    $query->execute();
    $images = $query->fetchAll(PDO::FETCH_OBJ);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🏨 <?php echo htmlentities($result->HotelName); ?> - RwandaGo & Safaris</title>
  <meta name="description" content="<?php echo htmlentities($result->Summary ?? substr(strip_tags($result->HotelDescription), 0, 160)); ?>"/>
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
            'pulse-scale': 'pulseScale 2s ease-in-out infinite'
          },
          keyframes: {
            float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
            glow: { '0%': { boxShadow: '0 0 20px rgba(0, 255, 136, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.6)' } },
            slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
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
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .smart-booking {
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(255, 255, 255, 0.95));
      backdrop-filter: blur(25px);
      border: 2px solid rgba(34, 197, 94, 0.1);
      position: sticky;
      top: 100px;
      transition: all 0.3s ease;
    }
    
    .smart-booking:hover {
      border-color: rgba(0, 255, 136, 0.3);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1), 0 0 30px rgba(0, 255, 136, 0.1);
    }
    
    .star-rating { color: #fbbf24; }
    
    .price-display {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      animation: pulse-scale 4s ease-in-out infinite;
    }
    
    .whatsapp-btn {
      background: linear-gradient(135deg, #25d366, #128c7e);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .whatsapp-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .whatsapp-btn:hover::before {
      left: 100%;
    }
    
    .whatsapp-btn:hover {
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
    
    .breadcrumb {
      background: rgba(255, 255, 255, 0.2);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .auth-required {
      background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
      border: 2px solid rgba(239, 68, 68, 0.2);
    }
    
    .amenity-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
    }
    
    .amenity-item {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(240, 253, 244, 0.9));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(34, 197, 94, 0.1);
      transition: all 0.3s ease;
    }
    
    .amenity-item:hover {
      transform: translateY(-2px);
      border-color: rgba(0, 255, 136, 0.3);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body class="bg-gray-50">
  <?php include('includes/header.php'); ?>

  <!-- Image Gallery -->
  <section class="relative">
    <div class="grid grid-cols-4 gap-2 h-96">
      <?php if(!empty($images)) { 
        $mainImage = $images[0];
      ?>
      <div class="col-span-2 row-span-2 cursor-pointer" onclick="<?php echo count($images) > 1 ? 'openGalleryModal()' : 'openImageModal("admin/hotelimages/' . htmlentities($mainImage->MediaPath) . '")'; ?>">
        <img src="admin/hotelimages/<?php echo htmlentities($mainImage->MediaPath); ?>" 
             alt="<?php echo htmlentities($result->HotelName); ?>" 
             class="w-full h-full object-cover rounded-l-2xl hover:opacity-90 transition">
      </div>
      <?php 
      for($i = 1; $i < min(5, count($images)); $i++) { 
        $img = $images[$i];
      ?>
      <div class="<?php echo $i == 4 ? 'rounded-r-2xl overflow-hidden' : ''; ?> cursor-pointer" onclick="<?php echo count($images) > 1 ? 'openGalleryModal(); showImage(' . $i . ')' : 'openImageModal("admin/hotelimages/' . htmlentities($img->MediaPath) . '")'; ?>">
        <img src="admin/hotelimages/<?php echo htmlentities($img->MediaPath); ?>" 
             alt="Hotel Image" 
             class="w-full h-full object-cover hover:opacity-90 transition">
        <?php if($i == 4 && count($images) > 5) { ?>
        <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-white font-bold text-lg">
          +<?php echo count($images) - 4; ?> more
        </div>
        <?php } ?>
      </div>
      <?php } } else { ?>
      <div class="col-span-4 h-96 bg-gray-200 rounded-2xl flex items-center justify-center">
        <div class="text-center text-gray-500">
          <i class="fa-solid fa-image text-4xl mb-4"></i>
          <p>No images available</p>
        </div>
      </div>
      <?php } ?>
    </div>
    
    <?php if(!empty($images)) { ?>
      <?php if(count($images) > 1) { ?>
      <div class="absolute bottom-4 right-4">
        <button onclick="openGalleryModal()" class="bg-white px-4 py-2 rounded-lg shadow-lg text-sm font-medium hover:bg-gray-50 transition">
          <i class="fa-solid fa-images mr-2"></i>View All <?php echo count($images); ?> Photos
        </button>
      </div>
      <?php } else { ?>
      <div class="absolute bottom-4 right-4">
        <button onclick="openImageModal('admin/hotelimages/<?php echo htmlentities($images[0]->MediaPath); ?>')" class="bg-white px-4 py-2 rounded-lg shadow-lg text-sm font-medium hover:bg-gray-50 transition">
          <i class="fa-solid fa-expand mr-2"></i>View Full Size
        </button>
      </div>
      <?php } ?>
    <?php } ?>
  </section>

  <!-- Hotel Info -->
  <section class="py-8 neural-bg border-b">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="glass-card rounded-3xl p-6 md:p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
          <div>
            <div class="breadcrumb inline-flex items-center gap-2 px-4 py-2 rounded-full mb-4 text-sm">
              <a href="index.php" class="hover:text-neon transition">🏠 Home</a>
              <i class="fa-solid fa-chevron-right text-xs opacity-60"></i>
              <a href="hotel-list.php" class="hover:text-neon transition">🏨 Hotels</a>
              <i class="fa-solid fa-chevron-right text-xs opacity-60"></i>
              <span class="text-neon font-medium"><?php echo htmlentities($result->HotelName); ?></span>
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mb-4"><?php echo htmlentities($result->HotelName); ?></h1>
            <div class="flex flex-wrap items-center gap-6">
              <div class="flex items-center glass-card px-4 py-2 rounded-full">
                <div class="star-rating flex mr-2">
                  <?php 
                  $rating = (int)$result->StarRating;
                  for($i = 1; $i <= 5; $i++) { 
                  ?>
                  <i class="fa<?php echo $i <= $rating ? 's' : 'r'; ?> fa-star"></i>
                  <?php } ?>
                </div>
                <span class="font-semibold text-gray-700"><?php echo $rating; ?>.0 stars</span>
              </div>
              <div class="flex items-center glass-card px-4 py-2 rounded-full">
                <i class="fa-solid fa-location-dot mr-2 text-neon"></i>
                <span class="font-semibold text-gray-700"><?php echo htmlentities($result->HotelLocation); ?></span>
              </div>
              <div class="flex items-center glass-card px-4 py-2 rounded-full">
                <i class="fa-solid fa-shield-check mr-2 text-green-500"></i>
                <span class="font-semibold text-gray-700">Verified Hotel</span>
              </div>
            </div>
          </div>
          <div class="text-right">
            <div class="price-display inline-block px-6 py-4 rounded-2xl">
              <div class="text-3xl font-black text-white">Contact for Pricing</div>
              <div class="text-white/80 text-sm">Best rates available</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <section class="py-12">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        
        <!-- Hotel Details -->
        <div class="lg:col-span-2">
          <?php if(!empty($result->Summary)) { ?>
          <div class="glass-card rounded-3xl shadow-xl p-8 mb-8 reveal">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
              <i class="fas fa-hotel text-primary-600 mr-3"></i>About This Hotel
            </h2>
            <p class="text-gray-700 leading-relaxed text-lg"><?php echo htmlentities($result->Summary); ?></p>
          </div>
          <?php } ?>

          <div class="glass-card rounded-3xl shadow-xl p-8 mb-8 reveal">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 flex items-center">
              <i class="fas fa-info-circle text-primary-600 mr-3"></i>Hotel Description
            </h2>
            <div class="prose max-w-none text-gray-700 leading-relaxed">
              <?php echo $result->HotelDescription; ?>
            </div>
          </div>

          <!-- Amenities -->
          <div class="glass-card rounded-3xl shadow-xl p-8 mb-8 reveal">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center">
              <i class="fas fa-star text-primary-600 mr-3"></i>Hotel Amenities
            </h2>
            <div class="amenity-grid">
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-wifi text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Free WiFi</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-utensils text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Restaurant</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-car text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Free Parking</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-dumbbell text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Fitness Center</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-swimming-pool text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Swimming Pool</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-concierge-bell text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Room Service</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-spa text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Spa & Wellness</span>
              </div>
              <div class="amenity-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fa-solid fa-shield-check text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800">Safe & Secure</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Smart Booking Sidebar -->
        <div class="lg:col-span-1">
          <div class="smart-booking rounded-3xl shadow-2xl p-8 reveal">
            <div class="text-center mb-8">
              <div class="price-display inline-block px-6 py-4 rounded-2xl mb-4">
                <div class="text-2xl font-black text-white mb-1">Contact for Pricing</div>
                <div class="text-white/80 text-sm">Best rates available</div>
              </div>
              <div class="text-sm text-gray-600">🏨 Luxury Hotel Experience</div>
            </div>

            <div class="space-y-6">
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-bold text-gray-800 mb-3">📅 Check-in</label>
                  <input type="date" id="checkinDate" required 
                         class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-800 mb-3">📅 Check-out</label>
                  <input type="date" id="checkoutDate" required 
                         class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
                </div>
              </div>

              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-bold text-gray-800 mb-3">🏨 Rooms</label>
                  <select id="rooms" required 
                          class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
                    <?php for($i = 1; $i <= 5; $i++) { ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?> Room<?php echo $i > 1 ? 's' : ''; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-800 mb-3">👥 Guests</label>
                  <select id="guests" required 
                          class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
                    <?php for($i = 1; $i <= 8; $i++) { ?>
                    <option value="<?php echo $i; ?>"><?php echo $i; ?> Guest<?php echo $i > 1 ? 's' : ''; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">💬 Special Requests</label>
                <textarea id="specialRequests" rows="3" 
                          class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition"
                          placeholder="Room preferences, dietary requirements, special occasions..."></textarea>
              </div>

              <!-- Primary: WhatsApp Contact -->
              <button onclick="contactViaWhatsApp()" 
                      class="whatsapp-btn w-full text-white py-4 rounded-2xl font-bold text-lg mb-3">
                <i class="fab fa-whatsapp mr-3 text-xl"></i>Contact via WhatsApp
              </button>
              
              <!-- Secondary: Email Contact -->
              <button onclick="contactViaEmail()" 
                      class="w-full border-2 border-primary-600 text-primary-600 hover:bg-primary-50 px-6 py-3 rounded-2xl font-semibold flex items-center justify-center">
                <i class="fas fa-envelope mr-3"></i>Contact via Email
              </button>
            </div>

            <!-- Contact Information -->
            <div class="mt-8 pt-6 border-t-2 border-gray-100">
              <div class="text-center">
                <h3 class="font-bold text-gray-800 mb-4">Get Best Room Rates</h3>
                <p class="text-sm text-gray-600 mb-4">Contact us for personalized quotes and special offers</p>
                <div class="space-y-2 text-sm text-gray-700">
                  <div class="flex items-center justify-center">
                    <i class="fab fa-whatsapp mr-2 text-green-500"></i>
                    <span>+250 788 437 263</span>
                  </div>
                  <div class="flex items-center justify-center">
                    <i class="fas fa-envelope mr-2 text-primary-600"></i>
                    <span>rwandagosafaris@gmail.com</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Trust Indicators -->
            <div class="mt-8 grid grid-cols-2 gap-4 text-center">
              <div class="glass-card p-4 rounded-2xl">
                <i class="fas fa-shield-halved text-primary-600 text-2xl mb-2"></i>
                <div class="text-xs font-semibold text-gray-700">Secure Booking</div>
              </div>
              <div class="glass-card p-4 rounded-2xl">
                <i class="fas fa-concierge-bell text-primary-600 text-2xl mb-2"></i>
                <div class="text-xs font-semibold text-gray-700">24/7 Concierge</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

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
          <?php foreach($images as $index => $img) { ?>
          <img src="admin/hotelimages/<?php echo htmlentities($img->MediaPath); ?>" 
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
    // Hotel images array
    const hotelImages = [
      <?php foreach($images as $img) { ?>
      'admin/hotelimages/<?php echo htmlentities($img->MediaPath); ?>',
      <?php } ?>
    ];
    let currentImageIndex = 0;

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      initializeAnimations();
      initializePriceCalculator();
    });
    
    // Reveal animations
    function initializeAnimations() {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('active');
          }
        });
      }, { threshold: 0.1 });
      
      document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    }
    
    // Smart price calculator
    function initializePriceCalculator() {
      const checkinInput = document.getElementById('checkinDate');
      const checkoutInput = document.getElementById('checkoutDate');
      const roomsSelect = document.getElementById('rooms');
      const basePrice = <?php echo $result->HotelPricePerNight; ?>;
      
      function calculateTotal() {
        const checkin = new Date(checkinInput.value);
        const checkout = new Date(checkoutInput.value);
        const rooms = parseInt(roomsSelect.value) || 1;
        
        if (checkin && checkout && checkout > checkin) {
          const nights = Math.ceil((checkout - checkin) / (1000 * 60 * 60 * 24));
          const total = basePrice * nights * rooms;
          
          document.getElementById('nights').textContent = nights;
          document.getElementById('roomCount').textContent = rooms;
          document.getElementById('roomRate').textContent = (basePrice * rooms).toLocaleString();
          document.getElementById('totalPrice').textContent = total.toLocaleString();
          document.getElementById('finalTotal').textContent = total.toLocaleString();
          
          // Animate price change
          const priceDisplay = document.querySelector('.price-display');
          priceDisplay.style.animation = 'none';
          setTimeout(() => {
            priceDisplay.style.animation = 'pulse-scale 4s ease-in-out infinite';
          }, 100);
        }
      }
      
      checkinInput.addEventListener('change', calculateTotal);
      checkoutInput.addEventListener('change', calculateTotal);
      roomsSelect.addEventListener('change', calculateTotal);
    }
    
    // WhatsApp contact function
    function contactViaWhatsApp() {
      const hotelName = '<?php echo addslashes($result->HotelName); ?>';
      const hotelLocation = '<?php echo addslashes($result->HotelLocation); ?>';
      const starRating = <?php echo $result->StarRating; ?>;
      
      const checkinDate = document.getElementById('checkinDate').value;
      const checkoutDate = document.getElementById('checkoutDate').value;
      const rooms = document.getElementById('rooms').value;
      const guests = document.getElementById('guests').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let message = `🏨 *HOTEL INQUIRY*\n\n`;
      message += `🏨 *Hotel:* ${hotelName}\n`;
      message += `📍 *Location:* ${hotelLocation}\n`;
      message += `⭐ *Rating:* ${starRating} stars\n\n`;
      
      if (checkinDate) message += `📅 *Check-in:* ${checkinDate}\n`;
      if (checkoutDate) message += `📅 *Check-out:* ${checkoutDate}\n`;
      if (rooms) message += `🏨 *Rooms:* ${rooms}\n`;
      if (guests) message += `👥 *Guests:* ${guests}\n`;
      if (specialRequests) message += `💬 *Special Requests:* ${specialRequests}\n\n`;
      
      message += `Please provide room availability and pricing details. Thank you!`;
      
      const whatsappUrl = `https://wa.me/250788437263?text=${encodeURIComponent(message)}`;
      window.open(whatsappUrl, '_blank');
    }
    
    // Email contact function
    function contactViaEmail() {
      const hotelName = '<?php echo addslashes($result->HotelName); ?>';
      const hotelLocation = '<?php echo addslashes($result->HotelLocation); ?>';
      const starRating = <?php echo $result->StarRating; ?>;
      
      const checkinDate = document.getElementById('checkinDate').value;
      const checkoutDate = document.getElementById('checkoutDate').value;
      const rooms = document.getElementById('rooms').value;
      const guests = document.getElementById('guests').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let subject = `Hotel Inquiry - ${hotelName}`;
      let body = `Dear RwandaGo & Safaris Team,\n\n`;
      body += `I am interested in the following hotel:\n\n`;
      body += `Hotel: ${hotelName}\n`;
      body += `Location: ${hotelLocation}\n`;
      body += `Rating: ${starRating} stars\n\n`;
      
      if (checkinDate) body += `Check-in Date: ${checkinDate}\n`;
      if (checkoutDate) body += `Check-out Date: ${checkoutDate}\n`;
      if (rooms) body += `Number of Rooms: ${rooms}\n`;
      if (guests) body += `Number of Guests: ${guests}\n`;
      if (specialRequests) body += `Special Requests: ${specialRequests}\n\n`;
      
      body += `Please provide room availability, pricing, and booking details.\n\n`;
      body += `Thank you for your time.\n\nBest regards`;
      
      const emailUrl = `mailto:rwandagosafaris@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      window.location.href = emailUrl;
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

    function showImage(index) {
      currentImageIndex = index;
      document.getElementById('mainGalleryImage').src = hotelImages[index];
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

    function nextImage() {
      currentImageIndex = (currentImageIndex + 1) % hotelImages.length;
      showImage(currentImageIndex);
    }

    function previousImage() {
      currentImageIndex = (currentImageIndex - 1 + hotelImages.length) % hotelImages.length;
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
  </script>
</body>
</html>