<?php
session_start();
error_reporting(0);
include('includes/config.php');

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

function h($v){ return htmlentities((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Enquiry | Visit Rwanda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { primary:{50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d'}, accent:'#8DC242' }, boxShadow:{card:'0 10px 30px rgba(0,0,0,.08)', float:'0 25px 80px rgba(0,0,0,.15)' } } } };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style>
    body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
    .reveal{opacity:0;transform:translateY(16px);transition:all .6s ease}
    .reveal.active{opacity:1;transform:translateY(0)}
    .hover-card{transition:transform .25s ease, box-shadow .25s ease}
    .hover-card:hover{transform:translateY(-4px); box-shadow:0 25px 80px rgba(0,0,0,.15)}
    .input{width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:10px;outline:none}
    .input:focus{border-color:#16a34a; box-shadow:0 0 0 3px rgba(22,163,74,.18)}
  </style>
</head>
<body class="bg-white text-gray-800">
  <?php include('includes/header.php'); ?>

  <!-- Hero Banner -->
  <section class="relative w-full min-h-[300px] md:min-h-[420px] flex items-end overflow-hidden">
    <div class="absolute inset-0">
      <img src="images/landscape.jpg" alt="Rwanda Landscape" class="w-full h-full object-cover"/>
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
    </div>
    <div class="relative z-10 max-w-5xl mx-auto px-4 py-10 text-white">
      <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-white/20 backdrop-blur"><i class="fa-solid fa-paper-plane mr-2"></i> We’d love to hear from you</span>
      <h1 class="text-3xl md:text-5xl font-extrabold drop-shadow mt-3">Plan your journey to the Land of a Thousand Hills</h1>
      <p class="text-white/90 mt-2 max-w-2xl">Ask us anything about tours, hotels, and car rentals. Our local experts respond fast and tailor recommendations that fit your style.</p>
      <?php if(!empty($msg)){ echo '<div class="mt-4 inline-block px-3 py-2 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">'.h($msg).'</div>'; } ?>
      <?php if(!empty($error)){ echo '<div class="mt-4 inline-block px-3 py-2 rounded-lg bg-red-50 text-red-700 border border-red-200">'.h($error).'</div>'; } ?>
    </div>
  </section>

  <!-- Enquiry + Highlights -->
  <section class="py-12">
    <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Form -->
      <div class="lg:col-span-2 reveal">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 hover-card">
          <h2 class="text-xl font-bold text-gray-900">Send an enquiry</h2>
          <p class="text-gray-600 text-sm mt-1">Tell us what you’re looking for and we will get back to you within 24 hours.</p>
          <form name="enquiry" method="post" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1" for="fname">Full name</label>
              <input type="text" name="fname" id="fname" class="input" placeholder="Your name" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1" for="email">Email</label>
              <input type="email" name="email" id="email" class="input" placeholder="you@example.com" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1" for="mobileno">Mobile number</label>
              <input type="text" name="mobileno" id="mobileno" class="input" maxlength="15" placeholder="WhatsApp or phone" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1" for="subject">Subject</label>
              <input type="text" name="subject" id="subject" class="input" placeholder="Tour / Hotel / Car or general" required>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-semibold text-gray-700 mb-1" for="description">Description</label>
              <textarea name="description" id="description" rows="5" class="input" placeholder="Describe your plans, dates, interests or questions" required></textarea>
            </div>
            <div class="md:col-span-2 flex items-center justify-between">
              <p class="text-xs text-gray-500"><i class="fa-solid fa-shield-halved mr-1"></i> We respect your privacy. Your details are kept secure.</p>
              <button type="submit" name="submit1" class="inline-flex items-center px-6 py-2 rounded-full bg-primary-600 text-white font-semibold hover:bg-primary-700 transition"><i class="fa-solid fa-paper-plane mr-2"></i> Submit Enquiry</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Side content -->
      <aside class="space-y-6 reveal">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 hover-card">
          <h3 class="font-bold text-gray-900 mb-2">Why Rwanda</h3>
          <p class="text-sm text-gray-700">From misty volcanoes and serene lakes to vibrant cities and warm hospitality—Rwanda blends nature and culture in unforgettable ways.</p>
          <ul class="mt-3 text-sm text-gray-700 space-y-2">
            <li class="flex"><i class="fa-solid fa-mountain-sun text-primary-600 w-5"></i> Gorilla trekking & wildlife encounters</li>
            <li class="flex"><i class="fa-solid fa-water text-primary-600 w-5"></i> Lakeside escapes and scenic road trips</li>
            <li class="flex"><i class="fa-solid fa-people-group text-primary-600 w-5"></i> Rich culture, crafts and cuisine</li>
          </ul>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 hover-card">
          <h3 class="font-bold text-gray-900 mb-2">How we help</h3>
          <p class="text-sm text-gray-700">Our local experts curate the best routes, stays and experiences—tailored to your budget and interests.</p>
          <ol class="mt-3 text-sm text-gray-700 list-decimal ml-5 space-y-1">
            <li>Share your dates and interests</li>
            <li>Receive custom options and pricing</li>
            <li>Book with secure, transparent process</li>
          </ol>
        </div>
      </aside>
    </div>
  </section>

  <!-- Inspiration cards -->
  <section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4">
      <div class="text-center max-w-3xl mx-auto mb-8 reveal">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-compass mr-2"></i> Inspiration</span>
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mt-2">Feel the spirit of the Thousand Hills</h2>
        <p class="text-gray-600 mt-2">Be it a weekend escape or a grand adventure—Rwanda welcomes you with open arms and endless horizons.</p>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-card hover-card reveal">
          <div class="h-44 relative">
            <img src="images/gorillas.jpg" class="w-full h-full object-cover" alt="Gorilla trekking"/>
            <span class="absolute bottom-3 left-3 inline-flex items-center px-3 py-1 text-xs font-semibold bg-white/90 rounded-full"><i class="fa-solid fa-paw mr-2"></i> Gorilla Trekking</span>
          </div>
          <div class="p-5">
            <h3 class="font-semibold text-gray-900">Meet the gentle giants</h3>
            <p class="text-sm text-gray-700 mt-1">Walk lush rainforest trails and witness mountain gorillas in their serene, natural habitat.</p>
          </div>
        </article>
        <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-card hover-card reveal">
          <div class="h-44 relative">
            <img src="images/culture.jpg" class="w-full h-full object-cover" alt="Culture"/>
            <span class="absolute bottom-3 left-3 inline-flex items-center px-3 py-1 text-xs font-semibold bg-white/90 rounded-full"><i class="fa-solid fa-drum mr-2"></i> Culture & Rhythm</span>
          </div>
          <div class="p-5">
            <h3 class="font-semibold text-gray-900">Stories in every step</h3>
            <p class="text-sm text-gray-700 mt-1">Experience vibrant traditions through dance, art and heartfelt community encounters.</p>
          </div>
        </article>
        <article class="bg-white rounded-2xl overflow-hidden border border-gray-100 shadow-card hover-card reveal">
          <div class="h-44 relative">
            <img src="images/landscape.jpg" class="w-full h-full object-cover" alt="Landscape"/>
            <span class="absolute bottom-3 left-3 inline-flex items-center px-3 py-1 text-xs font-semibold bg-white/90 rounded-full"><i class="fa-solid fa-route mr-2"></i> Scenic Journeys</span>
          </div>
          <div class="p-5">
            <h3 class="font-semibold text-gray-900">Roads to wonder</h3>
            <p class="text-sm text-gray-700 mt-1">Drive between lakes and volcanoes—every turn revealing a new vista to cherish.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="py-14 bg-gradient-to-r from-primary-600 to-accent text-white">
    <div class="max-w-6xl mx-auto px-4 text-center reveal">
      <h2 class="text-2xl md:text-3xl font-extrabold">Ready to shape your adventure?</h2>
      <p class="mt-2 text-white/90 max-w-2xl mx-auto">Share your dreams—our team will turn them into thoughtful itineraries, trusted stays and seamless travel.</p>
      <a href="#" data-toggle="modal" data-target="#myModal4" class="mt-5 inline-flex items-center px-6 py-3 rounded-full bg-white text-primary-700 font-bold hover:bg-gray-100 transition"><i class="fa-solid fa-right-to-bracket mr-2"></i> Sign in to speed up responses</a>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>
  <?php include('includes/signup.php'); ?>
  <?php include('includes/signin.php'); ?>
  <?php include('includes/write-us.php'); ?>

  <script>
    const els = document.querySelectorAll('.reveal');
    const obs = new IntersectionObserver((entries,o)=>{entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('active'); o.unobserve(e.target);} });},{threshold:0.15});
    els.forEach(el=>obs.observe(el));
  </script>
</body>
</html>