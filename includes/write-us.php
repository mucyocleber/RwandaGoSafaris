<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
error_reporting(0);
if(isset($_POST['submit'])){
  $issue = $_POST['issue'];
  $description = $_POST['description'];
  $email = $_SESSION['login'];
  $sql = "INSERT INTO tblissues(UserEmail,Issue,Description) VALUES(:email,:issue,:description)";
  $query = $dbh->prepare($sql);
  $query->bindParam(':issue',$issue,PDO::PARAM_STR);
  $query->bindParam(':description',$description,PDO::PARAM_STR);
  $query->bindParam(':email',$email,PDO::PARAM_STR);
  $query->execute();
  $last = $dbh->lastInsertId();
  $_SESSION['msg'] = $last ? 'Info successfully submitted' : 'Something went wrong. Please try again.';
  echo "<script>document.location='thankyou.php';</script>"; exit;
}
?>
<style>
  :root{ --primary:#16a34a; --primary-700:#15803d; --muted:#64748b; --ring:#e5e7eb; --bg:#ffffff; }
  .x-modal{position:fixed;inset:0;display:none;z-index:1050}
  .x-modal.active{display:block}
  .x-overlay{position:absolute;inset:0;background:rgba(0,0,0,.5)}
  .x-dialog{position:relative;display:flex;align-items:center;justify-content:center;min-height:100%}
  .x-card{background:#fff;border-radius:16px;box-shadow:0 20px 50px rgba(0,0,0,.2);width:100%;max-width:520px;margin:20px;padding:24px}
  .x-close{position:absolute;top:10px;right:10px;border:none;background:transparent;font-size:22px;line-height:1;cursor:pointer;color:#6b7280}
  .x-title{margin:0 24px 16px 0;font-weight:800;font-size:22px;}
  .x-field{margin-bottom:12px}
  .x-label{display:block;font-size:13px;color:#111827;margin-bottom:6px;font-weight:600}
  .x-input, .x-select, .x-textarea{width:100%;padding:10px 12px;border:1px solid var(--ring);border-radius:10px;font-size:14px;outline:none}
  .x-input:focus, .x-select:focus, .x-textarea:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(34,197,94,.2)}
  .x-textarea{min-height:90px;resize:vertical}
  .x-actions{display:flex;align-items:center;justify-content:flex-end;margin-top:16px;gap:10px}
  .btn{display:inline-flex;align-items:center;justify-content:center;border:none;border-radius:999px;padding:10px 16px;cursor:pointer;font-weight:700}
  .btn-primary{background:var(--primary);color:#fff}
  .btn-primary:hover{background:var(--primary-700)}
  .btn-ghost{background:#f8fafc;color:#0f172a;border:1px solid #e2e8f0}
  @media (max-width:480px){ .x-card{margin:0 12px;border-radius:14px;padding:20px} }
</style>

<div id="myModal3" class="x-modal" role="dialog" aria-modal="true" aria-labelledby="helpTitle" aria-hidden="true">
  <div class="x-overlay" data-close-modal></div>
  <div class="x-dialog">
    <div class="x-card">
      <button class="x-close" type="button" aria-label="Close" data-close-modal>&times;</button>
      <h3 id="helpTitle" class="x-title">How can we help you?</h3>
      <form name="help" method="post" novalidate>
        <div class="x-field">
          <label class="x-label" for="issue">Issue</label>
          <select id="issue" name="issue" class="x-select" required>
            <option value="">Select Issue</option>
            <option value="Booking Issues">Booking Issues</option>
            <option value="Cancellation">Cancellation</option>
            <option value="Refund">Refund</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="x-field">
          <label class="x-label" for="desc">Description</label>
          <textarea id="desc" class="x-textarea" name="description" placeholder="Describe your issue" required></textarea>
        </div>
        <div class="x-actions">
          <button type="button" class="btn btn-ghost" data-close-modal>Cancel</button>
          <button type="submit" name="submit" class="btn btn-primary">Submit</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function(){
  function openModal(id){ var el=document.getElementById(id.replace('#','')); if(el){ el.classList.add('active'); el.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; } }
  function closeModal(el){ var m = el.closest('.x-modal'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } }
  document.addEventListener('click',function(e){
    var t=e.target; var tgt=t.getAttribute('data-target') || (t.closest('[data-target]') && t.closest('[data-target]').getAttribute('data-target'));
    var tog=t.getAttribute('data-toggle') || (t.closest('[data-toggle]') && t.closest('[data-toggle]').getAttribute('data-toggle'));
    if(tog==='modal' && (tgt==='#myModal3')){ e.preventDefault(); openModal('#myModal3'); return; }
    if(t.hasAttribute('data-close-modal') || (t.classList.contains('x-overlay'))){ e.preventDefault(); closeModal(t); }
  });
  document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ var m=document.querySelector('.x-modal.active'); if(m){ m.classList.remove('active'); m.setAttribute('aria-hidden','true'); document.body.style.overflow=''; } } });
})();
</script>
