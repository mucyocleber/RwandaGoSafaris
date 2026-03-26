<style>
  .site-footer{background:linear-gradient(135deg,rgba(0,0,0,0.95),rgba(10,74,10,0.9));backdrop-filter:blur(20px);color:#fff;position:relative;overflow:hidden}
  .site-footer::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.1) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.1) 0%, transparent 50%);pointer-events:none}
  .site-footer .wrap{max-width:1400px;margin:0 auto;padding:60px 20px;display:grid;grid-template-columns:1.5fr 1fr 1fr 1.2fr;gap:40px;position:relative;z-10}
  .f-brand{display:flex;align-items:flex-start;gap:16px}
  .f-brand-logo{width:48px;height:48px;background:linear-gradient(135deg,#22c55e,#16a34a);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 8px 25px rgba(34,197,94,0.3)}
  .f-brand-logo svg{width:28px;height:28px;filter:drop-shadow(0 2px 4px rgba(0,0,0,0.3))}
  .f-brand-info h4{margin:0 0 4px 0;font-size:24px;font-weight:900;background:linear-gradient(135deg,#fff,#00ff88);-webkit-background-clip:text;-webkit-text-fill-color:transparent}
  .f-brand-info .tagline{font-size:12px;color:rgba(255,255,255,0.7);text-transform:uppercase;letter-spacing:1px;margin-bottom:12px}
  .f-text{font-size:14px;color:rgba(255,255,255,0.8);margin-top:12px;line-height:1.7}
  .f-col h5{margin:0 0 20px 0;font-size:16px;color:#00ff88;text-transform:uppercase;letter-spacing:1px;font-weight:800;text-shadow:0 0 10px rgba(0,255,136,0.3)}
  .f-col a{display:flex;align-items:center;color:rgba(255,255,255,0.8);text-decoration:none;font-size:14px;margin:8px 0;padding:8px 0;transition:all 0.3s ease;border-radius:8px}
  .f-col a:hover{color:#00ff88;transform:translateX(4px)}
  .f-col a i{width:20px;margin-right:8px;text-align:center}
  .contact-info{space-y:12px}
  .contact-item{display:flex;align-items:center;margin:12px 0;padding:12px;background:rgba(255,255,255,0.05);border-radius:12px;border:1px solid rgba(255,255,255,0.1);transition:all 0.3s ease}
  .contact-item:hover{background:rgba(0,255,136,0.1);border-color:rgba(0,255,136,0.3);transform:translateY(-2px)}
  .contact-item i{width:40px;height:40px;background:rgba(0,255,136,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;margin-right:12px;color:#00ff88}
  .contact-item div{flex:1}
  .contact-item .label{font-size:12px;color:rgba(255,255,255,0.6);text-transform:uppercase;letter-spacing:0.5px}
  .contact-item .value{font-size:14px;color:#fff;font-weight:600;margin-top:2px}
  .contact-item a{color:#00ff88;text-decoration:none;font-weight:600}
  .contact-item a:hover{text-decoration:underline}
  .f-social{display:flex;gap:12px;margin-top:20px}
  .f-social a{width:44px;height:44px;border-radius:12px;background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.8);text-decoration:none;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);flex-shrink:0}
  .f-social a:hover{background:rgba(0,255,136,0.2);border-color:#00ff88;color:#00ff88;transform:translateY(-2px) scale(1.05);box-shadow:0 8px 25px rgba(0,255,136,0.3)}
  .newsletter{margin-top:20px}
  .newsletter-form{display:flex;gap:8px;margin-top:12px}
  .newsletter input{flex:1;min-width:0;background:rgba(255,255,255,0.1);backdrop-filter:blur(10px);border:2px solid rgba(255,255,255,0.2);border-radius:16px;padding:14px 16px;color:#fff;outline:none;font-size:14px;transition:all 0.3s ease}
  .newsletter input:focus{border-color:#00ff88;box-shadow:0 0 20px rgba(0,255,136,0.2)}
  .newsletter input::placeholder{color:rgba(255,255,255,0.5)}
  .newsletter button{border:none;border-radius:16px;background:linear-gradient(135deg,#00ff88,#22c55e);color:#000;font-weight:700;padding:14px 20px;cursor:pointer;font-size:14px;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);position:relative;overflow:hidden}
  .newsletter button::before{content:'';position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.2),transparent);transform:translateX(-100%);transition:transform 0.5s}
  .newsletter button:hover::before{transform:translateX(100%)}
  .newsletter button:hover{transform:translateY(-2px);box-shadow:0 8px 25px rgba(0,255,136,0.4)}
  .copyright{border-top:1px solid rgba(255,255,255,0.1);padding:24px 20px;font-size:13px;display:flex;justify-content:space-between;align-items:center;gap:20px;position:relative;z-10}
  .copyright .left{display:flex;align-items:center;gap:16px}
  .copyright .logo-mini{width:32px;height:32px;background:linear-gradient(135deg,#00ff88,#22c55e);border-radius:8px;display:flex;align-items:center;justify-content:center}
  .copyright .links{display:flex;gap:20px}
  .copyright .links a{color:rgba(255,255,255,0.7);text-decoration:none;transition:all 0.3s ease;padding:4px 8px;border-radius:6px}
  .copyright .links a:hover{color:#00ff88;background:rgba(0,255,136,0.1)}
  .stats-bar{background:rgba(0,255,136,0.1);backdrop-filter:blur(10px);border:1px solid rgba(0,255,136,0.2);border-radius:16px;padding:20px;margin-bottom:30px;display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:20px;text-align:center}
  .stat-item .number{font-size:24px;font-weight:900;color:#00ff88;margin-bottom:4px}
  .stat-item .label{font-size:12px;color:rgba(255,255,255,0.7);text-transform:uppercase;letter-spacing:0.5px}
  @media(max-width:1200px){.site-footer .wrap{grid-template-columns:1fr 1fr;gap:32px}}
  @media(max-width:768px){.site-footer .wrap{grid-template-columns:1fr;gap:24px;padding:40px 16px}.newsletter-form{flex-direction:column}.copyright{flex-direction:column;gap:16px;text-align:center;padding:20px 16px}.stats-bar{grid-template-columns:repeat(2,1fr);gap:16px}.f-social{flex-wrap:wrap;justify-content:center}.contact-item{margin:8px 0;padding:10px}.f-text{font-size:13px}body{padding-bottom:0!important}}
  @media(max-width:480px){.site-footer .wrap{padding:30px 12px}.stats-bar{grid-template-columns:1fr;gap:12px}.f-brand{flex-direction:column;text-align:center;gap:12px}.f-brand-info h4{font-size:20px}.newsletter input{font-size:16px;padding:12px}.newsletter button{padding:12px 16px;font-size:13px}.copyright{padding:16px 12px}.copyright .links{flex-direction:column;gap:12px}html,body{min-height:100vh}body{margin:0;padding-bottom:0!important}}
</style>
<footer class="site-footer">
  <div class="wrap">
    <!-- Stats Bar -->
    <div class="stats-bar" style="grid-column:1/-1">
      <div class="stat-item">
        <div class="number">500+</div>
        <div class="label">Happy Travelers</div>
      </div>
      <div class="stat-item">
        <div class="number">50+</div>
        <div class="label">Tour Packages</div>
      </div>
      <div class="stat-item">
        <div class="number">25+</div>
        <div class="label">Partner Hotels</div>
      </div>
      <div class="stat-item">
        <div class="number">24/7</div>
        <div class="label">Support</div>
      </div>
      <div class="stat-item">
        <div class="number">5★</div>
        <div class="label">Rating</div>
      </div>
    </div>

    <!-- Brand Section -->
    <div>
      <div class="f-brand">
        <div class="f-brand-logo">
          <svg viewBox="0 0 100 100" fill="#fff">
            <circle cx="50" cy="50" r="45" fill="#22c55e"/>
            <path d="M20 60 Q35 45 50 60 Q65 45 80 60 L80 85 Q50 75 20 85 Z" fill="#16a34a"/>
            <circle cx="50" cy="30" r="12" fill="#E2B04C"/>
            <path d="M30 70 Q50 80 70 70" stroke="#ffffff" stroke-width="3" fill="none" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="f-brand-info">
          <h4>RwandaGo & Safaris</h4>
          <div class="tagline">Land of a Thousand Hills</div>
        </div>
      </div>
      <p class="f-text">We craft unforgettable travel experiences in Rwanda's breathtaking landscapes. From gorilla trekking adventures to luxury safari experiences, cultural immersions to lakeside retreats—we connect you with Rwanda's natural beauty, rich heritage, and warm hospitality.</p>
      <div class="f-social">
        <a href="https://wa.me/250788437263" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="tel:+250788437263" aria-label="Phone"><i class="fas fa-phone"></i></a>
        <a href="mailto:info@rwandago.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
        <a href="https://www.facebook.com/RwandaGo-Safaris" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="https://www.instagram.com/rwandagosafaris" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://twitter.com/rwandagosafaris" target="_blank" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
        <a href="https://www.tiktok.com/@rwandagosafaris" target="_blank" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
        <a href="https://www.linkedin.com/company/rwandagosafaris" target="_blank" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="f-col">
      <h5>Explore Rwanda</h5>
      <a href="package-list.php"><i class="fas fa-map-location-dot"></i>Tour Packages</a>
      <a href="hotel-list.php"><i class="fas fa-bed"></i>Hotels & Lodges</a>
      <a href="car-list.php"><i class="fas fa-car"></i>Car Rentals</a>
      <a href="page.php?type=aboutus"><i class="fas fa-info-circle"></i>About Rwanda</a>
    </div>

    <!-- Contact Information -->
    <div class="f-col">
      <h5>Contact Info</h5>
      <div class="contact-info">
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <div>
            <div class="label">Call Us</div>
            <div class="value">
              <a href="tel:+250788437263">+250 788 437 263</a><br>
            </div>
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-envelope"></i>
          <div>
            <div class="label">Email</div>
            <div class="value">
              <a href="mailto:info@rwandago.com">rwandagosafaris@gmail.com</a>
            </div>
          </div>
        </div>
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <div>
            <div class="label">Location</div>
            <div class="value">Kigali, Rwanda</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Newsletter -->
    <div class="f-col">
      <h5>Stay Connected</h5>
      <p class="f-text">Get exclusive travel deals, Rwanda insights, and adventure inspiration delivered to your inbox.</p>
      <div class="newsletter">
        <button type="button" onclick="openFeedbackModal()" style="width:100%;background:linear-gradient(135deg,#00ff88,#22c55e);color:#000;font-weight:700;padding:14px 20px;border:none;border-radius:16px;cursor:pointer;font-size:14px;transition:all 0.3s ease">
          <i class="fas fa-comment-dots"></i> Share Feedback
        </button>
      </div>
    </div>
  </div>
  
  <div class="copyright">
    <div class="left">
      <div class="logo-mini">
        <i class="fas fa-mountain" style="color:#000;font-size:16px"></i>
      </div>
      <div>&copy; <?php echo date('Y'); ?> RwandaGo & Safaris. All rights reserved.</div>
    </div>
    <div class="links">
      <a href="page.php?type=privacy">Privacy Policy</a>
      <a href="page.php?type=terms">Terms of Service</a>
      <a href="page.php?type=contact">Support</a>
    </div>
  </div>
</footer>

<!-- Feedback Modal -->
<div id="feedbackModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.7);z-index:9999;padding:20px;overflow-y:auto" onclick="if(event.target===this) closeFeedbackModal()">
  <div style="max-width:500px;margin:40px auto;background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 25px 50px rgba(0,0,0,0.3)">
    <div style="background:linear-gradient(135deg,#22c55e,#16a34a);padding:24px;color:#fff;position:relative">
      <h3 style="margin:0;font-size:24px;font-weight:700"><i class="fas fa-comment-dots" style="margin-right:8px"></i>Share Feedback</h3>
      <p style="margin:8px 0 0;opacity:0.9;font-size:14px">Tell us about your experience</p>
      <button onclick="closeFeedbackModal()" style="position:absolute;top:20px;right:20px;background:rgba(255,255,255,0.2);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:18px"><i class="fas fa-times"></i></button>
    </div>
    <form id="feedbackForm" style="padding:24px">
      <div style="margin-bottom:16px">
        <label style="display:block;font-weight:600;margin-bottom:8px;color:#374151">Your Name</label>
        <input type="text" name="name" required style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:12px;font-size:15px;outline:none;transition:all 0.3s" onfocus="this.style.borderColor='#22c55e'" onblur="this.style.borderColor='#e5e7eb'" placeholder="Enter your name">
      </div>
      <div style="margin-bottom:16px">
        <label style="display:block;font-weight:600;margin-bottom:8px;color:#374151">Email Address</label>
        <input type="email" name="email" required style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:12px;font-size:15px;outline:none;transition:all 0.3s" onfocus="this.style.borderColor='#22c55e'" onblur="this.style.borderColor='#e5e7eb'" placeholder="your@email.com">
      </div>
      <div style="margin-bottom:20px">
        <label style="display:block;font-weight:600;margin-bottom:8px;color:#374151">Message</label>
        <textarea name="message" required rows="4" style="width:100%;padding:12px 16px;border:2px solid #e5e7eb;border-radius:12px;font-size:15px;outline:none;transition:all 0.3s;resize:vertical" onfocus="this.style.borderColor='#22c55e'" onblur="this.style.borderColor='#e5e7eb'" placeholder="Share your ideas, comments, or questions..."></textarea>
      </div>
      <button type="submit" style="width:100%;padding:14px;background:linear-gradient(135deg,#22c55e,#16a34a);color:#fff;border:none;border-radius:12px;font-size:16px;font-weight:600;cursor:pointer;transition:all 0.3s" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(34,197,94,0.4)'" onmouseout="this.style.transform='';this.style.boxShadow=''"><i class="fas fa-paper-plane" style="margin-right:8px"></i>Post Feedback</button>
    </form>
  </div>
</div>

<script>
function openFeedbackModal() {
  document.getElementById('feedbackModal').style.display = 'block';
  document.body.style.overflow = 'hidden';
}

function closeFeedbackModal() {
  document.getElementById('feedbackModal').style.display = 'none';
  document.body.style.overflow = 'auto';
}

document.getElementById('feedbackForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = this.querySelector('button[type="submit"]');
  const originalText = btn.innerHTML;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  btn.disabled = true;
  
  const formData = new FormData(this);
  formData.append('action', 'add');
  
  try {
    const response = await fetch('feedback-handler.php', {
      method: 'POST',
      body: formData
    });
    const data = await response.json();
    
    if (data.success) {
      btn.innerHTML = '<i class="fas fa-check"></i> Thank You!';
      btn.style.background = 'linear-gradient(135deg,#10b981,#059669)';
      this.reset();
      setTimeout(() => {
        closeFeedbackModal();
        btn.innerHTML = originalText;
        btn.style.background = '';
        btn.disabled = false;
      }, 2000);
    } else {
      btn.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error';
      setTimeout(() => {
        btn.innerHTML = originalText;
        btn.disabled = false;
      }, 2000);
    }
  } catch (error) {
    btn.innerHTML = '<i class="fas fa-exclamation-circle"></i> Error';
    setTimeout(() => {
      btn.innerHTML = originalText;
      btn.disabled = false;
    }, 2000);
  }
});
</script>