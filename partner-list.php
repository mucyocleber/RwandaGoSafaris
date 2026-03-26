<?php
session_start();
error_reporting(0);
include('includes/config.php');

function e($v){ return htmlentities((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Partners | Visit Rwanda</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { theme: { extend: { colors: { primary:{50:'#f0fdf4',100:'#dcfce7',200:'#bbf7d0',300:'#86efac',400:'#4ade80',500:'#22c55e',600:'#16a34a',700:'#15803d',800:'#166534',900:'#14532d'}, accent:'#8DC242' }, boxShadow:{card:'0 10px 30px rgba(0,0,0,.08)'} } } };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
  <style> body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif} .reveal{opacity:0;transform:translateY(12px);transition:all .5s ease} .reveal.active{opacity:1;transform:none} .hover-card{transition:transform .25s ease, box-shadow .25s ease} .hover-card:hover{transform:translateY(-4px); box-shadow:0 20px 60px rgba(0,0,0,.12)} </style>
</head>
<body class="bg-gray-50 text-gray-800">
  <?php include('includes/header.php'); ?>

  <section class="py-16 bg-white border-b border-gray-100">
    <div class="max-w-5xl mx-auto px-4 text-center">
      <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold text-primary-700 bg-primary-50"><i class="fa-solid fa-handshake mr-2"></i> Our Network</span>
      <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mt-3">Trusted Partners</h1>
      <p class="text-gray-600 mt-3">We collaborate with leading local organizations to deliver authentic and reliable experiences.</p>
    </div>
  </section>

  <section class="py-12">
    <div class="max-w-6xl mx-auto px-4">
      <div class="mb-6 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
        <div class="flex items-center gap-2 text-sm text-gray-600">
          <i class="fa-solid fa-filter"></i>
          <span>Explore our latest registered partners</span>
        </div>
        <div class="relative w-full sm:w-80">
          <i class="fa fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
          <input id="search" type="text" placeholder="Search partners..." class="w-full pl-9 pr-3 py-2 rounded-lg border border-gray-300 focus:outline-none focus:border-primary-500"/>
        </div>
      </div>

      <div id="partnersGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
          $sql = "SELECT * FROM tblpartners ORDER BY RegistrationDate DESC";
          $q = $dbh->prepare($sql);
          $q->execute();
          $partners = $q->fetchAll(PDO::FETCH_OBJ);
          if($q->rowCount() > 0){
            foreach($partners as $p){
              $logo = 'admin/partnerlogos/'.e($p->LogoPath);
              $name = e($p->PartnerName);
              $site = !empty($p->Website) ? e($p->Website) : '';
              $desc = isset($p->Description) ? trim($p->Description) : '';
        ?>
        <article class="bg-white rounded-2xl border border-gray-100 shadow-card p-6 hover-card reveal" data-name="<?php echo strtolower($name); ?>">
          <div class="h-28 flex items-center justify-center overflow-hidden">
            <?php if(!empty($p->LogoPath)){ ?>
              <img src="<?php echo $logo; ?>" alt="<?php echo $name; ?> logo" class="max-h-24 object-contain"/>
            <?php } else { ?>
              <div class="w-24 h-24 rounded-full bg-gray-100 flex items-center justify-center text-gray-400"><i class="fa-solid fa-building text-2xl"></i></div>
            <?php } ?>
          </div>
          <h3 class="text-lg font-semibold text-gray-900 text-center mt-4"><?php echo $name; ?></h3>
          <?php if($desc !== ''){ ?><p class="text-sm text-gray-600 mt-2 line-clamp-2"><?php echo e($desc); ?></p><?php } ?>
          <div class="mt-4 flex items-center justify-center gap-2">
            <?php if($site){ ?>
              <a href="<?php echo $site; ?>" target="_blank" rel="noopener" class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-full bg-primary-600 text-white hover:bg-primary-700 transition"><i class="fa-solid fa-arrow-up-right-from-square mr-2"></i> Visit Website</a>
            <?php } else { ?>
              <span class="inline-flex items-center px-4 py-2 text-sm font-semibold rounded-full bg-gray-100 text-gray-600"><i class="fa-solid fa-circle-info mr-2"></i> No website</span>
            <?php } ?>
          </div>
        </article>
        <?php } } else { ?>
          <div class="col-span-full text-center text-gray-600">No partners found.</div>
        <?php } ?>
      </div>
    </div>
  </section>

  <?php include('includes/footer.php'); ?>

  <script>
    // Reveal on scroll
    const els = document.querySelectorAll('.reveal');
    const obs = new IntersectionObserver((entries,o)=>{entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('active'); o.unobserve(e.target);} });},{threshold:0.2});
    els.forEach(el=>obs.observe(el));

    // Simple search filter
    const search = document.getElementById('search');
    const grid = document.getElementById('partnersGrid');
    if(search && grid){
      search.addEventListener('input', ()=>{
        const q = search.value.trim().toLowerCase();
        grid.querySelectorAll('article').forEach(card=>{
          const name = card.getAttribute('data-name') || '';
          card.style.display = name.includes(q) ? '' : 'none';
        });
      });
    }
  </script>
</body>
</html>