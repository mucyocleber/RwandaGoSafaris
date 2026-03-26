<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🦅 Browse Packages - RwandaGo & Safaris | Discover Rwanda's Best Tours</title>
  <meta name="description" content="Browse our revolutionary collection of Rwanda tour packages. Smart filtering, immersive previews, and instant booking for gorilla trekking, cultural experiences & more."/>
  <link rel="icon" type="image/x-icon" href="images/favicon.ico">
  <link rel="apple-touch-icon" href="images/favicon.ico">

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
            'shimmer': 'shimmer 2s linear infinite'
          },
          keyframes: {
            float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
            glow: { '0%': { boxShadow: '0 0 20px rgba(0, 255, 136, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.6)' } },
            slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
            shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } }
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
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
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
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 30px rgba(0, 255, 136, 0.2);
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
    
    .feature-tag {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(240, 253, 244, 0.9));
      backdrop-filter: blur(8px);
      border: 1px solid rgba(34, 197, 94, 0.2);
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
          <img src="images/gorillas.jpg" class="w-full h-full object-cover" alt="Mountain Gorillas">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/kalisimbi.jpg" class="w-full h-full object-cover" alt="Mount Karisimbi">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/kigali.jpg" class="w-full h-full object-cover" alt="Kigali City">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
        <div class="slide absolute inset-0">
          <img src="images/palace.jpg" class="w-full h-full object-cover" alt="Royal Palace">
          <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/60 to-accent/70"></div>
        </div>
      </div>
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-black/10 to-black/20"></div>
    <div class="max-w-7xl mx-auto px-5 md:px-8 text-center text-white relative z-10">
      <div class="reveal">
        <div class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 mb-6">
          <i class="fas fa-compass text-neon mr-2"></i>
          <span class="text-sm font-semibold">Browse Packages</span>
        </div>
        <h1 class="text-5xl md:text-7xl font-black mb-6 bg-gradient-to-r from-white via-white to-neon bg-clip-text text-transparent">
          Discover Rwanda
        </h1>
        <p class="text-xl md:text-2xl opacity-90 max-w-3xl mx-auto mb-8 leading-relaxed">
          Revolutionary tour experiences with smart filtering, immersive previews, and instant booking
        </p>
        
        <!-- Live Stats -->
        <div class="grid grid-cols-3 gap-4 max-w-md mx-auto mt-12">
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon" id="packageCount">0</div>
            <div class="text-sm opacity-80">Packages</div>
          </div>
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon">4.9★</div>
            <div class="text-sm opacity-80">Rating</div>
          </div>
          <div class="stats-counter rounded-2xl p-4">
            <div class="text-2xl font-bold text-neon">24/7</div>
            <div class="text-sm opacity-80">Support</div>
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
            <i class="fas fa-globe mr-2"></i>All Packages
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="Adventure">
            <i class="fas fa-mountain mr-2"></i>Adventure
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="Cultural">
            <i class="fas fa-masks-theater mr-2"></i>Cultural
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="Wildlife">
            <i class="fas fa-paw mr-2"></i>Wildlife
          </button>
          <button class="filter-chip px-6 py-3 rounded-full text-sm font-semibold" data-filter="Leisure">
            <i class="fas fa-umbrella-beach mr-2"></i>Leisure
          </button>
        </div>
        
        <!-- Search & Sort -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex-1 relative">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            <input type="text" id="searchInput" placeholder="Search packages, locations, activities..." 
                   class="search-box w-full pl-12 pr-4 py-4 rounded-2xl text-gray-700 placeholder-gray-400 focus:outline-none">
          </div>
          <div class="flex gap-3">
            <select id="sortSelect" class="search-box px-6 py-4 rounded-2xl text-gray-700 focus:outline-none cursor-pointer">
              <option value="name">📝 Sort by Name</option>
              <option value="price-low">💰 Price: Low to High</option>
              <option value="price-high">💎 Price: High to Low</option>
              <option value="newest">🆕 Newest First</option>
              <option value="popular">🔥 Most Popular</option>
            </select>
            <button id="viewToggle" class="search-box px-6 py-4 rounded-2xl hover:bg-primary-50 transition" title="Toggle View">
              <i class="fas fa-th-large"></i>
            </button>
          </div>
        </div>
        
        <!-- Results Counter -->
        <div class="mt-6 flex items-center justify-between text-sm text-gray-600">
          <span id="resultsCount">Showing all packages</span>
          <div class="flex items-center gap-2">
            <span>View:</span>
            <button class="view-btn active" data-view="grid"><i class="fas fa-th"></i></button>
            <button class="view-btn" data-view="list"><i class="fas fa-list"></i></button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Packages Grid -->
  <section class="py-12">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div id="packagesGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php 
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 9;
        $offset = ($page - 1) * $limit;
        
        $countSql = "SELECT COUNT(*) as total FROM tbltourpackages";
        $countQuery = $dbh->prepare($countSql);
        $countQuery->execute();
        $totalPackages = $countQuery->fetch(PDO::FETCH_OBJ)->total;
        $totalPages = ceil($totalPackages / $limit);
        
        $sql = "SELECT * FROM tbltourpackages ORDER BY SortOrder ASC, Creationdate DESC LIMIT :limit OFFSET :offset";
        $query = $dbh->prepare($sql);
        $query->bindParam(':limit', $limit, PDO::PARAM_INT);
        $query->bindParam(':offset', $offset, PDO::PARAM_INT);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        
        if($query->rowCount() > 0) {
          foreach($results as $result) { 
            $packageImage = !empty($result->PackageImage) ? 'admin/pacakgeimages/'.htmlentities($result->PackageImage) : 'images/placeholder.svg';
            $packageName = htmlentities($result->PackageName);
            $packageLocation = htmlentities($result->PackageLocation);
            $packagePrice = htmlentities($result->PackagePrice);
            $packageType = htmlentities($result->PackageType);
            $packageFeatures = htmlentities($result->PackageFetures);
            $packageId = htmlentities($result->PackageId);
        ?>
        <div class="smart-card rounded-3xl shadow-xl overflow-hidden reveal-scale tilt-card glow-on-hover" data-type="<?php echo $packageType; ?>" data-price="<?php echo $packagePrice; ?>" data-name="<?php echo $packageName; ?>" data-date="<?php echo $result->Creationdate; ?>">
          <div class="relative h-72 group">
            <img src="<?php echo $packageImage; ?>" alt="<?php echo $packageName; ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-black/20"></div>
            
            <!-- Type Badge -->
            <div class="absolute top-4 left-4">
              <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-white/90 text-gray-900 backdrop-blur-sm">
                <?php 
                $typeIcons = [
                  'Adventure' => 'fa-mountain',
                  'Cultural' => 'fa-masks-theater', 
                  'Wildlife' => 'fa-paw',
                  'Leisure' => 'fa-umbrella-beach'
                ];
                $icon = $typeIcons[$packageType] ?? 'fa-map';
                ?>
                <i class="fas <?php echo $icon; ?> mr-1.5"></i><?php echo $packageType; ?>
              </span>
            </div>
            
            <!-- Contact Badge -->
            <div class="absolute top-4 right-4">
              <span class="price-badge text-white px-4 py-2 rounded-full text-sm font-black">
                Contact Us
              </span>
            </div>
            
            <!-- Quick Actions -->
            <div class="absolute top-4 right-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              <button class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white hover:bg-white/30 transition" title="Add to Wishlist">
                <i class="fas fa-heart"></i>
              </button>
            </div>
            
            <!-- Location -->
            <div class="absolute bottom-4 left-4 right-4">
              <div class="flex items-center text-white mb-2">
                <i class="fas fa-map-marker-alt mr-2 text-neon"></i>
                <span class="text-sm font-medium"><?php echo $packageLocation; ?></span>
              </div>
              <div class="flex items-center text-white/80 text-xs">
                <i class="fas fa-star text-yellow-400 mr-1"></i>
                <span class="mr-3">4.8 (127 reviews)</span>
                <i class="fas fa-users mr-1"></i>
                <span>Max 12 people</span>
              </div>
            </div>
          </div>
          
          <div class="p-6">
            <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2"><?php echo $packageName; ?></h3>
            
            <?php if(!empty($packageFeatures)) { ?>
            <div class="mb-4">
              <div class="flex flex-wrap gap-2">
                <?php 
                $features = explode(',', $packageFeatures);
                foreach(array_slice($features, 0, 4) as $feature) { 
                ?>
                <span class="feature-tag text-gray-700 px-3 py-1 rounded-full text-xs font-medium"><?php echo trim($feature); ?></span>
                <?php } ?>
                <?php if(count($features) > 4) { ?>
                <span class="text-gray-500 text-xs px-2 py-1">+<?php echo count($features) - 4; ?> more</span>
                <?php } ?>
              </div>
            </div>
            <?php } ?>
            
            <!-- Package Stats -->
            <div class="grid grid-cols-3 gap-3 mb-4 text-center">
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-clock text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1">Multi-day</div>
              </div>
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-camera text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1">Photo Tour</div>
              </div>
              <div class="bg-gray-50 rounded-lg p-2">
                <i class="fas fa-utensils text-primary-600 text-sm"></i>
                <div class="text-xs text-gray-600 mt-1">Meals Inc.</div>
              </div>
            </div>
            
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-600">
                <div class="flex items-center">
                  <i class="fas fa-calendar-alt mr-1 text-primary-600"></i>
                  <span>Available daily</span>
                </div>
              </div>
              <div class="flex gap-2">
                <button onclick="contactWhatsApp('<?php echo addslashes($packageName); ?>', '<?php echo addslashes($packageLocation); ?>')" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-full text-sm font-medium flex items-center" title="WhatsApp Contact">
                  <i class="fab fa-whatsapp mr-1"></i>
                </button>
                <a href="package-details.php?pkgid=<?php echo $packageId; ?>" class="cta-button text-white px-6 py-2 rounded-full font-semibold text-sm">
                  Details
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php } } else { ?>
        <div class="col-span-full text-center py-12">
          <i class="fa-solid fa-map-location-dot text-6xl text-gray-300 mb-4"></i>
          <h3 class="text-xl font-semibold text-gray-600 mb-2">No packages found</h3>
          <p class="text-gray-500">Try adjusting your search or filter criteria</p>
        </div>
        <?php } ?>
      </div>
      
      <!-- Pagination -->
      <?php if($totalPages > 1) { ?>
      <div class="flex justify-center items-center mt-12 gap-2">
        <?php if($page > 1) { ?>
        <a href="package-list.php?page=<?php echo $page-1; ?>" class="glass-card px-4 py-2 rounded-2xl hover:bg-primary-50 transition flex items-center">
          <i class="fas fa-chevron-left mr-2"></i>Previous
        </a>
        <?php } ?>
        
        <div class="flex gap-2 mx-4">
          <?php for($i = 1; $i <= $totalPages; $i++) { ?>
          <a href="package-list.php?page=<?php echo $i; ?>" class="<?php echo $i == $page ? 'bg-primary-600 text-white' : 'glass-card hover:bg-primary-50'; ?> w-10 h-10 rounded-2xl flex items-center justify-center font-semibold transition">
            <?php echo $i; ?>
          </a>
          <?php } ?>
        </div>
        
        <?php if($page < $totalPages) { ?>
        <a href="package-list.php?page=<?php echo $page+1; ?>" class="glass-card px-4 py-2 rounded-2xl hover:bg-primary-50 transition flex items-center">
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
      updatePackageCount();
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
        slides[currentSlide].classList.remove('active');
        currentSlide = (n + slides.length) % slides.length;
        slides[currentSlide].classList.add('active');
      }
      
      setInterval(() => showSlide(currentSlide + 1), 4000);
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
      
      // Animate package count with easing
      const countEl = document.getElementById('packageCount');
      const totalPackages = document.querySelectorAll('.smart-card').length;
      let count = 0;
      const duration = 2000;
      const startTime = performance.now();
      
      function animateCount(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        const easeOutQuart = 1 - Math.pow(1 - progress, 4);
        
        count = Math.floor(easeOutQuart * totalPackages);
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
            setTimeout(() => {
              if (filter === 'all' || card.dataset.type === filter) {
                card.style.display = 'block';
                card.style.animation = 'fadeIn 0.5s ease-out';
                visibleCount++;
              } else {
                card.style.display = 'none';
              }
            }, index * 50);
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
          
          cards.forEach((card, index) => {
            const name = card.dataset.name.toLowerCase();
            const type = card.dataset.type.toLowerCase();
            
            setTimeout(() => {
              if (name.includes(searchTerm) || type.includes(searchTerm) || searchTerm === '') {
                card.style.display = 'block';
                card.style.animation = 'slideUp 0.4s ease-out';
                visibleCount++;
              } else {
                card.style.display = 'none';
              }
            }, index * 30);
          });
          
          setTimeout(() => updateResultsCount(visibleCount), 200);
        }, 300);
      });
    }
    
    // Advanced sort
    function initializeSort() {
      document.getElementById('sortSelect').addEventListener('change', function() {
        const sortBy = this.value;
        const grid = document.getElementById('packagesGrid');
        const cards = Array.from(document.querySelectorAll('.smart-card'));
        
        cards.sort((a, b) => {
          switch(sortBy) {
            case 'name':
              return a.dataset.name.localeCompare(b.dataset.name);
            case 'price-low':
              return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            case 'price-high':
              return parseInt(b.dataset.price) - parseInt(a.dataset.price);
            case 'newest':
              return new Date(b.dataset.date) - new Date(a.dataset.date);
            case 'popular':
              return Math.random() - 0.5; // Simulate popularity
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
        resultsEl.textContent = `Showing all ${total} packages`;
      } else {
        resultsEl.textContent = `Showing ${count} of ${total} packages`;
      }
    }
    
    // Update package count
    function updatePackageCount() {
      const total = document.querySelectorAll('.smart-card').length;
      document.getElementById('packageCount').textContent = total;
    }
    
    // View toggle functionality
    document.querySelectorAll('.view-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        
        const view = this.dataset.view;
        const grid = document.getElementById('packagesGrid');
        
        if (view === 'list') {
          grid.className = 'space-y-6';
          document.querySelectorAll('.smart-card').forEach(card => {
            card.className = card.className.replace('rounded-3xl', 'rounded-2xl');
          });
        } else {
          grid.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8';
        }
      });
    });
    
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
    
    // WhatsApp contact function
    function contactWhatsApp(packageName, packageLocation) {
      let message = `🌍 *Tour Package Inquiry*\n\n`;
      message += `*Package:* ${packageName}\n`;
      message += `*Location:* ${packageLocation}\n\n`;
      message += `Hi! I'm interested in this tour package. Please provide pricing and availability details. Thank you!`;
      
      const whatsappUrl = `https://wa.me/250788437263?text=${encodeURIComponent(message)}`;
      window.open(whatsappUrl, '_blank');
    }
  </script>
</body>
</html>