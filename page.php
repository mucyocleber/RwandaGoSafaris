<?php
session_start();
error_reporting(0);
include('includes/config.php');

// Handle enquiries posted from a page (kept for compatibility)
if(isset($_POST['submit1'])){
  $fname = $_POST['fname'];
  $email = $_POST['email'];
  $mobile = $_POST['mobileno'];
  $subject = $_POST['subject'];
  $description = $_POST['description'];
  $sql = "INSERT INTO tblenquiry(FullName,EmailId,MobileNumber,Subject,Description) VALUES(:fname,:email,:mobile,:subject,:description)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':fname',$fname,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':mobile',$mobile,PDO::PARAM_STR);
  $query->bindParam(':subject',$subject,PDO::PARAM_STR);
  $query->bindParam(':description',$description,PDO::PARAM_STR);
  $query->execute();
  $lastInsertId = $dbh->lastInsertId();
  if($lastInsertId){ $msg = "Enquiry successfully submitted"; }
  else { $error = "Something went wrong. Please try again"; }
}

$pagetype = isset($_GET['type']) ? trim($_GET['type']) : '';
$title = $pagetype !== '' ? ucfirst($pagetype) : 'Page';
$content = '';
try {
  $sql = "SELECT type, detail FROM tblpages WHERE type = :pagetype LIMIT 1";
  $query = $dbh->prepare($sql);
  $query->bindParam(':pagetype',$pagetype,PDO::PARAM_STR);
  $query->execute();
  $row = $query->fetch(PDO::FETCH_OBJ);
  if($row){ $content = (string)$row->detail; }
} catch (PDOException $e) {
  $error = 'Database Error: '.$e->getMessage();
}

