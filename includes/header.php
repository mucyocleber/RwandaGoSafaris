<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
error_reporting(0);
?>
<link rel="icon" type="image/png" href="logo/logo.png">
<?php

// Booking alerts (confirmed / payment rejected)
$userAlerts = [];
try {
  if (!isset($dbh)) {
    $cfg = __DIR__.'/config.php'; if (file_exists($cfg)) { include $cfg; }
  }
  if (isset($dbh) && !empty($_SESSION['login'])) {
    $email = $_SESSION['login'];
    $lastCheck = isset($_SESSION['notif_last_check']) ? $_SESSION['notif_last_check'] : '1970-01-01 00:00:00';
    $push = function($class,$text) use (&$userAlerts){ $userAlerts[] = ['class'=>$class,'text'=>$text]; };
    // Tours
    $q = $dbh->prepare("SELECT BookingId, IFNULL(UpdationDate, RegDate) TS, status BStatus, PaymentStatus PStatus FROM tblbooking WHERE UserEmail=:e AND IFNULL(UpdationDate, RegDate) > :ts ORDER BY TS DESC LIMIT 50");
    $q->bindParam(':e',$email,PDO::PARAM_STR); $q->bindParam(':ts',$lastCheck,PDO::PARAM_STR); $q->execute();
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r){ $id=(int)$r['BookingId']; $ps=(int)($r['PStatus']??0); $bs=(int)($r['BStatus']??0); if($bs===1){$push('success',"Your tour booking #$id has been confirmed.");} if($ps===3){$push('warning',"Your tour booking #$id payment was rejected. Please resubmit proof.");} }
    // Hotels
    $q = $dbh->prepare("SELECT BookingId, IFNULL(UpdationDate, CreationDate) TS, BookingStatus BStatus, PaymentStatus PStatus FROM tblhotelbooking WHERE UserEmail=:e AND IFNULL(UpdationDate, CreationDate) > :ts ORDER BY TS DESC LIMIT 50");
    $q->bindParam(':e',$email,PDO::PARAM_STR); $q->bindParam(':ts',$lastCheck,PDO::PARAM_STR); $q->execute();
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r){ $id=(int)$r['BookingId']; $ps=(int)($r['PStatus']??0); $bs=(int)($r['BStatus']??0); if($bs===1){$push('success',"Your hotel booking #$id has been confirmed.");} if($ps===3){$push('warning',"Your hotel booking #$id payment was rejected. Please resubmit proof.");} }
    // Cars
    $q = $dbh->prepare("SELECT BookingId, IFNULL(UpdationDate, CreationDate) TS, BookingStatus BStatus, PaymentStatus PStatus FROM tblcarbooking WHERE UserEmail=:e AND IFNULL(UpdationDate, CreationDate) > :ts ORDER BY TS DESC LIMIT 50");
    $q->bindParam(':e',$email,PDO::PARAM_STR); $q->bindParam(':ts',$lastCheck,PDO::PARAM_STR); $q->execute();
    foreach ($q->fetchAll(PDO::FETCH_ASSOC) as $r){ $id=(int)$r['BookingId']; $ps=(int)($r['PStatus']??0); $bs=(int)($r['BStatus']??0); if($bs===1){$push('success',"Your car booking #$id has been confirmed.");} if($ps===3){$push('warning',"Your car booking #$id payment was rejected. Please resubmit proof.");} }
    $_SESSION['notif_last_check'] = date('Y-m-d H:i:s');
  }
} catch (Exception $e) { /* ignore */ }
$notifCount = isset($userAlerts) ? count($userAlerts) : 0;
// Resolve logged-in user's avatar or fallback
$__avatarUrl = '';
$__initial = '';
$__name = '';
try {
  if (isset($dbh) && !empty($_SESSION['login'])) {
    $email = $_SESSION['login'];
    $__initial = strtoupper(substr($email,0,1));
    $stmt = $dbh->prepare("SELECT * FROM tblusers WHERE EmailId=:e LIMIT 1");
    $stmt->bindParam(':e',$email,PDO::PARAM_STR);
    $stmt->execute();
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($u) {
      $candidates = ['ProfileImage','Photo','Avatar','Image','AvatarUrl','UserImage','UserPhoto','Picture'];
      foreach ($candidates as $k) { if (isset($u[$k]) && !empty($u[$k])) { $__avatarUrl = $u[$k]; break; } }
      $__name = !empty($u['FullName']) ? $u['FullName'] : '';
    }
    if (empty($__avatarUrl) && !empty($email)) {
      $__avatarUrl = 'https://www.gravatar.com/avatar/'.md5(strtolower(trim($email))).'?s=80&d=identicon';
    }
  }
} catch (Exception $ex) { /* ignore */ }
?>
<style>
  :root{
    --header-primary:#0a0a0a; --header-glass:rgba(10,10,10,0.85); --accent:#8DC242; --gold:#E2B04C; --neon:#00ff88;
  }
  .site-header{position:fixed;top:0;left:0;right:0;z-index:1000;background:var(--header-glass);backdrop-filter:blur(20px);border-bottom:1px solid rgba(255,255,255,.1);transition:all 0.3s cubic-bezier(0.25,0.46,0.45,0.94)}
  .site-header.scrolled{background:rgba(0,0,0,0.95);backdrop-filter:blur(30px);box-shadow:0 8px 32px rgba(0,0,0,0.3)}
  .site-header .container{max-width:1400px;margin:0 auto;padding:12px 24px;display:flex;align-items:center;position:relative}
  .brand{display:flex;align-items:center;text-decoration:none;color:#fff;margin-right:auto;position:relative;overflow:hidden}
  .brand::before{content:'';position:absolute;inset:0;background:linear-gradient(45deg,transparent,rgba(0,255,136,0.1),transparent);transform:translateX(-100%);transition:transform 0.6s ease}
  .brand:hover::before{transform:translateX(100%)}
  .brand-logo{width:50px;height:50px;margin-right:12px;position:relative;flex-shrink:0}
  .brand-logo svg{width:100%;height:100%;filter:drop-shadow(0 0 8px rgba(0,255,136,0.3))}
  .brand-logo::after{content:'';position:absolute;inset:0;border-radius:50%;background:conic-gradient(from 0deg, var(--neon), var(--gold), var(--accent), var(--neon));opacity:0;animation:brandPulse 3s ease-in-out infinite}
  .brand-info{display:flex;flex-direction:column;min-width:0}
  .brand-title{font-weight:900;font-size:18px;background:linear-gradient(135deg,#fff,var(--neon));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;line-height:1.2;white-space:nowrap}
  .brand-subtitle{font-size:9px;color:rgba(255,255,255,0.7);letter-spacing:1.5px;text-transform:uppercase;margin-top:2px}
  .nav-container{position:absolute;left:50%;transform:translateX(-50%);display:flex;align-items:center;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.1);border-radius:50px;padding:8px}
  .nav{display:flex;align-items:center;gap:4px}
  .nav-item{position:relative;padding:8px 16px;border-radius:25px;color:rgba(255,255,255,0.8);text-decoration:none;font-weight:600;font-size:14px;transition:all 0.3s ease;overflow:hidden}
  .nav-item::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--neon),var(--accent));opacity:0;border-radius:25px;transition:opacity 0.3s ease}
  .nav-item:hover{color:#fff;transform:translateY(-1px)}
  .nav-item:hover::before{opacity:0.2}
  .nav-item.active{color:#fff;background:linear-gradient(135deg,var(--neon),var(--accent));box-shadow:0 4px 15px rgba(0,255,136,0.3)}
  .actions{display:flex;align-items:center;gap:12px}
  .btn-ghost{position:relative;border:1px solid rgba(255,255,255,.2);padding:10px 20px;border-radius:25px;color:#fff;text-decoration:none;font-weight:600;font-size:14px;transition:all .3s ease;background:rgba(255,255,255,.05);overflow:hidden}
  .btn-ghost::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--neon),var(--accent));opacity:0;transition:opacity 0.3s ease}
  .btn-ghost:hover{border-color:var(--neon);color:#000;transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,255,136,0.3)}
  .btn-ghost:hover::before{opacity:1}
  .btn-ghost span{position:relative;z-10}
  .user-indicator{display:flex;align-items:center;margin-right:12px}
  .user-indicator .avatar{display:flex;align-items:center}
  .user-indicator .photo{width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--neon);background:#fff;box-shadow:0 0 15px rgba(0,255,136,0.3)}
  .user-indicator .bubble{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--neon),var(--accent));display:flex;align-items:center;justify-content:center;color:#000;font-weight:800;box-shadow:0 0 15px rgba(0,255,136,0.4)}
  .menu{position:absolute;top:120%;right:0;background:rgba(0,0,0,0.9);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,.15);padding:12px;border-radius:20px;min-width:240px;box-shadow:0 25px 50px rgba(0,0,0,.5);display:none;opacity:0;transform:translateY(10px) scale(.95);transition:all .3s cubic-bezier(0.25,0.46,0.45,0.94)}
  .menu.open{display:block;opacity:1;transform:none}
  .menu:before{content:"";position:absolute;top:-6px;right:18px;width:12px;height:12px;background:var(--header-bg-opaque);border-left:1px solid rgba(255,255,255,.12);border-top:1px solid rgba(255,255,255,.12);transform:rotate(45deg)}
  .menu a{display:flex;align-items:center;gap:8px;padding:8px 10px;color:#fff;text-decoration:none;border-radius:8px;font-size:14px}
  .menu a:hover{background:rgba(255,255,255,.08)}
  /* Dropdown enhancements */
  .userwrap{position:relative}
  .avatar-btn{display:flex;align-items:center;gap:8px;background:transparent;border:1px solid rgba(255,255,255,.25);padding:4px 8px;border-radius:999px;color:#fff;cursor:pointer}
  .avatar-btn:hover{border-color:#fff;background:rgba(255,255,255,.08)}
  .avatar-btn .chev{width:16px;height:16px;opacity:.8;transition:transform .18s ease}
  .avatar-btn[aria-expanded=true] .chev{transform:rotate(180deg)}
  .menu .menu-header{display:flex;align-items:center;gap:10px;padding:8px 10px 10px 10px;border-bottom:1px solid rgba(255,255,255,.08);margin-bottom:6px}
  .menu .menu-header .info{display:flex;flex-direction:column;line-height:1.1}
  .menu .menu-header .name{font-weight:700}
  .menu .menu-header .email{opacity:.8;font-size:12px}
  .userwrap .menu.open{display:block}

  /* Mobile adjustments */
  @keyframes brandPulse{0%,100%{opacity:0;transform:scale(1)} 50%{opacity:0.3;transform:scale(1.1)}}
  .mobile-menu-btn{display:none;width:40px;height:40px;border:1px solid rgba(255,255,255,0.2);border-radius:50%;background:rgba(255,255,255,0.05);color:#fff;cursor:pointer;align-items:center;justify-content:center;transition:all 0.3s ease}
  .mobile-menu-btn:hover{background:var(--neon);color:#000;transform:scale(1.1)}
  @media (max-width: 992px){
    .nav-container{display:none}
    .mobile-menu-btn{display:flex}
    .brand-logo{width:42px;height:42px;margin-right:10px}
    .brand-title{font-size:15px}
    .brand-subtitle{font-size:8px;letter-spacing:1px}
    .site-header .container{padding:12px 16px}
    .desktop-only{display:none !important}
    .mega-menu-btn{display:none !important}
  }

  /* Alerts below header */
  .alert-bar{padding:10px 16px;font-size:14px}
  .alert-success{background:#eaf8f0;color:#0f5132}
  .alert-warning{background:#fff3cd;color:#664d03}

  /* Modern Mobile Bottom Navigation */
  .bottom-nav{position:fixed;left:0;right:0;bottom:0;z-index:1000;display:none;padding:8px 12px;background:transparent}
  .nav-glass-container{background:linear-gradient(135deg,rgba(0,0,0,0.95),rgba(10,74,10,0.9));backdrop-filter:blur(25px);border:1px solid rgba(0,255,136,0.2);border-radius:30px;padding:10px 8px;box-shadow:0 -10px 40px rgba(0,0,0,0.5), 0 0 20px rgba(0,255,136,0.1)}
  .nav-tabs{display:flex;justify-content:space-around;align-items:center;gap:2px}
  .nav-tab{position:relative;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:10px 12px;text-decoration:none;color:rgba(255,255,255,0.6);font-size:10px;border-radius:18px;transition:all 0.3s cubic-bezier(0.25,0.46,0.45,0.94);overflow:hidden;flex:1;max-width:80px}
  .nav-tab::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,var(--neon),var(--accent));opacity:0;border-radius:18px;transition:opacity 0.3s ease}
  .nav-tab:hover{color:#fff}
  .nav-tab:hover::before{opacity:0.15}
  .nav-tab.active{color:#fff;background:linear-gradient(135deg,rgba(0,255,136,0.2),rgba(141,194,66,0.2));border:1px solid rgba(0,255,136,0.3);box-shadow:0 4px 15px rgba(0,255,136,0.2)}
  .nav-tab.active .tab-icon{transform:scale(1.1)}
  .tab-icon{width:22px;height:22px;margin-bottom:4px;display:flex;align-items:center;justify-content:center;font-size:18px;position:relative;z-10;transition:transform 0.3s ease}
  .tab-label{font-weight:600;letter-spacing:0.3px;position:relative;z-10;font-size:9px}
  
  @media (max-width: 992px){ .bottom-nav{display:block} body{padding-bottom:85px} }

  /* Modal animation enhancements (applies to includes/signin.php, signup.php, write-us.php) */
  .x-modal{display:block !important; opacity:0; pointer-events:none; transition:opacity .25s ease;}
  .x-modal.active{opacity:1; pointer-events:auto;}
  .x-modal .x-overlay{opacity:0; transition:opacity .25s ease; backdrop-filter: blur(2px);}
  .x-modal.active .x-overlay{opacity:1;}
  .x-modal .x-card{transform: translateY(10px) scale(.98); opacity:0; transition:transform .25s ease, opacity .25s ease;}
  .x-modal.active .x-card{transform:none; opacity:1;}

  /* Header premium accents */
  .site-header::after{content:"";position:absolute;left:0;right:0;bottom:-1px;height:1px;background:linear-gradient(90deg, rgba(226,176,76,.6), rgba(255,255,255,0) 20%, rgba(255,255,255,0) 80%, rgba(226,176,76,.6));pointer-events:none}

  /* Nav active indicator */
  .nav a{position:relative}
  .nav a::after{content:"";position:absolute;left:12px;right:12px;bottom:4px;height:2px;background:linear-gradient(90deg,var(--gold),#fff);border-radius:1px;transform:scaleX(0);transform-origin:left;transition:transform .2s ease;opacity:.9}
  .nav a:hover::after{transform:scaleX(1)}
  .nav a.active::after{transform:scaleX(1)}

  /* Icon buttons */
  .icon-btn{display:flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;border:1px solid rgba(255,255,255,.25);color:#fff;background:transparent;cursor:pointer}
  .icon-btn:hover{border-color:#fff;background:rgba(255,255,255,.08)}
  .badge{position:absolute;top:-6px;right:-4px;background:var(--gold);color:#0b3b2f;font-weight:800;font-size:10px;line-height:1;padding:3px 5px;border-radius:999px;border:1px solid rgba(0,0,0,.15)}

  /* Notification dropdown */
  .menu.notif{min-width:300px}
  .menu .notif-list{max-height:260px;overflow:auto}
  .menu .notif-item{display:flex;gap:8px;padding:8px 10px;border-radius:8px}
  .menu .notif-item.success{background:rgba(141,194,66,.08)}
  .menu .notif-item.warning{background:rgba(226,176,76,.08)}
  .menu .notif-item .txt{font-size:13px;line-height:1.3}

  /* Search overlay */
  .search-overlay{position:fixed;inset:0;backdrop-filter: blur(6px);background:rgba(0,0,0,.35);display:none;align-items:flex-start;justify-content:center;padding-top:10vh;z-index:1100}
  .search-overlay.open{display:flex}
  .search-card{width:min(760px,92%);background:rgba(255,255,255,.95);border-radius:14px;padding:14px;box-shadow:0 30px 60px rgba(0,0,0,.35)}
  .search-card form{display:flex;gap:10px}
  .search-card input{flex:1;padding:12px 14px;border:1px solid #e5e7eb;border-radius:10px;font-size:15px}
  .search-card button{padding:10px 14px;border-radius:10px;border:none;background:linear-gradient(135deg, var(--gold), #f3d180);color:#0b3b2f;font-weight:700}
</style>
<header class="site-header" id="mainHeader">
  <div class="container">
    <a href="index.php" class="brand" aria-label="Visit Rwanda home">
      <div class="brand-logo">
        <img src="logo/logo.png" alt="RwandaGo Logo" style="width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 0 8px rgba(0,255,136,0.3))">
      </div>
      <div class="brand-info">
        <span class="brand-title">RwandaGo Safaris</span>
        <span class="brand-subtitle">Land of a Thousand Hills</span>
      </div>
    </a>
    <nav class="nav-container" aria-label="Primary">
      <div class="nav">
        <a href="index.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF'])==='index.php')?'active':''; ?>">Home</a>
        <a href="package-list.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF'])==='package-list.php')?'active':''; ?>">Tours</a>
        <a href="hotel-list.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF'])==='hotel-list.php')?'active':''; ?>">Hotels</a>
        <a href="car-list.php" class="nav-item <?php echo (basename($_SERVER['PHP_SELF'])==='car-list.php')?'active':''; ?>">Cars</a>
        <a href="page.php?type=aboutus" class="nav-item <?php echo (basename($_SERVER['PHP_SELF'])==='page.php' && (isset($_GET['type']) && $_GET['type']==='aboutus'))?'active':''; ?>">About</a>
      </div>
    </nav>

    <div class="actions">

      <?php if(!empty($_SESSION['login'])){ ?>
        <div class="user-indicator">
          <div class="avatar">
            <div class="bubble" aria-hidden="true"><?php echo htmlentities($__initial); ?></div>
          </div>
        </div>
      <?php } ?>
      
      <!-- Revolutionary Menu Toggle -->
      <button class="mega-menu-btn" id="megaMenuBtn">
        <div class="menu-bars">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </button>
    </div>
  </div>

  <?php if(!empty($userAlerts)) { foreach($userAlerts as $al){ $cls = $al['class']==='success'?'alert-success':'alert-warning'; ?>
    <div class="alert-bar <?php echo $cls; ?>" role="alert"><?php echo htmlentities($al['text']); ?></div>
  <?php } } ?>
</header>





<!-- Search overlay -->
<div id="searchOverlay" class="search-overlay" aria-hidden="true">
  <div class="search-card">
    <form method="get" action="package-list.php">
      <input type="text" name="q" placeholder="Search destinations, tours, hotels..." aria-label="Search" />
      <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </form>
  </div>
</div>

<script>
  (function(){
    
    // Header scroll effect
    window.addEventListener('scroll', function() {
      const header = document.getElementById('mainHeader');
      if (window.scrollY > 100) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    });
    


    // Search overlay
    var sBtn = document.getElementById('mobileSearchBtn');
    var sOverlay = document.getElementById('searchOverlay');
    function sOpen(){ if(sOverlay){ sOverlay.classList.add('open'); var inp = sOverlay.querySelector('input'); setTimeout(function(){ inp && inp.focus(); }, 60); document.body.style.overflow='hidden'; } }
    function sClose(){ if(sOverlay){ sOverlay.classList.remove('open'); document.body.style.overflow=''; } }
    sBtn && sBtn.addEventListener('click', function(e){ e.preventDefault(); sOpen(); });
    sOverlay && sOverlay.addEventListener('click', function(e){ if(e.target===sOverlay){ sClose(); } });
    document.addEventListener('keydown', function(e){ if(e.key==='Escape'){ sClose(); } });

    // Mega Menu Toggle
    var megaBtn = document.getElementById('megaMenuBtn');
    if(megaBtn){
      megaBtn.onclick = function(){
        document.body.classList.toggle('mega-menu-open');
      };
    }
  })();
</script>

<!-- Revolutionary Mega Menu -->
<div class="mega-menu-overlay" id="megaMenu">
  <div class="mega-menu-container">
    <div class="mega-menu-header">
      <h2>Explore Rwanda</h2>
      <button class="mega-close" onclick="document.body.classList.remove('mega-menu-open')">&times;</button>
    </div>
    <div class="mega-menu-content">
      <div class="menu-section">
        <h3>More</h3>
        <a href="page.php?type=aboutus" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-info-circle"></i>
          <div>
            <span>About Us</span>
            <small>Learn about our mission</small>
          </div>
        </a>
        <a href="page.php?type=contact" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-envelope"></i>
          <div>
            <span>Contact</span>
            <small>Get in touch with us</small>
          </div>
        </a>
        <a href="enquiry.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-paper-plane"></i>
          <div>
            <span>Enquiry</span>
            <small>Send us your questions</small>
          </div>
        </a>
      </div>
      
      <?php if(!isset($_SESSION['login']) || empty($_SESSION['login'])){ ?>
      <div class="menu-section">
        <h3>Account</h3>
        <a href="login.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-right-to-bracket"></i>
          <div>
            <span>Sign In</span>
            <small>Access your account</small>
          </div>
        </a>
        <a href="register.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-user-plus"></i>
          <div>
            <span>Sign Up</span>
            <small>Join our community</small>
          </div>
        </a>
      </div>
      <?php } else { ?>
      <div class="menu-section">
        <h3>My Account</h3>
        <a href="profile.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-user"></i>
          <div>
            <span>Profile</span>
            <small>Manage your account</small>
          </div>
        </a>
        <a href="tour-history.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-receipt"></i>
          <div>
            <span>Bookings</span>
            <small>View your reservations</small>
          </div>
        </a>
        <a href="issuetickets.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-life-ring"></i>
          <div>
            <span>Support</span>
            <small>Get help & assistance</small>
          </div>
        </a>
        <a href="change-password.php" class="mega-link" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-key"></i>
          <div>
            <span>Password</span>
            <small>Update your password</small>
          </div>
        </a>
        <a href="logout.php" class="mega-link logout" onclick="document.body.classList.remove('mega-menu-open')">
          <i class="fa-solid fa-right-from-bracket"></i>
          <div>
            <span>Logout</span>
            <small>Sign out securely</small>
          </div>
        </a>
      </div>
      <?php } ?>
    </div>
  </div>
</div>

<style>
/* Revolutionary Mega Menu */
.mega-menu-btn{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.2);cursor:pointer;padding:12px;border-radius:16px;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);backdrop-filter:blur(10px)}
.mega-menu-btn:hover{background:rgba(0,255,136,0.1);border-color:var(--neon);transform:scale(1.05);box-shadow:0 4px 15px rgba(0,255,136,0.2)}
.menu-bars{display:flex;flex-direction:column;gap:5px;width:24px;height:20px}
.menu-bars span{display:block;height:3px;background:linear-gradient(135deg,#fff,var(--neon));border-radius:2px;transition:all 0.4s cubic-bezier(0.68,-0.55,0.265,1.55)}
.mega-menu-open .menu-bars span:nth-child(1){transform:rotate(45deg) translate(7px,7px);background:var(--neon)}
.mega-menu-open .menu-bars span:nth-child(2){opacity:0;transform:scale(0)}
.mega-menu-open .menu-bars span:nth-child(3){transform:rotate(-45deg) translate(7px,-7px);background:var(--neon)}

.mega-menu-overlay{position:fixed;inset:0;background:linear-gradient(135deg,rgba(0,0,0,0.95),rgba(10,74,10,0.9));backdrop-filter:blur(25px);z-index:2000;opacity:0;visibility:hidden;transition:all 0.5s cubic-bezier(0.25,0.46,0.45,0.94);overflow-y:auto}
.mega-menu-open .mega-menu-overlay{opacity:1;visibility:visible}
.mega-menu-open{overflow:hidden}

.mega-menu-container{max-width:1400px;margin:0 auto;padding:60px 20px;min-height:100vh;display:flex;flex-direction:column}
.mega-menu-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:60px;padding-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.1)}
.mega-menu-header h2{color:#fff;font-size:42px;font-weight:900;background:linear-gradient(135deg,#fff,var(--neon),var(--accent));-webkit-background-clip:text;-webkit-text-fill-color:transparent;text-shadow:0 0 30px rgba(0,255,136,0.3)}
.mega-close{background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);color:#fff;font-size:24px;cursor:pointer;padding:12px;line-height:1;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;transition:all 0.3s ease}
.mega-close:hover{background:rgba(239,68,68,0.2);border-color:#ef4444;color:#ef4444;transform:scale(1.1)}

.mega-menu-content{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:50px;flex:1}
.menu-section{background:rgba(255,255,255,0.03);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.1);border-radius:24px;padding:32px;transition:all 0.3s ease}
.menu-section:hover{background:rgba(255,255,255,0.05);border-color:rgba(0,255,136,0.2);transform:translateY(-4px);box-shadow:0 20px 40px rgba(0,0,0,0.3)}
.menu-section h3{color:var(--neon);font-size:20px;font-weight:800;margin-bottom:24px;text-transform:uppercase;letter-spacing:2px;text-shadow:0 0 20px rgba(0,255,136,0.3)}

.mega-link{display:flex;align-items:center;gap:20px;padding:20px;color:rgba(255,255,255,0.8);text-decoration:none;border-radius:20px;transition:all 0.4s cubic-bezier(0.25,0.46,0.45,0.94);border:1px solid rgba(255,255,255,0.05);margin-bottom:12px;position:relative;overflow:hidden}
.mega-link::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(0,255,136,0.1),rgba(34,197,94,0.1));opacity:0;transition:opacity 0.3s ease}
.mega-link:hover{color:#fff;border-color:rgba(0,255,136,0.3);transform:translateX(12px) scale(1.02);box-shadow:0 10px 30px rgba(0,255,136,0.2)}
.mega-link:hover::before{opacity:1}
.mega-link.cta{background:linear-gradient(135deg,var(--neon),var(--accent));color:#000;font-weight:700;border-color:var(--neon)}
.mega-link.cta:hover{transform:translateX(12px) scale(1.05);box-shadow:0 15px 40px rgba(0,255,136,0.4)}
.mega-link.logout{color:#ff6b6b;border-color:rgba(255,107,107,0.2)}
.mega-link.logout:hover{background:rgba(255,107,107,0.1);border-color:rgba(255,107,107,0.4);box-shadow:0 10px 30px rgba(255,107,107,0.2)}

.mega-link i{font-size:28px;width:48px;text-align:center;position:relative;z-10}
.mega-link div{display:flex;flex-direction:column;position:relative;z-10}
.mega-link span{font-size:18px;font-weight:700;margin-bottom:4px}
.mega-link small{font-size:13px;opacity:0.8;line-height:1.3}

@media (max-width: 768px){
  .mega-menu-content{grid-template-columns:1fr;gap:32px}
  .mega-menu-container{padding:40px 20px}
  .mega-menu-header{margin-bottom:40px}
  .mega-menu-header h2{font-size:32px}
  .menu-section{padding:24px}
  .mega-link{padding:16px;gap:16px}
  .mega-link:hover{transform:translateX(8px) scale(1.01)}
}
</style>

<?php include_once('includes/signup.php'); include_once('includes/signin.php'); include_once('includes/write-us.php'); ?>

<!-- Modern Mobile Bottom Navigation -->
<nav class="bottom-nav">
  <div class="nav-glass-container">
    <div class="nav-tabs">
      <a href="index.php" class="nav-tab <?php echo (basename($_SERVER['PHP_SELF'])==='index.php')?'active':''; ?>">
        <div class="tab-icon"><i class="fa-solid fa-home"></i></div>
        <span class="tab-label">Home</span>
      </a>
      <a href="package-list.php" class="nav-tab <?php echo (basename($_SERVER['PHP_SELF'])==='package-list.php')?'active':''; ?>">
        <div class="tab-icon"><i class="fa-solid fa-map-location-dot"></i></div>
        <span class="tab-label">Tours</span>
      </a>
      <a href="hotel-list.php" class="nav-tab <?php echo (basename($_SERVER['PHP_SELF'])==='hotel-list.php')?'active':''; ?>">
        <div class="tab-icon"><i class="fa-solid fa-bed"></i></div>
        <span class="tab-label">Hotels</span>
      </a>
      <a href="car-list.php" class="nav-tab <?php echo (basename($_SERVER['PHP_SELF'])==='car-list.php')?'active':''; ?>">
        <div class="tab-icon"><i class="fa-solid fa-car"></i></div>
        <span class="tab-label">Cars</span>
      </a>
      <a href="#" class="nav-tab" id="mobileMenuBtn">
        <div class="tab-icon"><i class="fa-solid fa-bars"></i></div>
        <span class="tab-label">Menu</span>
      </a>
    </div>
  </div>
</nav>

<script>
  // Mobile bottom nav menu trigger
  document.getElementById('mobileMenuBtn')?.addEventListener('click', function(e) {
    e.preventDefault();
    document.body.classList.toggle('mega-menu-open');
  });
</script>
