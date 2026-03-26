<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
error_reporting(0);
if(isset($_POST['signin'])){
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $sql = "SELECT EmailId,Password,email_verified FROM tblusers WHERE EmailId=:email and Password=:password";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email', $email, PDO::PARAM_STR);
  $query->bindParam(':password', $password, PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch(PDO::FETCH_OBJ);
  
  if($result){
    if($result->email_verified == 1){
      $_SESSION['login'] = $_POST['email'];
      echo "<script>document.location='package-list.php';</script>";
      exit;
    } else {
      echo "<script>alert('Please verify your email address before signing in. Check your inbox for verification link.');</script>";
    }
  } else {
    echo "<script>alert('Invalid email or password');</script>";
  }
}
?>
<style>
/* Modern Split-Screen Modal Design */
.x-modal{position:fixed;inset:0;display:none;z-index:1050;backdrop-filter:blur(0px);transition:backdrop-filter 0.5s ease;background:rgba(0,0,0,0.8)}
.x-modal.active{display:flex;backdrop-filter:blur(10px)}
.x-overlay{position:absolute;inset:0;opacity:0;transition:opacity 0.5s ease}
.x-modal.active .x-overlay{opacity:1}
.x-dialog{position:relative;display:flex;align-items:center;justify-content:center;width:100%;min-height:100vh;padding:20px}
.x-card{background:#fff;border-radius:24px;box-shadow:0 30px 80px rgba(0,0,0,0.3);width:100%;max-width:900px;display:flex;overflow:hidden;position:relative;transform:scale(0.9);opacity:0;transition:all 0.5s cubic-bezier(0.34,1.56,0.64,1);min-height:600px}
.x-modal.active .x-card{transform:scale(1);opacity:1}
.x-left{flex:1;background:#fff;padding:50px 40px;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center}
.x-right{flex:1;background:linear-gradient(135deg,#0a4a0a 0%,#166534 50%,#22c55e 100%);padding:50px 40px;display:flex;flex-direction:column;justify-content:center}
.x-logo{width:120px;height:120px;margin-bottom:30px}
.x-logo img{width:100%;height:100%;object-fit:contain;filter:drop-shadow(0 4px 20px rgba(0,255,136,0.3))}
.x-brand{font-size:32px;font-weight:900;color:#1f2937;margin-bottom:12px}
.x-tagline{font-size:14px;color:#6b7280;letter-spacing:2px;text-transform:uppercase;margin-bottom:30px}
.x-features{text-align:left;width:100%;max-width:300px}
.x-feature{display:flex;align-items:start;gap:12px;margin-bottom:20px;padding:16px;background:rgba(0,255,136,0.05);border-radius:12px;border:1px solid rgba(0,255,136,0.1)}
.x-feature i{color:#00ff88;font-size:20px;margin-top:2px}
.x-feature-text{flex:1}
.x-feature-title{font-weight:700;color:#1f2937;margin-bottom:4px;font-size:14px}
.x-feature-desc{font-size:12px;color:#6b7280;line-height:1.4}
.x-close{position:absolute;top:20px;right:20px;width:40px;height:40px;border:none;background:rgba(255,255,255,0.2);backdrop-filter:blur(10px);border-radius:50%;font-size:20px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all 0.3s ease;z-index:10}
.x-close:hover{background:rgba(255,255,255,0.3);transform:scale(1.1)}
.x-title{margin:0 0 12px 0;font-weight:900;font-size:28px;color:#fff;line-height:1.2}
.x-sub{color:rgba(255,255,255,0.9);font-size:14px;margin-bottom:32px;line-height:1.6}
.x-field{margin-bottom:20px}
.x-label{display:block;font-size:13px;color:rgba(255,255,255,0.9);margin-bottom:8px;font-weight:600}
.x-input{width:100%;padding:14px 18px;background:rgba(255,255,255,0.95);border:2px solid rgba(255,255,255,0.3);border-radius:12px;font-size:14px;color:#1f2937;outline:none;transition:all 0.3s ease}
.x-input::placeholder{color:#9ca3af}
.x-input:focus{border-color:#fff;box-shadow:0 0 0 4px rgba(255,255,255,0.2);background:#fff}
.x-actions{display:flex;gap:12px;margin-top:28px}
.btn{flex:1;display:flex;align-items:center;justify-content:center;border:none;border-radius:12px;padding:14px 20px;cursor:pointer;font-weight:700;font-size:14px;transition:all 0.3s ease}
.btn-primary{background:#fff;color:#166534;box-shadow:0 4px 15px rgba(255,255,255,0.3)}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(255,255,255,0.4)}
.btn-ghost{background:rgba(255,255,255,0.1);color:#fff;border:2px solid rgba(255,255,255,0.3)}
.btn-ghost:hover{background:rgba(255,255,255,0.2);border-color:rgba(255,255,255,0.5)}
.x-links{margin-top:20px;display:flex;align-items:center;justify-content:space-between;padding-top:16px;border-top:1px solid rgba(255,255,255,0.2)}
.x-links a{font-size:13px;color:#fff;text-decoration:none;font-weight:600;transition:all 0.3s ease}
.x-links a:hover{opacity:0.8}
.modal-footer{margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.2);font-size:12px;color:rgba(255,255,255,0.8);text-align:center;line-height:1.5}
.modal-footer a{color:#fff;text-decoration:underline;font-weight:600}
.welcome-badge{display:inline-flex;align-items:center;padding:8px 16px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);border-radius:20px;margin-bottom:20px;font-size:12px;font-weight:600;color:#fff}
@media (max-width:768px){.x-card{flex-direction:column;max-width:500px}.x-left{padding:40px 30px}.x-right{padding:40px 30px}.x-logo{width:80px;height:80px;margin-bottom:20px}.x-brand{font-size:24px}.x-features{display:none}.x-title{font-size:24px}}
</style>

<div id="myModal4" class="x-modal" role="dialog" aria-modal="true" aria-labelledby="signinTitle" aria-hidden="true">
  <div class="x-overlay" data-close-modal></div>
  <div class="x-dialog">
    <div class="x-card">
      <button class="x-close" type="button" aria-label="Close" data-close-modal>×</button>
      <div class="x-left">
        <div class="x-logo">
          <img src="logo/logo.png" alt="RwandaGo Logo">
        </div>
        <h2 class="x-brand">RwandaGo Safaris</h2>
        <p class="x-tagline">Land of a Thousand Hills</p>
        <div class="x-features">
          <div class="x-feature">
            <i class="fas fa-mountain"></i>
            <div class="x-feature-text">
              <div class="x-feature-title">Amazing Destinations</div>
              <div class="x-feature-desc">Explore Rwanda's breathtaking landscapes</div>
            </div>
          </div>
          <div class="x-feature">
            <i class="fas fa-shield-check"></i>
            <div class="x-feature-text">
              <div class="x-feature-title">Safe & Secure</div>
              <div class="x-feature-desc">Your data is protected with us</div>
            </div>
          </div>
          <div class="x-feature">
            <i class="fas fa-star"></i>
            <div class="x-feature-text">
              <div class="x-feature-title">Best Experience</div>
              <div class="x-feature-desc">Trusted by thousands of travelers</div>
            </div>
          </div>
        </div>
      </div>
      <div class="x-right">
        <div class="welcome-badge">
          <i class="fas fa-sign-in-alt mr-2"></i>Welcome Back
        </div>
        <h3 id="signinTitle" class="x-title">Sign In</h3>
        <p class="x-sub">Access your account to manage bookings and explore Rwanda</p>
        <form method="post" novalidate>
          <div class="x-field">
            <label for="signin_email" class="x-label">Email Address</label>
            <input type="email" class="x-input" id="signin_email" name="email" placeholder="Enter your email" required autocomplete="email">
          </div>
          <div class="x-field">
            <label for="signin_password" class="x-label">Password</label>
            <input type="password" class="x-input" id="signin_password" name="password" placeholder="Enter your password" required autocomplete="current-password">
          </div>
          <div class="x-actions">
            <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
            <button type="submit" name="signin" class="btn btn-primary">Sign In</button>
          </div>
        </form>
        <div class="x-links">
          <a href="forgot-password.php">Forgot Password?</a>
          <a href="#" data-toggle="modal" data-target="#myModal" onclick="document.getElementById('myModal4').classList.remove('active')">Create Account</a>
        </div>
        <div class="modal-footer">
          By signing in you agree to our <a href="page.php?type=terms">Terms</a> and <a href="page.php?type=privacy">Privacy</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  function openModal(id){ var el=document.getElementById(id.replace('#','')); if(el){ el.classList.add('active'); el.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; } }
  function closeModal(el){ var m = el.closest('.x-modal'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } }
  document.addEventListener('click',function(e){
    var t=e.target;
    // open via data-target
    var target = t.getAttribute('data-target') || (t.closest('[data-target]') && t.closest('[data-target]').getAttribute('data-target'));
    var toggle = t.getAttribute('data-toggle') || (t.closest('[data-toggle]') && t.closest('[data-toggle]').getAttribute('data-toggle'));
    if(toggle==='modal' && target==='#myModal4'){ e.preventDefault(); openModal('#myModal4'); return; }
    // close buttons or overlay
    if(t.hasAttribute('data-close-modal') || (t.classList.contains('x-overlay'))){ e.preventDefault(); closeModal(t); }
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ var m=document.querySelector('.x-modal.active'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } } });
})();
</script>
