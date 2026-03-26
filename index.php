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
  <title>RwandaGo & Safaris – Land of a Thousand Hills</title>
  <meta name="description" content="RwandaGo & Safaris - Discover Rwanda's destinations, hotels, car rentals and trusted partners. Plan your journey to the Land of a Thousand Hills."/>
  <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ccircle cx='50' cy='50' r='45' fill='%2322c55e'/%3E%3Cpath d='M30 40 L50 25 L70 40 L50 35 Z' fill='%23E2B04C'/%3E%3Ccircle cx='50' cy='55' r='12' fill='%23ffffff'/%3E%3Cpath d='M35 70 Q50 80 65 70' stroke='%23ffffff' stroke-width='2' fill='none'/%3E%3C/svg%3E">

  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary: {50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d'},
            dark: '#0A4A0A', accent: '#8DC242'
          },
          fontFamily: { sans: ['Inter','ui-sans-serif','system-ui'] },
          boxShadow: { card: '0 10px 30px rgba(0,0,0,.08)', float: '0 30px 90px rgba(0,0,0,.22)' },
          keyframes: {
            fadeIn: { '0%': { opacity:'0', transform:'translateY(22px)' }, '100%': { opacity:'1', transform:'none' } },
            floaty: { '0%,100%':{ transform:'translateY(-6px)' }, '50%':{ transform:'translateY(6px)' } },
            blob: {
              '0%':   { transform:'translate(0,0) scale(1)' },
              '33%':  { transform:'translate(20px,-10px) scale(1.05)' },
              '66%':  { transform:'translate(-15px,10px) scale(0.98)' },
              '100%': { transform:'translate(0,0) scale(1)' }
            }
          },
          animation: { 'fade-in':'fadeIn .7s ease both', 'floaty':'floaty 4s ease-in-out infinite', 'blob':'blob 12s ease-in-out infinite' }
        }
      }
    }
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    html{ scroll-behavior:smooth }
    body{ overflow-x:hidden; font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif; background: linear-gradient(135deg, #0a4a0a 0%, #166534 50%, #22c55e 100%); }
    
    .rwanda-pattern {
      background-image: 
        radial-gradient(circle at 25% 25%, rgba(226, 176, 76, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 75% 75%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
        linear-gradient(45deg, transparent 40%, rgba(226, 176, 76, 0.05) 50%, transparent 60%),
        linear-gradient(-45deg, transparent 40%, rgba(34, 197, 94, 0.05) 50%, transparent 60%);
    }
    
    .craft-pattern {
      background-image: 
        repeating-linear-gradient(45deg, rgba(226, 176, 76, 0.1) 0px, transparent 2px, transparent 10px, rgba(226, 176, 76, 0.1) 12px),
        repeating-linear-gradient(-45deg, rgba(34, 197, 94, 0.1) 0px, transparent 2px, transparent 10px, rgba(34, 197, 94, 0.1) 12px);
    }
    
    .neural-bg {
      background: radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                  radial-gradient(circle at 40% 80%, rgba(22, 163, 74, 0.1) 0%, transparent 50%);
    }
    
    .glass-card {
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), rgba(34, 197, 94, 0.1));
      backdrop-filter: blur(20px);
      border: 1px solid rgba(34, 197, 94, 0.3);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .hero-cta-secondary {
      background: rgba(255, 255, 255, 0.1) !important;
      backdrop-filter: blur(10px);
      color: white !important;
    }
    
    .glass-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15), 0 0 30px rgba(0, 255, 136, 0.2);
    }
    
    .smart-card {
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.2), rgba(34, 197, 94, 0.1));
      backdrop-filter: blur(25px);
      border: 1px solid rgba(34, 197, 94, 0.3);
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
      transform: translateY(-12px) scale(1.03);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2), 0 0 40px rgba(0, 255, 136, 0.3);
    }
    
    .reveal{opacity:0; transform:translateY(30px); transition:opacity .8s cubic-bezier(0.25, 0.46, 0.45, 0.94), transform .8s cubic-bezier(0.25, 0.46, 0.45, 0.94)}
    .reveal.active{opacity:1; transform:none}
    
    .reveal-left {
      opacity: 0;
      transform: translateX(-50px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .reveal-left.active {
      opacity: 1;
      transform: translateX(0);
    }
    
    .reveal-right {
      opacity: 0;
      transform: translateX(50px);
      transition: all 0.8s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    }
    
    .reveal-right.active {
      opacity: 1;
      transform: translateX(0);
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
    
    .reveal-rotate {
      opacity: 0;
      transform: rotate(-10deg) scale(0.9);
      transition: all 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .reveal-rotate.active {
      opacity: 1;
      transform: rotate(0deg) scale(1);
    }
    
    .slide-up{opacity:0; transform:translateY(50px); transition:all .9s cubic-bezier(0.25,0.46,0.45,0.94)}
    .slide-up.active{opacity:1; transform:none}
    .fade-in{opacity:0; transition:opacity 1s ease}
    .fade-in.active{opacity:1}
    .scale-in{opacity:0; transform:scale(0.9); transition:all .7s cubic-bezier(0.34, 1.56, 0.64, 1)}
    .scale-in.active{opacity:1; transform:scale(1)}
    
    .tilt{ transform-style:preserve-3d; transition: transform .3s ease }
    .tilt .tilt-child{ transform: translateZ(40px) }
    
    .magnetic{ transition: transform .3s cubic-bezier(0.25, 0.46, 0.45, 0.94) }
    .magnetic:hover { transform: translateY(-8px); }
    
    .floating-element {
      animation: float 6s ease-in-out infinite;
    }
    
    .glow-on-hover:hover {
      box-shadow: 0 0 30px rgba(0, 255, 136, 0.4), 0 0 60px rgba(0, 255, 136, 0.2);
      transition: box-shadow 0.3s ease;
    }
    
    .btn-revolutionary {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    .btn-revolutionary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.5s;
    }
    
    .btn-revolutionary:hover::before {
      left: 100%;
    }
    
    .btn-revolutionary:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 15px 35px rgba(34, 197, 94, 0.4);
    }
    
    .progress-bar{ position:fixed; top:0; left:0; height:4px; background:linear-gradient(90deg,#22c55e,#00ff88); width:0; z-index:60; box-shadow: 0 0 10px rgba(0, 255, 136, 0.5); }
    
    .hero-video {
      filter: brightness(0.7) contrast(1.1);
    }
    
    @media (max-width: 768px) {
      .hero-video {
        object-position: center;
      }
    }
    
    .morphing-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, rgba(34, 197, 94, 0.8), rgba(0, 255, 136, 0.6));
      animation: morph 8s ease-in-out infinite;
    }
    
    @keyframes morph {
      0%, 100% { border-radius: 60% 40% 30% 70%/60% 30% 70% 40%; }
      50% { border-radius: 30% 60% 70% 40%/50% 60% 30% 60%; }
    }
    
    .particle-system {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
    }
    
    .particle {
      position: absolute;
      width: 4px;
      height: 4px;
      background: rgba(0, 255, 136, 0.6);
      border-radius: 50%;
      animation: particle 4s linear infinite;
    }
    
    @keyframes particle {
      0% { transform: translateY(0px) rotate(0deg); opacity: 1; }
      100% { transform: translateY(-100px) rotate(180deg); opacity: 0; }
    }
    
    .nav-dot{ width:12px; height:12px; border-radius:50%; background:rgba(255,255,255,.4); border:none; cursor:pointer; transition:all .3s ease }
    .nav-dot.active{ background:#00ff88; transform:scale(1.3); box-shadow: 0 0 15px rgba(0, 255, 136, 0.6); }
    
    .loader{position:fixed; inset:0; background:#22c55e; z-index:9999; display:flex; align-items:center; justify-content:center; transition:opacity .5s ease}
    .loader.fade-out{opacity:0}
    .loader-content{text-align:center}
    .loader-logo{width:60px; height:60px; margin:0 auto 15px}
    .loader-spinner{width:50px; height:50px; border:3px solid rgba(255,255,255,0.3); border-top-color:#fff; border-radius:50%; animation:spin 1s linear infinite; margin:0 auto 15px}
    .loader-text{color:#fff; font-size:16px; font-weight:600}
    @keyframes spin{to{transform:rotate(360deg)}}
    
    .parallax{transform:translateY(0); transition:transform .1s ease-out}
    .floating{animation:float 6s ease-in-out infinite}
    @keyframes float{0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)}}
    
    .innovative-slider{perspective:1000px}
    .slider-track{position:relative; width:100%; height:100%; transform-style:preserve-3d}
    .slide-panel{position:absolute; inset:0; background-size:cover; background-position:center; border-radius:20px; opacity:0; transform:rotateY(90deg) scale(0.8); transition:all 1.2s cubic-bezier(0.25,0.46,0.45,0.94)}
    .slide-panel.active{opacity:1; transform:rotateY(0deg) scale(1)}
    .slide-indicators{position:absolute; bottom:20px; left:50%; transform:translateX(-50%); display:flex; gap:8px}
    .indicator{width:12px; height:12px; border-radius:50%; background:rgba(255,255,255,.4); cursor:pointer; transition:all .4s ease}
    .indicator.active{background:#00ff88; transform:scale(1.4); box-shadow:0 0 15px rgba(0, 255, 136, 0.6)}
    
    .hero-content {
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .stats-card {
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s ease;
    }
    
    .stats-card:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-5px);
    }
    
    .gradient-text {
      background: linear-gradient(135deg, #22c55e, #00ff88);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    
    .neon-glow {
      text-shadow: 0 0 10px rgba(0, 255, 136, 0.5), 0 0 20px rgba(0, 255, 136, 0.3), 0 0 30px rgba(0, 255, 136, 0.2);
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
    
    @media (max-width: 768px) {
      .smart-card:hover { transform: translateY(-6px) scale(1.01); }
    }
    

  </style>
</head>
<body class="antialiased text-gray-800 bg-white">
  <div id="progress" class="progress-bar"></div>

<?php include('includes/header.php'); ?>

  <!-- HERO VIDEO SECTION -->
  <section class="relative w-full min-h-screen flex items-center justify-center overflow-hidden pt-20 md:pt-0">
    <video 
      autoplay 
      muted 
      loop 
      playsinline
      class="absolute inset-0 w-full h-full object-cover hero-video"
    >
      <source src="videos/back.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/50 to-black/30"></div>
    <div class="relative z-10 flex items-center justify-center w-full min-h-screen px-4 sm:px-6 lg:px-8 py-24">
      <div class="text-center text-white max-w-5xl mx-auto">
        <div class="reveal-scale">
          <div class="floating-element mb-4 md:mb-6">
            <span class="inline-flex items-center px-3 py-1.5 md:px-4 md:py-2 rounded-full bg-white/20 backdrop-blur-md border border-white/30 text-white text-xs sm:text-sm font-semibold">
              <i class="fas fa-star text-yellow-400 mr-1.5 md:mr-2"></i><span class="hidden sm:inline">Welcome to Rwanda - </span>Land of a Thousand Hills
            </span>
          </div>
          
          <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-black mb-4 md:mb-6 leading-tight">
            <span class="gradient-text neon-glow block">Discover</span>
            <span class="text-white block">Rwanda's</span>
            <span id="kinetic" class="gradient-text neon-glow block">Beauty</span>
          </h1>
          
          <p class="text-sm sm:text-base md:text-lg lg:text-xl text-white/90 mb-6 md:mb-8 max-w-4xl mx-auto leading-relaxed font-light px-2">
            Experience the magic of Africa's most beautiful destination. From majestic mountain gorillas to pristine lakes, 
            <span class="text-yellow-400 font-medium">your extraordinary journey starts here</span>.
          </p>
          
          <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center items-center">
            <a href="enquiry.php" class="btn-revolutionary magnetic inline-flex items-center px-6 py-3 md:px-8 md:py-4 text-white rounded-full font-bold text-sm md:text-base lg:text-lg glow-on-hover transform hover:scale-105 transition-all duration-300 w-full sm:w-auto">
              <i class="fa-solid fa-rocket mr-2 md:mr-3 text-base md:text-xl"></i>Start Your Adventure
            </a>
            <a href="#destinations" class="magnetic inline-flex items-center px-6 py-3 md:px-8 md:py-4 border-2 border-white text-white hover:bg-white/10 rounded-full font-bold transition text-sm md:text-base lg:text-lg backdrop-blur-sm w-full sm:w-auto">
              <i class="fa-solid fa-compass mr-2 md:mr-3"></i>Explore Destinations
            </a>
          </div>
          

        </div>
      </div>
    </div>








  </section>

  <!-- Manifesto / Long-form text -->
  <section class="py-14 bg-gradient-to-br from-green-50 to-emerald-100 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="grid md:grid-cols-3 gap-8 items-start">
        <div class="md:col-span-2 reveal">
          <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900">A Journey Through The Thousand Hills</h2>
          <p class="mt-4 text-gray-700 leading-relaxed text-[16px]">Rwanda is a place where the earth rises in waves. Hills roll into valleys, forests whisper ancient stories, and lakes mirror skies so vast you’ll lose count of the blues. It’s a land that moves at just the right pace—fast enough for discovery, gentle enough for wonder. Here, you travel to feel small and limitless at once. You travel to connect—with nature, with people, with yourself.</p>
          <p class="mt-3 text-gray-700 leading-relaxed">From the quiet awe of meeting mountain gorillas to the laughter shared over local dishes, every moment takes root. Every road is scenic, every stop a story. And when you leave, Rwanda doesn’t stay behind—it stays within.</p>
        </div>
        <div class="reveal">
          <div class="bg-primary-50 border border-primary-100 rounded-2xl p-5 h-full">
            <h3 class="text-lg font-bold text-primary-800">Why travelers return</h3>
            <ul class="mt-3 space-y-2 text-sm text-primary-900">
              <li class="flex"><i class="fa-solid fa-shield-halved text-primary-600 w-5"></i> Remarkable safety & hospitality</li>
              <li class="flex"><i class="fa-solid fa-road text-primary-600 w-5"></i> Short, scenic drives between highlights</li>
              <li class="flex"><i class="fa-solid fa-seedling text-primary-600 w-5"></i> Sustainable, community-led experiences</li>
              <li class="flex"><i class="fa-solid fa-heart text-primary-600 w-5"></i> Journeys that feel personal and profound</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Best of Rwanda -->
  <section class="py-14 bg-gradient-to-br from-emerald-50 to-green-100 craft-pattern">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal mb-12">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-star mr-2"></i> Best of Rwanda</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Best Adventures Await</h2>
        <p class="text-gray-600 mt-2">From misty mountains to pristine lakes, discover the best of Rwanda's remarkable destinations.</p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Remarkably Safe -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fa-solid fa-shield-heart text-sm"></i></div>
              <h3 class="font-bold text-gray-900">Remarkably Safe</h3>
            </div>
            <p class="text-sm text-gray-600">Consistently ranked among the safest destinations in Africa.</p>
          </div>
          <div class="p-4">
            <p class="text-xs text-gray-500 mb-2 text-center">Double-click images to view larger</p>
            <div class="grid grid-cols-2 gap-2">
              <img src="images/akagera/AKAGA.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Safe Rwanda" ondblclick="openModal(this)">
              <img src="images/akagera/Rhino-Rwanda-1-750x450.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Safe Wildlife" ondblclick="openModal(this)">
              <img src="images/akagera/wilderness-magashi-hero.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Safe Safari" ondblclick="openModal(this)">
              <img src="images/akagera/akagera-national-park-magashi-01.ee448fe1.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Safe Park" ondblclick="openModal(this)">
            </div>
          </div>
        </div>
        
        <!-- Easy to Get Around -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fa-solid fa-road text-sm"></i></div>
              <h3 class="font-bold text-gray-900">Easy to Get Around</h3>
            </div>
            <p class="text-sm text-gray-600">Short drives link lakes, volcanoes and vibrant neighborhoods.</p>
          </div>
          <div class="p-4">
            <p class="text-xs text-gray-500 mb-2 text-center">Double-click images to view larger</p>
            <div class="grid grid-cols-2 gap-2">
              <img src="images/gisenyi/feel-a-taste-tranquility.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Easy Access" ondblclick="openModal(this)">
              <img src="images/gisenyi/Gisenyi_beach_at_lac_kivu_,_Rwanda.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Beach Access" ondblclick="openModal(this)">
              <img src="images/gisenyi/Top-Luxury-Lodges-Hotels-in-Gisenyi-Rwanda-750x450.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Hotel Access" ondblclick="openModal(this)">
              <img src="images/gisenyi/img-2020-08-16-04-16-08-thumb+1--gisenyi-©sarah---as_330167114-showfront-542-366.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="City Access" ondblclick="openModal(this)">
            </div>
          </div>
        </div>
        
        <!-- Nature & Wildlife -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fa-solid fa-mountain-sun text-sm"></i></div>
              <h3 class="font-bold text-gray-900">Nature & Wildlife</h3>
            </div>
            <p class="text-sm text-gray-600">From gorillas to golden monkeys—wildlife encounters that move you.</p>
          </div>
          <div class="p-4">
            <p class="text-xs text-gray-500 mb-2 text-center">Double-click images to view larger</p>
            <div class="grid grid-cols-2 gap-2">
              <img src="images/gishwati/Visit-Rwanda-NH_OO_Activities_Canopy_Walk_2918_MASTER-700x467.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Canopy Walk" ondblclick="openModal(this)">
              <img src="images/gishwati/Visit-Rwanda-NH_OO_Activities_Chimpanzee_Trek_6853_MASTER-1920x1280.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Chimpanzee Trek" ondblclick="openModal(this)">
              <img src="images/gishwati/Gishawata-Mukura-National-Park-620x350.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="National Park" ondblclick="openModal(this)">
              <img src="images/gishwati/Size-of-Gishwati-Mukura-national-park.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Park Size" ondblclick="openModal(this)">
            </div>
          </div>
        </div>
        
        <!-- Warm Hospitality -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
          <div class="p-6 border-b border-gray-50">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-8 h-8 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fa-solid fa-mug-saucer text-sm"></i></div>
              <h3 class="font-bold text-gray-900">Warm Hospitality</h3>
            </div>
            <p class="text-sm text-gray-600">Eco-lodges, boutique hotels and modern resorts with heart.</p>
          </div>
          <div class="p-4">
            <p class="text-xs text-gray-500 mb-2 text-center">Double-click images to view larger</p>
            <div class="grid grid-cols-2 gap-2">
              <img src="images/ibirunga/bisate.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Luxury Lodge" ondblclick="openModal(this)">
              <img src="images/ibirunga/WhatsApp-Image-2025-08-31-at-14.15.35_77807d44.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Hospitality Lodge" ondblclick="openModal(this)">
              <img src="images/ibirunga/MAIN-ff688.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Main Lodge" ondblclick="openModal(this)">
              <img src="images/ibirunga/original_dimensions_banner-bisate-covid-01.jpg" class="w-full h-24 object-cover rounded-lg cursor-pointer hover:opacity-90 transition" alt="Banner Lodge" ondblclick="openModal(this)">
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Image Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 z-50 hidden flex items-center justify-center p-4" onclick="closeModal()">
      <div class="relative max-w-4xl max-h-full">
        <img id="modalImage" class="max-w-full max-h-full object-contain rounded-lg">
        <button onclick="closeModal()" class="absolute top-4 right-4 text-white bg-black bg-opacity-50 rounded-full w-10 h-10 flex items-center justify-center hover:bg-opacity-75">
          <i class="fas fa-times"></i>
        </button>
      </div>
    </div>
  </section>
  
  <script>
    function openModal(img) {
      document.getElementById('imageModal').classList.remove('hidden');
      document.getElementById('modalImage').src = img.src;
      document.getElementById('modalImage').alt = img.alt;
      document.body.style.overflow = 'hidden';
    }
    
    function closeModal() {
      document.getElementById('imageModal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    }
  </script>

  <!-- Destinations (dynamic) -->
  <section id="destinations" class="py-14 bg-gradient-to-br from-green-50 to-primary-50 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-location-dot mr-2"></i> Explore</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Popular Destinations</h2>
        <p class="text-gray-600 mt-2">Discover Rwanda’s most breathtaking destinations and curated travel experiences.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        <?php 
        $sql = "SELECT * FROM tbltourpackages ORDER BY Creationdate DESC LIMIT 6";
        $query = $dbh->prepare($sql); $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        if($query->rowCount() > 0) {
          foreach($results as $result) { 
            $packageImage = !empty($result->PackageImage) ? 'admin/pacakgeimages/'.htmlentities($result->PackageImage) : 'images/placeholder.svg';
            $packageName = htmlentities($result->PackageName);
            $packageLocation = htmlentities($result->PackageLocation);
            $packagePrice = htmlentities($result->PackagePrice);
            $packageId = htmlentities($result->PackageId);
        ?>
        <article class="smart-card rounded-3xl shadow-xl overflow-hidden magnetic glow-on-hover reveal-scale">
          <div class="relative h-64">
            <img src="<?php echo $packageImage; ?>" alt="<?php echo $packageName; ?>" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/20"></div>
            <div class="absolute top-4 right-4">
              <span class="bg-gradient-to-r from-primary-600 to-neon text-white px-4 py-2 rounded-full text-sm font-bold backdrop-blur-sm">
                <i class="fas fa-star mr-2"></i>Premium
              </span>
            </div>
            <div class="absolute bottom-4 left-4 right-4">
              <?php if($packageLocation){ ?>
              <div class="flex items-center text-white mb-2">
                <i class="fas fa-map-marker-alt mr-2 text-neon"></i>
                <span class="text-sm font-medium"><?php echo $packageLocation; ?></span>
              </div>
              <?php } ?>
              <div class="flex items-center text-white/80 text-xs">
                <i class="fas fa-star text-yellow-400 mr-1"></i>
                <span class="mr-3">4.9 (127 reviews)</span>
                <i class="fas fa-users mr-1"></i>
                <span>Max 12 people</span>
              </div>
            </div>
          </div>
          <div class="p-6">
            <h3 class="text-xl font-black text-gray-900 mb-3 tilt-child"><?php echo $packageName; ?></h3>
            <p class="text-gray-600 mb-4 text-sm leading-relaxed">Revolutionary Rwanda experience with expert guides and luxury accommodations.</p>
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-500">
                <i class="fas fa-clock mr-1"></i>Multi-day
              </div>
              <a href="package-details.php?pkgid=<?php echo $packageId; ?>" class="btn-revolutionary inline-flex items-center px-6 py-3 text-white rounded-full font-bold text-sm">
                Explore <i class="fa-solid fa-rocket ml-2"></i>
              </a>
            </div>
          </div>
        </article>
        <?php } } ?>
      </div>
      <div class="text-center mt-10 reveal"><a href="package-list.php" class="magnetic inline-flex items-center px-6 py-3 rounded-full bg-accent text-white hover:bg-primary-700 transition"><i class="fa-solid fa-list mr-2"></i> View all Packages</a></div>
    </div>
  </section>

  <!-- Experiences -->
  <section class="py-14 bg-gradient-to-br from-emerald-100 to-green-50 craft-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-compass mr-2"></i> Top Experiences</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Find your perfect adventure</h2>
        <p class="text-gray-600 mt-2">Short getaways or extended journeys—choose what moves you.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden tilt reveal">
          <img src="images/Akagera.jpg" class="w-full h-40 object-cover" alt="Wildlife"/>
          <div class="p-4"><h3 class="font-semibold">Wildlife & Parks</h3><p class="text-sm text-gray-600 mt-1">Gorillas, golden monkeys, birds—safaris beyond the ordinary.</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden tilt reveal">
          <img src="images/landscape.jpg" class="w-full h-40 object-cover" alt="Scenic"/>
          <div class="p-4"><h3 class="font-semibold">Scenic Road Trips</h3><p class="text-sm text-gray-600 mt-1">Roll through hillscapes between lakes and volcanoes.</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden tilt reveal">
          <img src="images/culture.jpg" class="w-full h-40 object-cover" alt="Culture"/>
          <div class="p-4"><h3 class="font-semibold">Culture & Food</h3><p class="text-sm text-gray-600 mt-1">Savor local flavors and connect with inspiring communities.</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card overflow-hidden tilt reveal">
          <img src="images/relax.jpg" class="w-full h-40 object-cover" alt="Relax"/>
          <div class="p-4"><h3 class="font-semibold">Relax & Reconnect</h3><p class="text-sm text-gray-600 mt-1">Lakeside stays and eco-lodges close to nature.</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Hotels (dynamic) -->
  <section class="py-14 bg-gradient-to-br from-primary-50 to-green-100 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-bed mr-2"></i> Stay</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Featured Hotels & Lodges</h2>
        <p class="text-gray-600 mt-2">Handpicked stays for comfort, character and great locations.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        <?php 
        $sql = "SELECT h.*, (SELECT MediaPath FROM tblhotelmedia WHERE HotelId = h.id ORDER BY DisplayOrder LIMIT 1) as MediaPath FROM tblhotels h ORDER BY h.CreationDate DESC LIMIT 6";
        $query = $dbh->prepare($sql); $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        if($query->rowCount() > 0) {
          foreach($results as $result) { 
            $hotelImage = !empty($result->MediaPath) ? 'admin/hotelimages/'.htmlentities($result->MediaPath) : 'images/placeholder.svg';
            $hotelName = htmlentities($result->HotelName);
            $hotelLocation = htmlentities($result->HotelLocation);
            $hotelPrice = htmlentities($result->HotelPricePerNight);
            $hotelId = htmlentities($result->id);
        ?>
        <article class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden tilt reveal">
          <div class="relative h-56">
            <img src="<?php echo $hotelImage; ?>" alt="<?php echo $hotelName; ?>" class="w-full h-full object-cover">
            <div class="absolute top-4 right-4"><span class="inline-flex items-center px-3 py-1 text-xs font-semibold text-white bg-primary-600 rounded-full">Premium</span></div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 tilt-child"><?php echo $hotelName; ?></h3>
            <p class="text-sm text-gray-600 mt-0.5"><i class="fa-solid fa-location-dot mr-1 text-accent"></i><?php echo $hotelLocation; ?></p>
            <div class="mt-3 flex items-center justify-between">
              <div class="text-sm text-gray-600 flex gap-2"><span class="inline-flex items-center"><i class="fa fa-wifi mr-1"></i>Wifi</span><span class="inline-flex items-center"><i class="fa fa-utensils mr-1"></i>Dining</span></div>
              <a href="hotel-details.php?hotelid=<?php echo $hotelId; ?>" class="magnetic inline-flex items-center px-4 py-2 rounded-full bg-primary-600 text-white hover:bg-primary-700 transition"><i class="fa-solid fa-arrow-right mr-2"></i> View Details</a>
            </div>
          </div>
        </article>
        <?php } } ?>
      </div>
      <div class="text-center mt-10 reveal"><a href="hotel-list.php" class="magnetic inline-flex items-center px-6 py-3 rounded-full bg-accent text-white hover:bg-primary-700 transition"><i class="fa-solid fa-bed mr-2"></i> View all Hotels</a></div>
    </div>
  </section>

  <!-- Discover Rwanda Culture -->
  <section class="py-16 bg-gradient-to-br from-amber-50 to-orange-50 overflow-hidden">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto slide-up">
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold text-amber-800 bg-amber-100"><i class="fa-solid fa-heart mr-2"></i> Discover Rwanda</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-4">Best Cultural Heritage</h2>
        <p class="text-gray-700 mt-3 text-lg">Experience the best of Rwanda through vibrant traditions, warm hospitality, and breathtaking landscapes.</p>
      </div>
      <div class="mt-12 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="innovative-slider relative h-96 rounded-3xl overflow-hidden scale-in">
          <div class="slider-track">
            <div class="slide-panel active" style="background-image: url('images/kings museum.jpg')"></div>
            <div class="slide-panel" style="background-image: url('images/RWANDA-MUSEUMS-2-scaled.jpg')"></div>
            <div class="slide-panel" style="background-image: url('images/palace.jpg')"></div>
          </div>
          <div class="slide-indicators">
            <span class="indicator active"></span>
            <span class="indicator"></span>
            <span class="indicator"></span>
          </div>
        </div>
        <div class="fade-in">
          <div class="space-y-6">
            <div class="flex items-start gap-4 floating">
              <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-music text-amber-600 text-xl"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Traditional Arts & Crafts</h3>
                <p class="text-gray-600">Discover intricate basket weaving, pottery, and wood carving passed down through generations.</p>
              </div>
            </div>
            <div class="flex items-start gap-4 floating" style="animation-delay: 0.2s">
              <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-crown text-amber-600 text-xl"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Royal Heritage</h3>
                <p class="text-gray-600">Visit ancient palaces and learn about Rwanda's fascinating monarchy and cultural traditions.</p>
              </div>
            </div>
            <div class="flex items-start gap-4 floating" style="animation-delay: 0.4s">
              <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-users text-amber-600 text-xl"></i>
              </div>
              <div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Community Experiences</h3>
                <p class="text-gray-600">Connect with local communities and participate in authentic cultural ceremonies and festivals.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Rwanda -->
  <section class="py-16 bg-gradient-to-br from-green-50 to-emerald-100 relative overflow-hidden craft-pattern">
    <div class="absolute inset-0 opacity-10">
      <div class="absolute top-10 left-10 w-32 h-32 bg-gradient-to-br from-primary-300 to-emerald-300 rounded-full"></div>
      <div class="absolute bottom-20 right-20 w-24 h-24 bg-gradient-to-br from-accent/30 to-primary-300/30 rounded-full"></div>
      <div class="absolute top-1/2 right-10 w-16 h-16 bg-gradient-to-br from-yellow-300/20 to-amber-300/20 rounded-full"></div>
    </div>
    <div class="max-w-6xl mx-auto px-5 md:px-8 relative">
      <div class="text-center max-w-4xl mx-auto slide-up">
        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-star mr-2"></i> Why Rwanda</span>
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-4">Safe, Scenic and Seamlessly Connected</h2>
        <p class="text-gray-700 mt-3 text-lg">Modern roads and welcoming communities make Rwanda a joy to explore. Find your rhythm across national parks, cities and lakes.</p>
      </div>
      <div class="mt-12 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="group scale-in" style="animation-delay: 0.1s">
          <div class="relative h-64 rounded-2xl overflow-hidden mb-4">
            <img src="images/highlight-2.jpg" alt="Mountain Gorillas" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold text-lg">Mountain Gorillas</h3>
              <p class="text-sm opacity-90">Once-in-a-lifetime encounters</p>
            </div>
          </div>
        </div>
        <div class="group scale-in" style="animation-delay: 0.2s">
          <div class="relative h-64 rounded-2xl overflow-hidden mb-4">
            <img src="images/lake-kivu.jpg" alt="Lake Kivu" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold text-lg">Lake Kivu</h3>
              <p class="text-sm opacity-90">Serene lakeside paradise</p>
            </div>
          </div>
        </div>
        <div class="group scale-in" style="animation-delay: 0.3s">
          <div class="relative h-64 rounded-2xl overflow-hidden mb-4">
            <img src="images/canopy.jpg" alt="Canopy Walk" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold text-lg">Canopy Walk</h3>
              <p class="text-sm opacity-90">Treetop adventures</p>
            </div>
          </div>
        </div>
        <div class="group scale-in" style="animation-delay: 0.4s">
          <div class="relative h-64 rounded-2xl overflow-hidden mb-4">
            <img src="images/kigali.webp" alt="Modern Kigali" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold text-lg">Modern Kigali</h3>
              <p class="text-sm opacity-90">Africa's cleanest city</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Cars (dynamic) -->
  <section class="py-14 bg-gradient-to-br from-emerald-50 to-green-100 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-car-side mr-2"></i> Explore</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Premium Car Rentals</h2>
        <p class="text-gray-600 mt-2">Travel at your own pace with reliable vehicles and flexible plans.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        <?php 
        $sql = "SELECT c.*, (SELECT MediaPath FROM tblcarrentalmedia WHERE CarId = c.id ORDER BY DisplayOrder LIMIT 1) as MediaPath FROM tblcarrental c ORDER BY c.CreationDate DESC LIMIT 6";
        $query = $dbh->prepare($sql); $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);
        if($query->rowCount() > 0) {
          foreach($results as $result) { 
            $carImage = !empty($result->MediaPath) ? 'admin/carimages/'.htmlentities($result->MediaPath) : 'images/placeholder.svg';
            $carName = htmlentities($result->CarName);
            $carType = htmlentities($result->CarType);
            $carSeats = htmlentities($result->SeatingCapacity);
            $carPrice = htmlentities($result->CarPricePerDay);
            $carId = htmlentities($result->id);
        ?>
        <article class="bg-white rounded-2xl shadow-card border border-gray-100 overflow-hidden tilt reveal">
          <div class="relative h-56">
            <img src="<?php echo $carImage; ?>" alt="<?php echo $carName; ?>" class="w-full h-full object-cover">
            <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black/70 to-transparent"><span class="inline-flex items-center px-3 py-1 text-xs font-semibold text-white bg-accent rounded-full"><?php echo $carType; ?></span></div>
          </div>
          <div class="p-5">
            <h3 class="text-lg font-bold text-gray-900 tilt-child"><?php echo $carName; ?></h3>
            <div class="flex items-center text-gray-600 mt-1">
              <span class="inline-flex items-center mr-4"><i class="fa-solid fa-users text-accent mr-1"></i><?php echo $carSeats; ?> seats</span>
              <span class="inline-flex items-center"><i class="fa-solid fa-car text-accent mr-1"></i><?php echo $carType; ?></span>
            </div>
            <div class="mt-3 flex justify-end"><a href="car-details.php?carid=<?php echo $carId; ?>" class="magnetic inline-flex items-center px-4 py-2 rounded-full bg-primary-600 text-white hover:bg-primary-700 transition"><i class="fa-solid fa-arrow-right mr-2"></i> View Details</a></div>
          </div>
        </article>
        <?php } } ?>
      </div>
      <div class="text-center mt-10 reveal"><a href="car-list.php" class="magnetic inline-flex items-center px-6 py-3 rounded-full bg-accent text-white hover:bg-primary-700 transition"><i class="fa-solid fa-car-side mr-2"></i> View all Vehicles</a></div>
    </div>
  </section>

  <!-- Testimonials -->
  <section class="py-14 bg-gradient-to-br from-primary-50 to-emerald-50 craft-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-quote-left mr-2"></i> Reviews</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Stories from the road</h2>
        <p class="text-gray-600 mt-2">Every journey leaves a mark.</p>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <figure class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 tilt reveal"><blockquote class="text-gray-700">“From Kigali's warmth to the mist of Volcanoes NP, everything felt seamless and magical.”</blockquote><figcaption class="mt-3 text-sm text-gray-600">— Aisha, Kenya</figcaption></figure>
        <figure class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 tilt reveal"><blockquote class="text-gray-700">“We saw gorillas up close, then unwound by Lake Kivu. Rwanda is an absolute gem.”</blockquote><figcaption class="mt-3 text-sm text-gray-600">— Marco, Italy</figcaption></figure>
        <figure class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 tilt reveal"><blockquote class="text-gray-700">“Safe roads, friendly people and diverse experiences. Perfect for families.”</blockquote><figcaption class="mt-3 text-sm text-gray-600">— Nandi, South Africa</figcaption></figure>
      </div>
    </div>
  </section>



  <!-- Rwanda Culture & Heritage -->
  <section class="py-14 bg-gradient-to-br from-emerald-50 to-green-100 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-heart mr-2"></i> Culture</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Rich Heritage & Warm Hearts</h2>
        <p class="text-gray-600 mt-2">Experience the vibrant culture, traditional dances, and warm hospitality that make Rwanda truly special.</p>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mt-12 items-center">
        <div class="reveal">
          <div class="grid grid-cols-2 gap-4">
            <img src="images/highlight-3.jpg" class="w-full h-48 object-cover rounded-2xl" alt="Traditional Dance">
            <img src="images/highlight-4.jpg" class="w-full h-48 object-cover rounded-2xl mt-8" alt="Cultural Heritage">
          </div>
        </div>
        <div class="reveal">
          <h3 class="text-2xl font-bold text-gray-900 mb-4">Discover Authentic Rwanda</h3>
          <div class="space-y-4">
            <div class="flex items-start gap-3">
              <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-music text-primary-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Traditional Music & Dance</h4>
                <p class="text-gray-600 text-sm">Experience the rhythmic beats of Intore dancers and traditional drumming ceremonies.</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-crown text-primary-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Royal Heritage</h4>
                <p class="text-gray-600 text-sm">Visit the King's Palace Museum and learn about Rwanda's fascinating royal history.</p>
              </div>
            </div>
            <div class="flex items-start gap-3">
              <div class="w-8 h-8 rounded-full bg-primary-100 flex items-center justify-center flex-shrink-0 mt-1">
                <i class="fa-solid fa-utensils text-primary-600 text-sm"></i>
              </div>
              <div>
                <h4 class="font-semibold text-gray-900">Local Cuisine</h4>
                <p class="text-gray-600 text-sm">Savor traditional dishes like Ugali, Ibirayi, and fresh Rwandan coffee.</p>
              </div>
            </div>
          </div>
          <a href="package-list.php" class="inline-flex items-center mt-6 px-4 py-2 md:px-6 md:py-3 bg-primary-600 text-white rounded-full hover:bg-primary-700 transition text-sm md:text-base">
            <i class="fa-solid fa-compass mr-1 md:mr-2"></i> <span class="hidden sm:inline">Explore </span>Tours
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Adventure Activities -->
  <section class="py-14 bg-gradient-to-br from-green-100 to-emerald-50 craft-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-mountain mr-2"></i> Adventure</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Thrilling Adventures Await</h2>
        <p class="text-gray-600 mt-2">From mountain hiking to canopy walks, Rwanda offers adventures for every thrill-seeker.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">
        <div class="bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 tilt reveal">
          <div class="relative h-48">
            <img src="images/kalisimbi.jpg" class="w-full h-full object-cover" alt="Mountain Hiking">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold">Mountain Hiking</h3>
              <p class="text-sm opacity-90">Karisimbi & Bisoke</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 tilt reveal">
          <div class="relative h-48">
            <img src="images/nyungwe.jpg" class="w-full h-full object-cover" alt="Canopy Walk">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold">Canopy Walk</h3>
              <p class="text-sm opacity-90">Nyungwe Forest</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 tilt reveal">
          <div class="relative h-48">
            <img src="images/Kivu.jpg" class="w-full h-full object-cover" alt="Water Sports">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold">Water Sports</h3>
              <p class="text-sm opacity-90">Lake Kivu</p>
            </div>
          </div>
        </div>
        <div class="bg-white rounded-2xl overflow-hidden shadow-card border border-gray-100 tilt reveal">
          <div class="relative h-48">
            <img src="images/Musanze Caves – Underground Wonders.jpg" class="w-full h-full object-cover" alt="Cave Exploration">
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-4 left-4 text-white">
              <h3 class="font-bold">Cave Exploration</h3>
              <p class="text-sm opacity-90">Musanze Caves</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Travel Planning Guide -->
  <section class="py-14 bg-gradient-to-br from-primary-50 to-emerald-100 rwanda-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="text-center max-w-3xl mx-auto reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-map mr-2"></i> Planning</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3">Best Time to Visit Rwanda</h2>
        <p class="text-gray-600 mt-2">Everything you need to know for the best Rwanda experience.</p>
      </div>
      <div class="grid grid-cols-1 gap-8 mt-12 max-w-2xl mx-auto">
        <div class="text-center reveal">
          <div class="w-16 h-16 bg-primary-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fa-solid fa-calendar-days text-primary-600 text-2xl"></i>
          </div>
          <h3 class="text-xl font-bold text-gray-900 mb-3">Best Time to Visit</h3>
          <p class="text-gray-600 mb-4">Rwanda enjoys a pleasant climate year-round. The dry seasons are ideal for gorilla trekking and hiking.</p>
          <div class="bg-gray-50 rounded-lg p-4">
            <div class="text-sm text-gray-600">
              <div class="flex justify-between mb-2"><span>Best Season:</span><span class="font-semibold">Jun-Sep, Dec-Feb</span></div>
              <div class="flex justify-between"><span>Green Season:</span><span class="font-semibold">Mar-May, Oct-Nov</span></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Safety & Sustainability -->
  <section class="py-14 bg-gradient-to-br from-primary-100 to-emerald-50 craft-pattern">
    <div class="max-w-6xl mx-auto px-5 md:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="reveal">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-white"><i class="fa-solid fa-shield-heart mr-2"></i> Safety First</span>
          <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-3 mb-6">Safe, Clean & Sustainable</h2>
          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-shield-halved text-green-600 text-xl"></i>
              </div>
              <div>
                <h3 class="font-bold text-gray-900 mb-2">Safest in Africa</h3>
                <p class="text-gray-600">Rwanda consistently ranks as one of the safest countries in Africa, with low crime rates and excellent security.</p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-leaf text-blue-600 text-xl"></i>
              </div>
              <div>
                <h3 class="font-bold text-gray-900 mb-2">Eco-Friendly Tourism</h3>
                <p class="text-gray-600">Leading conservation efforts with sustainable tourism practices that protect wildlife and support communities.</p>
              </div>
            </div>
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0">
                <i class="fa-solid fa-broom text-purple-600 text-xl"></i>
              </div>
              <div>
                <h3 class="font-bold text-gray-900 mb-2">Cleanest Country</h3>
                <p class="text-gray-600">Known as the cleanest country in Africa, with monthly community cleaning days and plastic bag bans.</p>
              </div>
            </div>
          </div>
        </div>
        <div class="reveal">
          <div class="relative">
            <img src="images/grand.webp" class="w-full h-96 object-cover rounded-2xl" alt="Clean Modern Rwanda">
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent rounded-2xl"></div>
            <div class="absolute bottom-6 left-6 text-white">
              <h4 class="text-xl font-bold mb-2">Kigali - Clean & Modern</h4>
              <p class="text-sm opacity-90">Experience Africa's cleanest and most organized capital city</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-16 md:py-20 bg-gradient-to-r from-primary-600 to-accent">
    <div class="max-w-6xl mx-auto px-5 md:px-8 text-center text-white reveal">
      <h2 class="text-3xl md:text-4xl font-extrabold">Ready to Explore Rwanda?</h2>
      <p class="text-lg md:text-xl text-white/90 mt-2 max-w-2xl mx-auto">Start planning your unforgettable journey to the Land of a Thousand Hills today.</p>
      <div class="flex flex-col sm:flex-row gap-4 justify-center mt-6">
        <a href="enquiry.php" class="magnetic inline-flex items-center px-4 py-2 md:px-8 md:py-3 bg-white text-primary-700 hover:bg-gray-100 rounded-full font-bold transition text-sm md:text-base"><i class="fa-solid fa-paper-plane mr-1 md:mr-2"></i> <span class="hidden sm:inline">Contact </span>Us</a>
        <a href="package-list.php" class="magnetic inline-flex items-center px-4 py-2 md:px-8 md:py-3 border-2 border-white text-white hover:bg-white/10 rounded-full font-bold transition text-sm md:text-base"><i class="fa-solid fa-list-ul mr-1 md:mr-2"></i> <span class="hidden sm:inline">View </span>Packages</a>
      </div>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <a href="feedback.php" style="position:fixed;bottom:30px;right:30px;width:60px;height:60px;background:#22c55e;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(34,197,94,0.4);z-index:1000;animation:float 3s ease-in-out infinite"><i class="fas fa-comment-dots" style="color:#fff;font-size:24px"></i></a>
  <a id="backToTop" href="#" class="hidden fixed right-4 bottom-24 w-11 h-11 rounded-full bg-primary-600 hover:bg-primary-700 text-white items-center justify-center shadow-card" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></a>
  <div id="whatsappBubble" class="fixed right-6 top-20 z-40 whatsapp-bubble">
    <a href="https://wa.me/250781697097?text=Hello%20RwandaGo%20%26%20Safaris!%20%F0%9F%87%B7%F0%9F%87%BC%0A%0AI'm%20interested%20in%20exploring%20Rwanda's%20beautiful%20destinations.%20Could%20you%20please%20help%20me%20with%3A%0A%0A%E2%9C%85%20Tour%20packages%20and%20pricing%0A%E2%9C%85%20Hotel%20accommodations%0A%E2%9C%85%20Car%20rental%20options%0A%E2%9C%85%20Custom%20itinerary%20planning%0A%0AThank%20you!" target="_blank" class="bubble-link">
      <div class="bubble-container">
        <div class="bubble-main"></div>
        <div class="bubble-small bubble-1"></div>
        <div class="bubble-small bubble-2"></div>
        <div class="bubble-small bubble-3"></div>
        <i class="fab fa-whatsapp bubble-icon"></i>
      </div>
    </a>
  </div>
  
  <style>
    .whatsapp-bubble {
      animation: bubbleAppear 30s ease-in-out infinite;
      animation-delay: 2s;
    }
    
    .bubble-link {
      display: block;
      position: relative;
    }
    
    .bubble-container {
      position: relative;
      width: 60px;
      height: 60px;
      transform-style: preserve-3d;
    }
    
    .bubble-main {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
      border-radius: 50%;
      position: absolute;
      box-shadow: 0 8px 32px rgba(37, 211, 102, 0.4), inset 0 2px 8px rgba(255,255,255,0.3);
      animation: float3D 3s ease-in-out infinite, pulse3D 2s ease-in-out infinite alternate;
      transform: translateZ(0);
    }
    
    .bubble-small {
      position: absolute;
      background: rgba(37, 211, 102, 0.6);
      border-radius: 50%;
      box-shadow: 0 4px 16px rgba(37, 211, 102, 0.3), inset 0 1px 4px rgba(255,255,255,0.4);
    }
    
    .bubble-1 {
      width: 12px;
      height: 12px;
      top: -8px;
      right: 8px;
      animation: bubbleFloat1 4s ease-in-out infinite;
      transform: translateZ(10px);
    }
    
    .bubble-2 {
      width: 8px;
      height: 8px;
      top: 5px;
      right: -6px;
      animation: bubbleFloat2 3.5s ease-in-out infinite 0.5s;
      transform: translateZ(15px);
    }
    
    .bubble-3 {
      width: 6px;
      height: 6px;
      bottom: -4px;
      left: -3px;
      animation: bubbleFloat3 4.2s ease-in-out infinite 1s;
      transform: translateZ(8px);
    }
    
    .bubble-icon {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) translateZ(20px);
      font-size: 28px;
      color: white;
      text-shadow: 0 2px 8px rgba(0,0,0,0.3);
      animation: iconBounce 2s ease-in-out infinite;
    }
    
    @keyframes bubbleAppear {
      0%, 85% { opacity: 0; transform: translateY(100px) scale(0) rotateY(180deg); }
      5% { opacity: 1; transform: translateY(0) scale(1.2) rotateY(0deg); }
      8% { transform: translateY(-10px) scale(1) rotateY(0deg); }
      12%, 80% { opacity: 1; transform: translateY(0) scale(1) rotateY(0deg); }
      82% { transform: translateY(-5px) scale(1.1) rotateY(0deg); }
      100% { opacity: 0; transform: translateY(-50px) scale(0.8) rotateY(-90deg); }
    }
    
    @keyframes float3D {
      0%, 100% { transform: translateY(0px) rotateX(0deg) rotateY(0deg) translateZ(0px); }
      25% { transform: translateY(-8px) rotateX(5deg) rotateY(5deg) translateZ(5px); }
      50% { transform: translateY(-12px) rotateX(0deg) rotateY(10deg) translateZ(8px); }
      75% { transform: translateY(-8px) rotateX(-5deg) rotateY(5deg) translateZ(5px); }
    }
    
    @keyframes pulse3D {
      0% { box-shadow: 0 8px 32px rgba(37, 211, 102, 0.4), inset 0 2px 8px rgba(255,255,255,0.3); }
      100% { box-shadow: 0 12px 48px rgba(37, 211, 102, 0.6), inset 0 3px 12px rgba(255,255,255,0.5); }
    }
    
    @keyframes bubbleFloat1 {
      0%, 100% { transform: translateY(0px) translateX(0px) translateZ(10px) scale(1); }
      33% { transform: translateY(-15px) translateX(5px) translateZ(15px) scale(1.2); }
      66% { transform: translateY(-8px) translateX(-3px) translateZ(12px) scale(0.9); }
    }
    
    @keyframes bubbleFloat2 {
      0%, 100% { transform: translateY(0px) translateX(0px) translateZ(15px) scale(1); }
      50% { transform: translateY(-20px) translateX(-8px) translateZ(20px) scale(1.3); }
    }
    
    @keyframes bubbleFloat3 {
      0%, 100% { transform: translateY(0px) translateX(0px) translateZ(8px) scale(1); }
      40% { transform: translateY(-12px) translateX(6px) translateZ(12px) scale(1.1); }
      80% { transform: translateY(-6px) translateX(-2px) translateZ(10px) scale(0.8); }
    }
    
    @keyframes iconBounce {
      0%, 100% { transform: translate(-50%, -50%) translateZ(20px) scale(1); }
      50% { transform: translate(-50%, -50%) translateZ(25px) scale(1.1); }
    }
    
    .bubble-container:hover {
      transform: scale(1.1) rotateY(10deg);
      transition: transform 0.3s ease;
    }
    
    .bubble-container:hover .bubble-main {
      box-shadow: 0 12px 48px rgba(37, 211, 102, 0.6), inset 0 3px 12px rgba(255,255,255,0.5);
    }
  </style>

  <script>
    // Loader with cinematic fade
    window.addEventListener('load', function() {
      const loader = document.getElementById('loader');
      if(loader) {
        setTimeout(() => {
          loader.classList.add('fade-out');
          setTimeout(() => {
            loader.style.display = 'none';
            document.body.style.overflow = 'auto';
          }, 1000);
        }, 2500);
      } else {
        document.body.style.overflow = 'auto';
      }
    });

    // Video autoplay fallback
    const heroVideo = document.querySelector('video');
    if (heroVideo) {
      heroVideo.addEventListener('loadeddata', () => {
        heroVideo.play().catch(e => console.log('Video autoplay failed:', e));
      });
    }

    // Innovative 3D Slider
    let currentPanel = 0;
    const panels = document.querySelectorAll('.slide-panel');
    const indicators = document.querySelectorAll('.indicator');
    
    function showPanel(n) {
      if (panels.length > 0) {
        panels[currentPanel].classList.remove('active');
        if (indicators[currentPanel]) indicators[currentPanel].classList.remove('active');
        currentPanel = (n + panels.length) % panels.length;
        panels[currentPanel].classList.add('active');
        if (indicators[currentPanel]) indicators[currentPanel].classList.add('active');
      }
    }
    
    indicators.forEach((indicator, i) => {
      indicator.addEventListener('click', () => showPanel(i));
    });
    
    setInterval(() => showPanel(currentPanel + 1), 4000);

    // Parallax Effect
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      document.querySelectorAll('.parallax').forEach(el => {
        const rate = scrolled * -0.5;
        el.style.transform = `translateY(${rate}px)`;
      });
    });

    // Scroll progress
    const progress = document.getElementById('progress');
    window.addEventListener('scroll',()=>{ const h=document.documentElement; const sc=h.scrollTop||document.body.scrollTop; const d=h.scrollHeight-h.clientHeight; const p=Math.min(100, (sc/d)*100); progress.style.width=p+'%'; });

    // Advanced scroll animations with staggered effects
    const animElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale, .reveal-rotate, .slide-up, .fade-in, .scale-in');
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
          setTimeout(() => {
            entry.target.classList.add('active');
          }, index * 100);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    animElements.forEach(el => io.observe(el));
    
    // Parallax scroll effects
    let ticking = false;
    function updateParallax() {
      const scrolled = window.pageYOffset;
      
      // Hero parallax
      const heroImages = document.querySelectorAll('.hero-slider .slide img');
      heroImages.forEach(img => {
        img.style.transform = `translateY(${scrolled * -0.3}px) scale(1.1)`;
      });
      
      // Floating elements
      document.querySelectorAll('.floating-element').forEach((el, index) => {
        const speed = 0.5 + (index * 0.1);
        el.style.transform = `translateY(${Math.sin(scrolled * 0.01 + index) * 10}px)`;
      });
      
      ticking = false;
    }
    
    function requestTick() {
      if (!ticking) {
        requestAnimationFrame(updateParallax);
        ticking = true;
      }
    }
    
    window.addEventListener('scroll', requestTick);
    
    // Create particle system
    function createParticles() {
      const hero = document.querySelector('.hero-slider');
      if (!hero) return;
      
      const particleSystem = document.createElement('div');
      particleSystem.className = 'particle-system';
      hero.appendChild(particleSystem);
      
      for (let i = 0; i < 20; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 4 + 's';
        particle.style.animationDuration = (Math.random() * 3 + 2) + 's';
        particleSystem.appendChild(particle);
      }
    }
    
    // Initialize particles
    createParticles();
    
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
    
    createScrollIndicator();

    // Counters
    const counters = document.querySelectorAll('[data-count]');
    const co = new IntersectionObserver((entries,obs)=>{ entries.forEach(en=>{
      if(en.isIntersecting){ const el=en.target; const end=parseInt(el.getAttribute('data-count'),10); let cur=0; const step=Math.ceil(end/60); const tick=()=>{ cur+=step; if(cur>end) cur=end; el.textContent=cur.toLocaleString(); if(cur<end) requestAnimationFrame(tick); }; tick(); obs.unobserve(el); }
    });},{threshold:.5});
    counters.forEach(c=>co.observe(c));

    // Enhanced kinetic headline with smooth transitions
    const words=['Wild','Magical','Epic','Untamed','Revolutionary'];
    let wIdx=0; const kinetic=document.getElementById('kinetic');
    
    function changeWord() {
      kinetic.style.opacity = '0';
      kinetic.style.transform = 'translateY(20px)';
      
      setTimeout(() => {
        wIdx=(wIdx+1)%words.length; 
        kinetic.textContent=words[wIdx];
        kinetic.style.opacity = '1';
        kinetic.style.transform = 'translateY(0)';
      }, 300);
    }
    
    setInterval(changeWord, 2500);
    
    // Add transition styles to kinetic element
    if (kinetic) {
      kinetic.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
    }

    // Enhanced 3D tilt effect
    function applyTilt(card){
      card.addEventListener('mousemove', (e)=>{
        const r=card.getBoundingClientRect(); 
        const x = e.clientX - r.left;
        const y = e.clientY - r.top;
        const centerX = r.width / 2;
        const centerY = r.height / 2;
        const rotateX = (y - centerY) / 8;
        const rotateY = (centerX - x) / 8;
        
        card.style.transform=`perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.02, 1.02, 1.02)`;
      });
      card.addEventListener('mouseleave',()=>{ 
        card.style.transform='perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)'; 
      });
    }
    document.querySelectorAll('.tilt, .smart-card').forEach(applyTilt);

    // Enhanced magnetic buttons with 3D effect
    document.querySelectorAll('.magnetic').forEach(btn=>{
      const strength=15;
      btn.addEventListener('mousemove',(e)=>{
        const r=btn.getBoundingClientRect();
        const x=e.clientX-r.left-r.width/2; 
        const y=e.clientY-r.top-r.height/2;
        
        btn.style.transform=`translate(${x/strength}px, ${y/strength}px) scale(1.05)`;
      });
      btn.addEventListener('mouseleave',()=>{ 
        btn.style.transform='translate(0,0) scale(1)'; 
      });
    });
    
    // Smart card hover effects
    document.querySelectorAll('.smart-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.zIndex = '10';
      });
      card.addEventListener('mouseleave', () => {
        card.style.zIndex = '1';
      });
    });

    // Enhanced smooth anchors with animation
    document.querySelectorAll('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const id = a.getAttribute('href');
        if (id.length > 1) {
          e.preventDefault();
          const target = document.querySelector(id);
          if (target) {
            target.style.transform = 'scale(1.02)';
            window.scrollTo({ top: target.offsetTop - 90, behavior: 'smooth' });
            setTimeout(() => {
              target.style.transform = 'scale(1)';
            }, 300);
          }
        }
      });
    });

    // Back to top with smooth animation
    const btt = document.getElementById('backToTop');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 600) {
        btt.classList.remove('hidden');
        btt.classList.add('flex');
        btt.style.transform = 'translateY(0) scale(1)';
      } else {
        btt.style.transform = 'translateY(20px) scale(0.8)';
        setTimeout(() => {
          btt.classList.add('hidden');
          btt.classList.remove('flex');
        }, 200);
      }
    });

    // AJAX-like smooth page transitions
    document.querySelectorAll('a[href^="/"], a[href^="."]').forEach(link => {
      link.addEventListener('click', function(e) {
        if (this.hostname === window.location.hostname) {
          document.body.style.opacity = '0.8';
          document.body.style.transform = 'translateY(10px)';
        }
      });
    });
    

  </script>
</body>
</html>