function h($v){ return htmlentities((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>📄 <?php echo h($title); ?> | RwandaGo & Safaris</title>
  <meta name="description" content="<?php echo h($title); ?> - RwandaGo & Safaris information page">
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
            'scale-in': 'scaleIn 0.5s ease-out'
          },
          keyframes: {
            float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-10px)' } },
            glow: { '0%': { boxShadow: '0 0 20px rgba(0, 255, 136, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(0, 255, 136, 0.6)' } },
            slideUp: { '0%': { opacity: '0', transform: 'translateY(30px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
            fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
            scaleIn: { '0%': { opacity: '0', transform: 'scale(0.9)' }, '100%': { opacity: '1', transform: 'scale(1)' } }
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
    
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease-out;
    }
    
    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }
    
    .prose p { margin: 1rem 0; line-height: 1.8; color: #374151; }
    .prose ul { list-style: none; margin: 1rem 0; }
    .prose ul li { position: relative; padding-left: 1.5rem; margin: 0.5rem 0; }
    .prose ul li::before { content: '•'; color: #00ff88; font-weight: bold; position: absolute; left: 0; }
    .prose h2 { font-size: 1.5rem; font-weight: 800; margin: 2rem 0 1rem 0; color: #1f2937; }
    .prose h3 { font-size: 1.25rem; font-weight: 700; margin: 1.5rem 0 0.75rem 0; color: #374151; }
    .prose strong { color: #1f2937; font-weight: 700; }
    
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
    
    .feature-card {
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      transition: all 0.3s ease;
    }
    
    .feature-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .info-badge {
      background: rgba(0, 255, 136, 0.1);
      border: 1px solid rgba(0, 255, 136, 0.2);
      color: #059669;
    }
  </style>
</head>
<body class="neural-bg text-gray-800">
  <?php include('includes/header.php'); ?>

  <!-- Revolutionary Hero -->
  <section class="py-20 md:py-24 neural-bg relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary-50/20 to-transparent"></div>
    <div class="max-w-6xl mx-auto px-5 md:px-8 text-center relative z-10">
      <div class="reveal">
        <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-6">
          <i class="fa-solid fa-file-lines mr-2"></i>Information Page
        </div>
        <h1 class="text-4xl md:text-6xl font-black text-gray-900 mb-6 bg-gradient-to-r from-gray-900 via-gray-900 to-neon bg-clip-text text-transparent">
          <?php echo h($title); ?>
        </h1>
        <div class="w-24 h-1 bg-gradient-to-r from-primary-500 to-neon mx-auto mb-8"></div>
        <?php if(!empty($msg)){ echo '<div class="mt-6 inline-block px-6 py-3 rounded-2xl bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold"><i class="fas fa-check-circle mr-2"></i>'.h($msg).'</div>'; } ?>
        <?php if(!empty($error)){ echo '<div class="mt-6 inline-block px-6 py-3 rounded-2xl bg-red-50 text-red-700 border border-red-200 font-semibold"><i class="fas fa-exclamation-circle mr-2"></i>'.h($error).'</div>'; } ?>
      </div>
    </div>
  </section>

  <?php if($pagetype === 'aboutus'){ ?>
  <!-- About Banner (mobile-first responsive) -->
  <section class="relative w-full min-h-[220px] md:min-h-[320px] overflow-hidden">
    <img src="images/landscape.jpg" alt="About Rwanda" class="absolute inset-0 w-full h-full object-cover"/>
    <div class="absolute inset-0 bg-black/40"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-4 py-10 text-white">
      <h2 class="text-2xl md:text-4xl font-extrabold">About Rwanda | Eco</h2>
      <p class="mt-2 text-white/90 max-w-2xl">We connect travelers with Rwanda’s nature, culture and warm hospitality through curated tours, premium stays and reliable transport.</p>
    </div>
  </section>
  <!-- About Highlights -->
  <section class="py-8 md:py-10 bg-white">
    <div class="max-w-5xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
      <div class="order-2 md:order-1">
        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-2">Our Promise</h3>
        <ul class="space-y-2 text-gray-700 text-sm md:text-base">
          <li class="flex"><i class="fa-solid fa-check text-primary-600 w-5 mt-1"></i> Thoughtfully designed itineraries that balance discovery and comfort</li>
          <li class="flex"><i class="fa-solid fa-check text-primary-600 w-5 mt-1"></i> Handpicked hotels and eco-lodges with character and service</li>
          <li class="flex"><i class="fa-solid fa-check text-primary-600 w-5 mt-1"></i> Premium car rentals and dedicated support, from arrival to farewell</li>
          <li class="flex"><i class="fa-solid fa-check text-primary-600 w-5 mt-1"></i> Community-aware, sustainable experiences that give back</li>
        </ul>
      </div>
      <div class="order-1 md:order-2">
        <div class="rounded-2xl overflow-hidden shadow border border-gray-100">
          <img src="images/culture.jpg" alt="Rwandan Culture" class="w-full h-56 md:h-64 object-cover"/>
        </div>
      </div>
    </div>
  </section>
  <?php } ?>
  <!-- Enhanced Content -->
  <main class="py-16 md:py-20">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <?php if($content !== '') { ?>
        <article class="glass-card rounded-3xl shadow-2xl p-8 md:p-12 reveal">
          <div class="prose max-w-none"><?php echo $content; ?></div>
        </article>
      <?php } else { ?>
        <div class="glass-card rounded-3xl shadow-2xl p-12 text-center reveal">
          <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-file-alt text-gray-400 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Content Not Available</h3>
          <p class="text-gray-600">The requested page content is currently not available. Please check back later or contact us for assistance.</p>
        </div>
      <?php } ?>

      <?php if($pagetype === 'contact'){ ?>
      <!-- Revolutionary Contact Hero -->
      <section class="mb-16 reveal">
        <div class="glass-card rounded-3xl shadow-2xl overflow-hidden">
          <div class="relative h-64 md:h-80">
            <img src="images/landscape.jpg" alt="Contact RwandaGo" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/50 to-black/70"></div>
            <div class="absolute inset-0 flex items-center justify-center text-center text-white">
              <div>
                <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-4 bg-white/20 backdrop-blur-md border border-white/30">
                  <i class="fas fa-headset mr-2"></i>24/7 Support
                </div>
                <h2 class="text-4xl md:text-5xl font-black mb-4 bg-gradient-to-r from-white via-white to-neon bg-clip-text text-transparent">
                  Get In Touch
                </h2>
                <p class="text-xl text-white/90 max-w-2xl mx-auto">
                  Ready to explore Rwanda? Our expert team is here to help you plan the perfect adventure
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact Information Grid -->
      <section class="mb-16 reveal">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          <!-- Phone -->
          <div class="feature-card p-8 rounded-3xl text-center">
            <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-phone text-primary-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Call Us</h3>
            <div class="space-y-2">
              <a href="tel:+250788437263" class="block text-primary-600 font-semibold hover:text-primary-700 transition">
                +250 788 437 263
              </a>
              <a href="tel:+250791291980" class="block text-primary-600 font-semibold hover:text-primary-700 transition">
                +250 791 291 980
              </a>
            </div>
            <p class="text-sm text-gray-600 mt-3">Available 24/7</p>
          </div>

          <!-- WhatsApp -->
          <div class="feature-card p-8 rounded-3xl text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fab fa-whatsapp text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">WhatsApp</h3>
            <div class="space-y-2">
              <a href="https://wa.me/250788437263" target="_blank" class="block text-green-600 font-semibold hover:text-green-700 transition">
                +250 788 437 263
              </a>
            </div>
            <p class="text-sm text-gray-600 mt-3">Instant messaging</p>
          </div>

          <!-- Email -->
          <div class="feature-card p-8 rounded-3xl text-center">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-envelope text-blue-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Email Us</h3>
            <div class="space-y-2">
              <a href="mailto:info@rwandago.com" class="block text-blue-600 font-semibold hover:text-blue-700 transition">
                info@rwandago.com
              </a>
              <a href="mailto:bookings@rwandago.com" class="block text-blue-600 font-semibold hover:text-blue-700 transition">
                bookings@rwandago.com
              </a>
            </div>
            <p class="text-sm text-gray-600 mt-3">Quick response</p>
          </div>

          <!-- Location -->
          <div class="feature-card p-8 rounded-3xl text-center">
            <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <i class="fas fa-map-marker-alt text-purple-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Visit Us</h3>
            <div class="text-gray-700 font-medium">
              <p>Kigali, Rwanda</p>
              <p>Nyarugenge District</p>
            </div>
            <p class="text-sm text-gray-600 mt-3">Mon-Sun 8AM-8PM</p>
          </div>
        </div>
      </section>

      <!-- Contact Form -->
      <section class="mb-16 reveal">
        <div class="glass-card rounded-3xl shadow-2xl p-8 md:p-12">
          <div class="text-center mb-10">
            <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-4">
              <i class="fas fa-paper-plane mr-2"></i>Send Message
            </div>
            <h3 class="text-3xl font-black text-gray-900 mb-4">Send Us An Enquiry</h3>
            <p class="text-gray-600 text-lg">We'll get back to you within 24 hours with personalized assistance</p>
          </div>
          
          <form method="post" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">👤 Full Name</label>
                <input type="text" name="fname" placeholder="Enter your full name" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition" required>
              </div>
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">📧 Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition" required>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">📱 Mobile Number</label>
                <input type="text" name="mobileno" placeholder="+250 xxx xxx xxx" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition" required>
              </div>
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">🎯 Inquiry Type</label>
                <select name="subject" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition" required>
                  <option value="">Select inquiry type</option>
                  <option value="Tour Packages">Tour Packages</option>
                  <option value="Hotel Booking">Hotel Booking</option>
                  <option value="Car Rental">Car Rental</option>
                  <option value="Custom Itinerary">Custom Itinerary</option>
                  <option value="Group Booking">Group Booking</option>
                  <option value="General Inquiry">General Inquiry</option>
                </select>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">📅 Preferred Travel Date</label>
                <input type="date" name="travel_date" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition">
              </div>
              <div>
                <label class="block text-sm font-bold text-gray-700 mb-2">👥 Number of Travelers</label>
                <select name="travelers" class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition">
                  <option value="">Select number</option>
                  <option value="1">1 Person</option>
                  <option value="2">2 People</option>
                  <option value="3-5">3-5 People</option>
                  <option value="6-10">6-10 People</option>
                  <option value="10+">10+ People</option>
                </select>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-bold text-gray-700 mb-2">💬 Message</label>
              <textarea name="description" rows="6" placeholder="Tell us about your dream Rwanda adventure..." class="w-full border-2 border-gray-200 rounded-2xl p-4 focus:border-primary-500 focus:outline-none transition resize-none" required></textarea>
            </div>
            
            <div class="text-center pt-4">
              <button type="submit" name="submit1" class="cta-button text-white px-8 py-4 rounded-2xl font-bold text-lg inline-flex items-center">
                <i class="fas fa-paper-plane mr-3"></i>Send Enquiry
              </button>
            </div>
          </form>
          
          <div class="mt-12 pt-8 border-t border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
              <div class="feature-card p-6 rounded-2xl">
                <i class="fas fa-clock text-primary-600 text-2xl mb-3"></i>
                <div class="font-bold text-gray-900">24 Hour Response</div>
                <div class="text-sm text-gray-600">Quick reply guaranteed</div>
              </div>
              <div class="feature-card p-6 rounded-2xl">
                <i class="fas fa-user-tie text-primary-600 text-2xl mb-3"></i>
                <div class="font-bold text-gray-900">Expert Guidance</div>
                <div class="text-sm text-gray-600">Professional advice</div>
              </div>
              <div class="feature-card p-6 rounded-2xl">
                <i class="fas fa-shield-check text-primary-600 text-2xl mb-3"></i>
                <div class="font-bold text-gray-900">Secure & Private</div>
                <div class="text-sm text-gray-600">Data protection</div>
              </div>
              <div class="feature-card p-6 rounded-2xl">
                <i class="fas fa-handshake text-primary-600 text-2xl mb-3"></i>
                <div class="font-bold text-gray-900">Personalized Service</div>
                <div class="text-sm text-gray-600">Tailored solutions</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Quick Actions -->
      <section class="mb-16 reveal">
        <div class="glass-card rounded-3xl shadow-2xl p-8 md:p-12">
          <div class="text-center mb-10">
            <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-4">
              <i class="fas fa-rocket mr-2"></i>Quick Actions
            </div>
            <h3 class="text-3xl font-black text-gray-900 mb-4">Need Immediate Assistance?</h3>
            <p class="text-gray-600 text-lg">Choose the fastest way to connect with our team</p>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <a href="https://wa.me/250788437263?text=Hi! I'm interested in Rwanda tours and would like more information." target="_blank" class="feature-card p-8 rounded-3xl text-center hover:scale-105 transition-transform duration-300">
              <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fab fa-whatsapp text-green-600 text-3xl"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-3">WhatsApp Chat</h4>
              <p class="text-gray-600 mb-4">Get instant responses to your questions</p>
              <div class="inline-flex items-center text-green-600 font-semibold">
                <span>Start Chat</span>
                <i class="fas fa-arrow-right ml-2"></i>
              </div>
            </a>
            
            <a href="tel:+250788437263" class="feature-card p-8 rounded-3xl text-center hover:scale-105 transition-transform duration-300">
              <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-phone text-blue-600 text-3xl"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-3">Call Now</h4>
              <p class="text-gray-600 mb-4">Speak directly with our travel experts</p>
              <div class="inline-flex items-center text-blue-600 font-semibold">
                <span>Call +250 788 437 263</span>
                <i class="fas fa-arrow-right ml-2"></i>
              </div>
            </a>
            
            <a href="mailto:info@rwandago.com?subject=Rwanda Tour Inquiry" class="feature-card p-8 rounded-3xl text-center hover:scale-105 transition-transform duration-300">
              <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-envelope text-purple-600 text-3xl"></i>
              </div>
              <h4 class="text-xl font-bold text-gray-900 mb-3">Email Us</h4>
              <p class="text-gray-600 mb-4">Send detailed inquiries and requests</p>
              <div class="inline-flex items-center text-purple-600 font-semibold">
                <span>Send Email</span>
                <i class="fas fa-arrow-right ml-2"></i>
              </div>
            </a>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section class="mb-16 reveal">
        <div class="glass-card rounded-3xl shadow-2xl p-8 md:p-12">
          <div class="text-center mb-10">
            <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-4">
              <i class="fas fa-question-circle mr-2"></i>FAQ
            </div>
            <h3 class="text-3xl font-black text-gray-900 mb-4">Frequently Asked Questions</h3>
            <p class="text-gray-600 text-lg">Quick answers to common questions</p>
          </div>
          
          <div class="space-y-6">
            <div class="feature-card p-6 rounded-2xl">
              <h4 class="text-lg font-bold text-gray-900 mb-3">🕐 What are your operating hours?</h4>
              <p class="text-gray-600">We're available 24/7 for emergencies. Regular office hours are Monday-Sunday, 8:00 AM - 8:00 PM (Rwanda time).</p>
            </div>
            
            <div class="feature-card p-6 rounded-2xl">
              <h4 class="text-lg font-bold text-gray-900 mb-3">💳 What payment methods do you accept?</h4>
              <p class="text-gray-600">We accept major credit cards, bank transfers, mobile money (MTN Mobile Money, Airtel Money), and cash payments.</p>
            </div>
            
            <div class="feature-card p-6 rounded-2xl">
              <h4 class="text-lg font-bold text-gray-900 mb-3">🌍 Do you offer international pickup services?</h4>
              <p class="text-gray-600">Yes! We provide airport pickup services from Kigali International Airport and can arrange transportation from neighboring countries.</p>
            </div>
            
            <div class="feature-card p-6 rounded-2xl">
              <h4 class="text-lg font-bold text-gray-900 mb-3">📋 Do I need a visa to visit Rwanda?</h4>
              <p class="text-gray-600">Most visitors can get a visa on arrival or apply online. We provide visa assistance and guidance for all our clients.</p>
            </div>
          </div>
        </div>
      </section>
      <?php } ?>

      <?php if($pagetype === 'privacy'){ ?>
        <div class="mt-8 glass-card rounded-2xl p-6 text-center reveal">
          <div class="info-badge inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold mb-3">
            <i class="fas fa-calendar-alt mr-2"></i>Last Updated
          </div>
          <div class="text-gray-600 font-medium"><?php echo date('F j, Y'); ?></div>
        </div>
      <?php } ?>
    </div>
  </main>
  
  <script>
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
  </script>

  <?php include('includes/footer.php'); ?>
  <?php include('includes/signup.php'); ?>
  <?php include('includes/signin.php'); ?>
  <?php include('includes/write-us.php'); ?>
</body>
</html>