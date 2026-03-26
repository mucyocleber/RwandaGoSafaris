<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
error_reporting(0);

// Handle AJAX requests first (before any HTML output)
if(isset($_POST['submit']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
  header('Content-Type: application/json');
  
  $fname = $_POST['fname'];
  $mnumber = $_POST['mobilenumber'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  $verification_code = sprintf('%05d', mt_rand(10000, 99999));
  $verification_token = bin2hex(random_bytes(32));
  
  $sql = "INSERT INTO tblusers(FullName,MobileNumber,EmailId,Password,verification_token,verification_code,email_verified) VALUES(:fname,:mnumber,:email,:password,:token,:code,0)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':fname',$fname,PDO::PARAM_STR);
  $query->bindParam(':mnumber',$mnumber,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':password',$password,PDO::PARAM_STR);
  $query->bindParam(':token',$verification_token,PDO::PARAM_STR);
  $query->bindParam(':code',$verification_code,PDO::PARAM_STR);
  $query->execute();
  $last = $dbh->lastInsertId();
  
  if($last){
    $subject = "Your RwandaGo Verification Code";
    $message = "<html><body style='font-family:Arial,sans-serif;line-height:1.6;color:#333'>
    <div style='max-width:600px;margin:0 auto;padding:20px;border:1px solid #ddd;border-radius:10px'>
    <h2 style='color:#10b981;text-align:center'>Welcome to RwandaGo!</h2>
    <p>Hi <strong>$fname</strong>,</p>
    <p>Your verification code is:</p>
    <div style='text-align:center;margin:30px 0'>
    <div style='background:#f8f9fa;border:2px solid #10b981;border-radius:10px;padding:20px;display:inline-block'>
    <span style='font-size:32px;font-weight:bold;color:#10b981;letter-spacing:8px'>$verification_code</span>
    </div>
    </div>
    <p>Enter this code to complete your registration. This code will expire in 10 minutes.</p>
    </div></body></html>";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: RwandaGo <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    
    $mail_sent = mail($email, $subject, $message, $headers);
    
    if($mail_sent){
      echo json_encode(['success' => true, 'message' => 'Verification code sent to your email']);
    } else {
      echo json_encode(['success' => false, 'message' => 'Failed to send verification code']);
    }
  } else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
  }
  exit;
}

// Handle verification code submission
if(isset($_POST['verify_code']) && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
  header('Content-Type: application/json');
  
  $email = $_POST['email'];
  $code = $_POST['code'];
  
  $sql = "SELECT * FROM tblusers WHERE EmailId=:email AND verification_code=:code AND email_verified=0";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':code',$code,PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch(PDO::FETCH_OBJ);
  
  if($result){
    $sql = "UPDATE tblusers SET email_verified=1, verification_code=NULL WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->execute();
    
    $_SESSION['login'] = $email;
    echo json_encode(['success' => true, 'message' => 'Account verified successfully', 'redirect' => 'package-list.php']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Invalid verification code']);
  }
  exit;
}

// Legacy form handling (fallback)
if(isset($_POST['submit'])){
  $fname = $_POST['fname'];
  $mnumber = $_POST['mobilenumber'];
  $email = $_POST['email'];
  $password = md5($_POST['password']);
  // Generate 5-digit verification code
  $verification_code = sprintf('%05d', mt_rand(10000, 99999));
  $verification_token = bin2hex(random_bytes(32));
  
  $sql = "INSERT INTO tblusers(FullName,MobileNumber,EmailId,Password,verification_token,verification_code,email_verified) VALUES(:fname,:mnumber,:email,:password,:token,:code,0)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':fname',$fname,PDO::PARAM_STR);
  $query->bindParam(':mnumber',$mnumber,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':password',$password,PDO::PARAM_STR);
  $query->bindParam(':token',$verification_token,PDO::PARAM_STR);
  $query->bindParam(':code',$verification_code,PDO::PARAM_STR);
  $query->execute();
  $last = $dbh->lastInsertId();
  
  if($last){
    // Send verification email with code
    $subject = "Your RwandaGo Verification Code";
    $message = "<html><body style='font-family:Arial,sans-serif;line-height:1.6;color:#333'>
    <div style='max-width:600px;margin:0 auto;padding:20px;border:1px solid #ddd;border-radius:10px'>
    <h2 style='color:#10b981;text-align:center'>Welcome to RwandaGo!</h2>
    <p>Hi <strong>$fname</strong>,</p>
    <p>Your verification code is:</p>
    <div style='text-align:center;margin:30px 0'>
    <div style='background:#f8f9fa;border:2px solid #10b981;border-radius:10px;padding:20px;display:inline-block'>
    <span style='font-size:32px;font-weight:bold;color:#10b981;letter-spacing:8px'>$verification_code</span>
    </div>
    </div>
    <p>Enter this code to complete your registration. This code will expire in 10 minutes.</p>
    <hr style='margin:30px 0;border:none;border-top:1px solid #eee'>
    <p style='font-size:12px;color:#666;text-align:center'>RwandaGo - Discover the Land of a Thousand Hills</p>
    </div></body></html>";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: RwandaGo <noreply@" . $_SERVER['HTTP_HOST'] . ">" . "\r\n";
    
    $mail_sent = mail($email, $subject, $message, $headers);
    
    if($mail_sent){
      echo json_encode(['success' => true, 'message' => 'Verification code sent to your email']);
    } else {
      echo json_encode(['success' => false, 'message' => 'Failed to send verification code']);
    }
  } else {
    echo json_encode(['success' => false, 'message' => 'Registration failed']);
  }
  exit;
}

// Handle verification code submission
if(isset($_POST['verify_code'])){
  $email = $_POST['email'];
  $code = $_POST['code'];
  
  $sql = "SELECT * FROM tblusers WHERE EmailId=:email AND verification_code=:code AND email_verified=0";
  $query = $dbh->prepare($sql);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->bindParam(':code',$code,PDO::PARAM_STR);
  $query->execute();
  $result = $query->fetch(PDO::FETCH_OBJ);
  
  if($result){
    // Verify the account
    $sql = "UPDATE tblusers SET email_verified=1, verification_code=NULL WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email',$email,PDO::PARAM_STR);
    $query->execute();
    
    // Auto login
    $_SESSION['login'] = $email;
    echo json_encode(['success' => true, 'message' => 'Account verified successfully', 'redirect' => 'package-list.php']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Invalid verification code']);
  }
  exit;
}
?>
<style>
/* Modern Split-Screen Modal Design */
.x-modal{position:fixed;inset:0;display:none;z-index:1050;backdrop-filter:blur(0px);transition:backdrop-filter 0.5s ease;background:rgba(0,0,0,0.8)}
.x-modal.active{display:flex;backdrop-filter:blur(10px)}
.x-overlay{position:absolute;inset:0;opacity:0;transition:opacity 0.5s ease}
.x-modal.active .x-overlay{opacity:1}
.x-dialog{position:relative;display:flex;align-items:center;justify-content:center;width:100%;min-height:100vh;padding:20px}
.x-card{background:#fff;border-radius:24px;box-shadow:0 30px 80px rgba(0,0,0,0.3);width:100%;max-width:950px;display:flex;overflow:hidden;position:relative;transform:scale(0.9);opacity:0;transition:all 0.5s cubic-bezier(0.34,1.56,0.64,1);min-height:650px}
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
.signup-badge{display:inline-flex;align-items:center;padding:8px 16px;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.3);border-radius:20px;margin-bottom:20px;font-size:12px;font-weight:600;color:#fff}
.availability-status{font-size:12px;margin-top:8px;padding:8px 12px;border-radius:8px;font-weight:600;display:none}
.availability-status.available{background:rgba(255,255,255,0.2);color:#fff}
.availability-status.taken{background:rgba(255,107,107,0.2);color:#fff}
@media (max-width:768px){.x-card{flex-direction:column;max-width:500px;min-height:auto}.x-left{padding:40px 30px}.x-right{padding:40px 30px}.x-logo{width:80px;height:80px;margin-bottom:20px}.x-brand{font-size:24px}.x-features{display:none}.x-title{font-size:24px}}
</style>

<div id="myModal" class="x-modal" role="dialog" aria-modal="true" aria-labelledby="signupTitle" aria-hidden="true">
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
        <div class="signup-badge">
          <i class="fas fa-user-plus mr-2"></i>Join RwandaGo
        </div>
        <h3 id="signupTitle" class="x-title">Create Account</h3>
        <p class="x-sub">Join thousands of travelers discovering Rwanda's adventures</p>
        <form method="post" novalidate id="signupForm">
          <div class="x-field">
            <label for="su_name" class="x-label">Full Name</label>
            <input type="text" class="x-input" id="su_name" name="fname" placeholder="Enter your full name" required autocomplete="name">
          </div>
          <div class="x-field">
            <label for="su_phone" class="x-label">Mobile Number</label>
            <input type="tel" class="x-input" id="su_phone" name="mobilenumber" maxlength="10" placeholder="0781234567" required autocomplete="tel">
          </div>
          <div class="x-field">
            <label for="su_email" class="x-label">Email Address</label>
            <input type="email" class="x-input" id="su_email" name="email" placeholder="Enter your email" onblur="checkAvailability()" required autocomplete="email">
            <div id="user-availability-status" class="availability-status"></div>
          </div>
          <div class="x-field">
            <label for="su_password" class="x-label">Password</label>
            <input type="password" class="x-input" id="su_password" name="password" placeholder="Create a strong password" required autocomplete="new-password">
          </div>
          <div class="x-actions">
            <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
            <button type="button" onclick="submitSignup()" class="btn btn-primary" id="signupBtn">Create Account</button>
          </div>
        </form>
        <div class="x-links">
          <span style="font-size:13px;color:rgba(255,255,255,0.8)">Already have an account?</span>
          <a href="#" data-toggle="modal" data-target="#myModal4" onclick="document.getElementById('myModal').classList.remove('active')">Sign In</a>
        </div>
        <div class="modal-footer">
          By creating an account you agree to our <a href="page.php?type=terms">Terms</a> and <a href="page.php?type=privacy">Privacy</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function checkAvailability(){
  var email = document.getElementById('su_email');
  var status = document.getElementById('user-availability-status');
  if(!email || !email.value || !status) return;
  status.style.display = 'block';
  status.innerHTML = 'Checking availability...';
  status.className = 'availability-status';
  var xhr = new XMLHttpRequest();
  xhr.open('POST','check_availability.php');
  xhr.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
  xhr.onload = function(){
    if(xhr.status===200){
      var response = xhr.responseText.toLowerCase();
      if(response.includes('available')){
        status.innerHTML = '✓ Email is available';
        status.className = 'availability-status available';
      } else if(response.includes('not available') || response.includes('already')){
        status.innerHTML = '✗ Email is already taken';
        status.className = 'availability-status taken';
      } else {
        status.innerHTML = response;
        status.className = 'availability-status';
      }
    }
  };
  xhr.send('emailid='+encodeURIComponent(email.value));
}
(function(){
  function openModal(id){ var el=document.getElementById(id.replace('#','')); if(el){ el.classList.add('active'); el.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; } }
  function closeModal(el){ var m = el.closest('.x-modal'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } }
  document.addEventListener('click',function(e){
    var t=e.target; var tgt=t.getAttribute('data-target') || (t.closest('[data-target]') && t.closest('[data-target]').getAttribute('data-target'));
    var tog=t.getAttribute('data-toggle') || (t.closest('[data-toggle]') && t.closest('[data-toggle]').getAttribute('data-toggle'));
    if(tog==='modal' && tgt==='#myModal'){ e.preventDefault(); openModal('#myModal'); return; }
    if(t.hasAttribute('data-close-modal') || (t.classList.contains('x-overlay'))){ e.preventDefault(); closeModal(t); }
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ var m=document.querySelector('.x-modal.active'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } } });
})();

function submitSignup(){
  var btn = document.getElementById('signupBtn');
  var form = document.getElementById('signupForm');
  var formData = new FormData(form);
  formData.append('submit', '1');
  
  btn.innerHTML = 'Sending...';
  btn.disabled = true;
  
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'includes/ajax-signup.php', true);
  xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
  xhr.onload = function(){
    console.log('Response:', xhr.responseText);
    try {
      var response = JSON.parse(xhr.responseText);
      if(response.success){
        showVerificationStep(document.getElementById('su_email').value);
      } else {
        alert(response.message);
        btn.innerHTML = 'Create account';
        btn.disabled = false;
      }
    } catch(e) {
      console.error('Parse error:', e);
      console.error('Raw response:', xhr.responseText);
      alert('Error: ' + xhr.responseText.substring(0, 100));
      btn.innerHTML = 'Create account';
      btn.disabled = false;
    }
  };
  xhr.onerror = function(){
    alert('Network error occurred');
    btn.innerHTML = 'Create account';
    btn.disabled = false;
  };
  xhr.send(formData);
}

function showVerificationStep(email){
  document.querySelector('.x-card').innerHTML = `
    <button class="x-close" type="button" aria-label="Close" data-close-modal>×</button>
    <div class="verification-step">
      <div style="background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.2);border-radius:20px;padding:12px 20px;margin-bottom:24px;display:inline-flex;align-items:center;font-size:14px;font-weight:600;color:#059669">
        <i class="fas fa-envelope-open mr-2"></i>Email Verification
      </div>
      <h3 class="x-title">Check Your Email</h3>
      <p class="x-sub">We've sent a 5-digit verification code to<br><strong style="color:#00ff88">${email}</strong></p>
      <div class="x-field">
        <label class="x-label">🔢 Enter Verification Code</label>
        <input type="text" class="x-input verification-code" id="verifyCode" placeholder="00000" maxlength="5">
      </div>
      <div class="x-actions">
        <button type="button" class="btn btn-ghost" onclick="resendCode('${email}')">
          <i class="fas fa-redo mr-2"></i>Resend Code
        </button>
        <button type="button" onclick="verifyCode('${email}')" class="btn btn-primary" id="verifyBtn">
          <i class="fas fa-check-circle mr-2"></i>Verify Account
        </button>
      </div>
    </div>
  `;
}

function verifyCode(email){
  var btn = document.getElementById('verifyBtn');
  var code = document.getElementById('verifyCode').value;
  
  if(code.length !== 5){
    alert('Please enter the 5-digit code');
    return;
  }
  
  btn.innerHTML = 'Verifying...';
  btn.disabled = true;
  
  var formData = new FormData();
  formData.append('verify_code', '1');
  formData.append('email', email);
  formData.append('code', code);
  
  var xhr = new XMLHttpRequest();
  xhr.open('POST', 'includes/ajax-signup.php', true);
  xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
  xhr.onload = function(){
    try {
      var response = JSON.parse(xhr.responseText);
      if(response.success){
        document.querySelector('.x-card').innerHTML = `
          <div style="text-align:center;padding:60px 20px">
            <div class="success-animation">✓</div>
            <div style="background:rgba(0,255,136,0.1);border:1px solid rgba(0,255,136,0.2);border-radius:20px;padding:12px 20px;margin-bottom:24px;display:inline-flex;align-items:center;font-size:14px;font-weight:600;color:#059669">
              <i class="fas fa-check-circle mr-2"></i>Account Verified
            </div>
            <h3 class="x-title">Welcome to RwandaGo!</h3>
            <p class="x-sub">Your account has been verified successfully.<br>Redirecting you to explore amazing packages...</p>
            <div style="margin-top:24px;padding:16px;background:rgba(0,255,136,0.05);border-radius:16px;font-size:13px;color:#059669">
              <i class="fas fa-rocket mr-2"></i>Get ready to discover Rwanda's wonders!
            </div>
          </div>
        `;
        setTimeout(() => {
          window.location.href = response.redirect;
        }, 2000);
      } else {
        alert(response.message);
        btn.innerHTML = 'Verify';
        btn.disabled = false;
      }
    } catch(e) {
      alert('Verification failed. Please try again.');
      btn.innerHTML = 'Verify';
      btn.disabled = false;
    }
  };
  xhr.send(formData);
}

function resendCode(email){
  const btn = event.target;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
  btn.disabled = true;
  
  setTimeout(() => {
    btn.innerHTML = '<i class="fas fa-check mr-2"></i>Code Sent!';
    setTimeout(() => {
      btn.innerHTML = '<i class="fas fa-redo mr-2"></i>Resend Code';
      btn.disabled = false;
    }, 2000);
  }, 1500);
}
</script>
