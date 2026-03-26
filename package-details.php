<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(isset($_GET['pkgid'])) {
    $pid = intval($_GET['pkgid']);
    $sql = "SELECT * FROM tbltourpackages WHERE PackageId=:pid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pid', $pid, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    if(!$result) {
        header('location:package-list.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>🌍 <?php echo htmlentities($result->PackageName); ?> - RwandaGo & Safaris</title>
  <meta name="description" content="<?php echo htmlentities(substr(strip_tags($result->PackageDetails), 0, 160)); ?>"/>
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
            'pulse-glow': 'pulseGlow 3s ease-in-out infinite'
          },
          keyframes: {
            float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
            glow: { '0%': { boxShadow: '0 0 20px rgba(0, 255, 136, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.6)' } },
            slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } },
            shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
            pulseGlow: { '0%, 100%': { boxShadow: '0 0 20px rgba(34, 197, 94, 0.4)' }, '50%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.8)' } }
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
    
    .hero-section {
      background: linear-gradient(135deg, rgba(22, 163, 74, 0.9), rgba(34, 197, 94, 0.8));
      position: relative;
      overflow: hidden;
    }
    
    .hero-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 30% 70%, rgba(0, 255, 136, 0.2) 0%, transparent 50%);
    }
    
    .price-display {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      animation: pulse-glow 4s ease-in-out infinite;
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
    
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1rem;
    }
    
    .feature-item {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.9), rgba(240, 253, 244, 0.9));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(34, 197, 94, 0.1);
      transition: all 0.3s ease;
    }
    
    .feature-item:hover {
      transform: translateY(-2px);
      border-color: rgba(0, 255, 136, 0.3);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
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
  </style>
</head>
<body class="bg-gray-50">
  <?php include('includes/header.php'); ?>

  <!-- Revolutionary Hero Section -->
  <section class="hero-section relative h-[70vh] overflow-hidden" onclick="openImageModal('admin/pacakgeimages/<?php echo htmlentities($result->PackageImage); ?>')" style="cursor: pointer;">
    <img src="admin/pacakgeimages/<?php echo htmlentities($result->PackageImage); ?>" 
         alt="<?php echo htmlentities($result->PackageName); ?>" 
         class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
    
    <!-- Floating Action Buttons -->
    <div class="absolute top-6 right-6 flex gap-3">
      <button class="glass-card text-white px-4 py-2 rounded-2xl hover:bg-white/20 transition group">
        <i class="fa-solid fa-expand mr-2 group-hover:scale-110 transition-transform"></i>Full View
      </button>
      <button class="glass-card text-white px-4 py-2 rounded-2xl hover:bg-white/20 transition group">
        <i class="fa-solid fa-share mr-2 group-hover:scale-110 transition-transform"></i>Share
      </button>
    </div>
    
    <!-- Content -->
    <div class="absolute inset-0 flex items-end">
      <div class="max-w-7xl mx-auto px-5 md:px-8 pb-16 text-white w-full">
        <!-- Breadcrumb -->
        <div class="breadcrumb inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6 text-sm">
          <a href="index.php" class="hover:text-neon transition">🏠 Home</a>
          <i class="fa-solid fa-chevron-right text-xs opacity-60"></i>
          <a href="package-list.php" class="hover:text-neon transition">📦 Packages</a>
          <i class="fa-solid fa-chevron-right text-xs opacity-60"></i>
          <span class="text-neon font-medium"><?php echo htmlentities($result->PackageName); ?></span>
        </div>
        
        <div class="reveal">
          <h1 class="text-5xl md:text-7xl font-black mb-6 bg-gradient-to-r from-white via-white to-neon bg-clip-text text-transparent leading-tight">
            <?php echo htmlentities($result->PackageName); ?>
          </h1>
          
          <div class="flex flex-wrap items-center gap-6 text-lg mb-6">
            <div class="flex items-center glass-card px-4 py-2 rounded-full text-gray-800">
              <i class="fa-solid fa-map-marker-alt mr-2 text-neon"></i>
              <span class="font-semibold"><?php echo htmlentities($result->PackageLocation); ?></span>
            </div>
            <div class="flex items-center glass-card px-4 py-2 rounded-full text-gray-800">
              <i class="fa-solid fa-tag mr-2 text-neon"></i>
              <span class="font-semibold"><?php echo htmlentities($result->PackageType); ?></span>
            </div>
            <div class="flex items-center glass-card px-4 py-2 rounded-full text-gray-800">
              <i class="fa-solid fa-star mr-2 text-yellow-500"></i>
              <span class="font-semibold">4.9 ⭐ (127 reviews)</span>
            </div>
          </div>
          
          <div class="flex items-center gap-4">
            <div class="price-display text-white px-6 py-3 rounded-2xl font-black text-2xl">
              💬 Contact for Pricing
            </div>
            <div class="glass-card px-4 py-2 rounded-full text-sm text-gray-800">
              <i class="fa-solid fa-users mr-2 text-primary-600"></i>
              <span class="font-semibold">Max 12 people</span>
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
        
        <!-- Package Details -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Package Overview</h2>
            <div class="prose max-w-none">
              <?php echo $result->PackageDetails; ?>
            </div>
          </div>

          <!-- Features -->
          <?php if(!empty($result->PackageFetures)) { ?>
          <div class="glass-card rounded-3xl shadow-xl p-8 mb-8 reveal">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 flex items-center">
              <i class="fas fa-star-of-life text-primary-600 mr-3"></i>What's Included
            </h2>
            <div class="feature-grid">
              <?php 
              $features = explode(',', $result->PackageFetures);
              $featureIcons = [
                'accommodation' => 'fa-bed',
                'meals' => 'fa-utensils', 
                'transport' => 'fa-bus',
                'guide' => 'fa-user-tie',
                'activities' => 'fa-hiking',
                'permits' => 'fa-id-card',
                'insurance' => 'fa-shield-halved'
              ];
              
              foreach($features as $index => $feature) { 
                $cleanFeature = trim(htmlentities($feature));
                $iconClass = 'fa-check';
                
                // Smart icon detection
                foreach($featureIcons as $keyword => $icon) {
                  if(stripos($cleanFeature, $keyword) !== false) {
                    $iconClass = $icon;
                    break;
                  }
                }
              ?>
              <div class="feature-item p-4 rounded-2xl flex items-center group">
                <div class="w-12 h-12 bg-primary-100 rounded-2xl flex items-center justify-center mr-4 group-hover:bg-primary-200 transition">
                  <i class="fas <?php echo $iconClass; ?> text-primary-600 text-lg"></i>
                </div>
                <span class="font-medium text-gray-800"><?php echo $cleanFeature; ?></span>
              </div>
              <?php } ?>
            </div>
          </div>
          <?php } ?>

          <!-- Related Packages -->
          <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Similar Packages</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <?php 
              $sql = "SELECT * FROM tbltourpackages WHERE PackageId != :pid AND PackageType = :type LIMIT 4";
              $query = $dbh->prepare($sql);
              $query->bindParam(':pid', $pid, PDO::PARAM_STR);
              $query->bindParam(':type', $result->PackageType, PDO::PARAM_STR);
              $query->execute();
              $related = $query->fetchAll(PDO::FETCH_OBJ);
              
              foreach($related as $rel) {
              ?>
              <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                <img src="admin/pacakgeimages/<?php echo htmlentities($rel->PackageImage); ?>" 
                     class="w-full h-32 object-cover rounded-lg mb-3" 
                     alt="<?php echo htmlentities($rel->PackageName); ?>">
                <h3 class="font-semibold text-gray-900 mb-2"><?php echo htmlentities($rel->PackageName); ?></h3>
                <div class="flex items-center justify-between">
                  <span class="text-primary-600 font-bold">Contact for Pricing</span>
                  <a href="package-details.php?pkgid=<?php echo $rel->PackageId; ?>" 
                     class="text-primary-600 hover:text-primary-700 text-sm font-medium">View Details</a>
                </div>
              </div>
              <?php } ?>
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
              <div class="text-sm text-gray-600">💎 Premium Rwanda Experience</div>
            </div>

            <div class="space-y-6">
              <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">📅 Travel Date</label>
                <input type="date" id="travelDate" required 
                       class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">👥 Number of Travelers</label>
                <select id="travelers" required 
                        class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition">
                  <option value="">Select travelers</option>
                  <?php for($i = 1; $i <= 10; $i++) { ?>
                  <option value="<?php echo $i; ?>"><?php echo $i; ?> <?php echo $i == 1 ? 'Person' : 'People'; ?></option>
                  <?php } ?>
                </select>
              </div>

              <div>
                <label class="block text-sm font-bold text-gray-800 mb-3">💬 Special Requests</label>
                <textarea id="specialRequests" rows="3" 
                          class="w-full px-4 py-4 border-2 border-gray-200 rounded-2xl focus:ring-2 focus:ring-neon focus:border-neon transition"
                          placeholder="Dietary requirements, accessibility needs, special occasions..."></textarea>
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
                <h3 class="font-bold text-gray-800 mb-4">Get Best Pricing</h3>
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
                <i class="fas fa-headset text-primary-600 text-2xl mb-2"></i>
                <div class="text-xs font-semibold text-gray-700">24/7 Support</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Image Modal -->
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
      const travelersSelect = document.getElementById('travelers');
      const basePrice = <?php echo $result->PackagePrice; ?>;
      
      travelersSelect.addEventListener('change', function() {
        const travelers = parseInt(this.value) || 1;
        const total = basePrice * travelers;
        
        document.getElementById('totalPrice').textContent = total.toLocaleString();
        document.getElementById('finalTotal').textContent = total.toLocaleString();
        document.getElementById('travelerCount').textContent = travelers;
        
        // Animate price change
        const priceDisplay = document.querySelector('.price-display');
        priceDisplay.style.animation = 'none';
        setTimeout(() => {
          priceDisplay.style.animation = 'pulse-glow 4s ease-in-out infinite';
        }, 100);
      });
    }
    
    // WhatsApp contact function
    function contactViaWhatsApp() {
      const packageName = '<?php echo addslashes($result->PackageName); ?>';
      const packageLocation = '<?php echo addslashes($result->PackageLocation); ?>';
      const packageType = '<?php echo addslashes($result->PackageType); ?>';
      
      const travelDate = document.getElementById('travelDate').value;
      const travelers = document.getElementById('travelers').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let message = `🌍 *RWANDA TOUR INQUIRY*\n\n`;
      message += `📦 *Package:* ${packageName}\n`;
      message += `📍 *Location:* ${packageLocation}\n`;
      message += `🏷️ *Type:* ${packageType}\n\n`;
      
      if (travelDate) message += `📅 *Preferred Date:* ${travelDate}\n`;
      if (travelers) message += `👥 *Travelers:* ${travelers} person(s)\n`;
      if (specialRequests) message += `💬 *Special Requests:* ${specialRequests}\n\n`;
      
      message += `Please provide pricing and availability details. Thank you!`;
      
      const whatsappUrl = `https://wa.me/250788437263?text=${encodeURIComponent(message)}`;
      window.open(whatsappUrl, '_blank');
    }
    
    // Email contact function
    function contactViaEmail() {
      const packageName = '<?php echo addslashes($result->PackageName); ?>';
      const packageLocation = '<?php echo addslashes($result->PackageLocation); ?>';
      const packageType = '<?php echo addslashes($result->PackageType); ?>';
      
      const travelDate = document.getElementById('travelDate').value;
      const travelers = document.getElementById('travelers').value;
      const specialRequests = document.getElementById('specialRequests').value;
      
      let subject = `Tour Package Inquiry - ${packageName}`;
      let body = `Dear RwandaGo & Safaris Team,\n\n`;
      body += `I am interested in the following tour package:\n\n`;
      body += `Package: ${packageName}\n`;
      body += `Location: ${packageLocation}\n`;
      body += `Type: ${packageType}\n\n`;
      
      if (travelDate) body += `Preferred Travel Date: ${travelDate}\n`;
      if (travelers) body += `Number of Travelers: ${travelers}\n`;
      if (specialRequests) body += `Special Requests: ${specialRequests}\n\n`;
      
      body += `Please provide pricing, availability, and booking details.\n\n`;
      body += `Thank you for your time.\n\nBest regards`;
      
      const emailUrl = `mailto:rwandagosafaris@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      window.location.href = emailUrl;
    }

    // Image modal functions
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

    // Close modal on escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeImageModal();
      }
    });

    // Close modal on background click
    document.getElementById('imageModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeImageModal();
      }
    });
  </script>
</body>
</html>