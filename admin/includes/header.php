<?php $adminUser = isset($_SESSION['alogin']) ? htmlentities($_SESSION['alogin']) : 'Administrator'; ?>
<div class="premium-header">
  <div class="header-container">
    <div class="brand-area">
      <button class="mobile-menu-btn" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
      </button>
      <div class="brand-logo">
        <div class="logo-icon">
          <i class="fas fa-mountain"></i>
        </div>
        <div class="brand-text">
          <h1>RwandaGo & Safaris</h1>
          <span>Tourism Management Portal</span>
        </div>
      </div>
    </div>
    
    <div class="search-area">
      <div class="advanced-search">
        <div class="search-icon">
          <i class="fas fa-search"></i>
        </div>
        <input type="text" placeholder="Search packages, bookings, users..." class="search-input" />
        <div class="search-filter" onclick="toggleSearchFilter()">
          <i class="fas fa-filter"></i>
        </div>
      </div>
      <div class="search-dropdown" id="searchFilter">
        <div class="filter-item">All Content</div>
        <div class="filter-item">Packages</div>
        <div class="filter-item">Bookings</div>
        <div class="filter-item">Users</div>
      </div>
    </div>
    
    <div class="actions-area">
      <div class="quick-actions">
        <div class="action-item" title="Messages">
          <a href="manage-enquires.php" class="action-link">
            <i class="fas fa-envelope"></i>
            <span class="action-badge">5</span>
          </a>
        </div>
        <div class="action-item" title="Notifications">
          <a href="manage-tour-bookings.php" class="action-link">
            <i class="fas fa-bell"></i>
            <span class="action-badge">2</span>
          </a>
        </div>
        <div class="action-item" title="Quick Add">
          <div class="action-link" onclick="toggleQuickAdd()">
            <i class="fas fa-plus"></i>
          </div>
          <div class="quick-dropdown" id="quickAdd">
            <a href="create-package.php" class="quick-item">
              <i class="fas fa-suitcase"></i>
              <span>New Package</span>
            </a>
            <a href="create-hotel.php" class="quick-item">
              <i class="fas fa-bed"></i>
              <span>Add Hotel</span>
            </a>
            <a href="create-car.php" class="quick-item">
              <i class="fas fa-car"></i>
              <span>Add Vehicle</span>
            </a>
          </div>
        </div>
      </div>
      
      <div class="user-profile" onclick="toggleUserMenu()">
        <div class="profile-avatar">
          <img src="images/User-icon.png" alt="Admin" />
          <div class="status-dot"></div>
        </div>
        <div class="profile-info">
          <span class="profile-name"><?php echo $adminUser; ?></span>
          <span class="profile-role">System Administrator</span>
        </div>
        <div class="profile-arrow">
          <i class="fas fa-chevron-down"></i>
        </div>
        <div class="profile-dropdown" id="userMenu">
          <div class="profile-header">
            <img src="images/User-icon.png" alt="Admin" />
            <div>
              <div class="dropdown-name"><?php echo $adminUser; ?></div>
              <div class="dropdown-email">admin@rwandago.com</div>
            </div>
          </div>
          <div class="profile-divider"></div>
          <a href="profile.php" class="profile-item">
            <i class="fas fa-user"></i>
            <span>My Profile</span>
          </a>
          <a href="change-password.php" class="profile-item">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
          </a>
          <a href="#" class="profile-item">
            <i class="fas fa-moon"></i>
            <span>Dark Mode</span>
          </a>
          <div class="profile-divider"></div>
          <a href="logout.php" class="profile-item logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Sign Out</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
.premium-header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  height: 75px;
  background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
  border-bottom: 2px solid #e5e7eb;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  z-index: 2000;
  backdrop-filter: blur(10px);
}

.header-container {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 100%;
  padding: 0 24px;
  max-width: 1400px;
  margin: 0 auto;
}

.brand-area {
  display: flex;
  align-items: center;
}

.brand-logo {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-icon {
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg, #22c55e, #16a34a);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 20px;
  box-shadow: 0 4px 12px rgba(34,197,94,0.3);
}

.brand-text h1 {
  font-size: 22px;
  font-weight: 800;
  margin: 0;
  color: #1f2937;
  line-height: 1.1;
}

.brand-text span {
  font-size: 12px;
  color: #6b7280;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.search-area {
  flex: 1;
  max-width: 500px;
  margin: 0 32px;
  position: relative;
}

.advanced-search {
  position: relative;
  display: flex;
  align-items: center;
  background: white;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  overflow: hidden;
  transition: all 0.3s ease;
}

.advanced-search:focus-within {
  border-color: #22c55e;
  box-shadow: 0 0 0 4px rgba(34,197,94,0.1);
}

.search-icon {
  padding: 0 16px;
  color: #9ca3af;
  font-size: 16px;
}

.search-input {
  flex: 1;
  height: 44px;
  border: none;
  outline: none;
  font-size: 15px;
  color: #1f2937;
}

.search-filter {
  padding: 0 16px;
  color: #6b7280;
  cursor: pointer;
  border-left: 1px solid #e5e7eb;
  transition: all 0.2s ease;
}

.search-filter:hover {
  color: #22c55e;
  background: #f0fdf4;
}

.search-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  margin-top: 4px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.3s ease;
}

.search-dropdown.active {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.filter-item {
  padding: 12px 16px;
  cursor: pointer;
  transition: all 0.2s ease;
  font-size: 14px;
  color: #374151;
}

.filter-item:hover {
  background: #f0fdf4;
  color: #22c55e;
}

.actions-area {
  display: flex;
  align-items: center;
  gap: 20px;
}

.quick-actions {
  display: flex;
  gap: 8px;
}

.action-item {
  position: relative;
}

.action-link {
  width: 44px;
  height: 44px;
  background: white;
  border: 2px solid #e5e7eb;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #6b7280;
  text-decoration: none;
  transition: all 0.3s ease;
  font-size: 16px;
  cursor: pointer;
}

.action-link:hover {
  background: #22c55e;
  color: white;
  border-color: #22c55e;
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(34,197,94,0.3);
}

.action-badge {
  position: absolute;
  top: -6px;
  right: -6px;
  background: linear-gradient(135deg, #ef4444, #dc2626);
  color: white;
  font-size: 10px;
  font-weight: 700;
  padding: 2px 6px;
  border-radius: 10px;
  min-width: 18px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(239,68,68,0.4);
}

.quick-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  margin-top: 8px;
  min-width: 200px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.3s ease;
}

.quick-dropdown.active {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.quick-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  color: #374151;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 14px;
}

.quick-item:hover {
  background: #f0fdf4;
  color: #22c55e;
}

.user-profile {
  position: relative;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 8px 16px;
  background: white;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.user-profile:hover {
  border-color: #22c55e;
  box-shadow: 0 4px 12px rgba(34,197,94,0.1);
}

.profile-avatar {
  position: relative;
  width: 40px;
  height: 40px;
}

.profile-avatar img {
  width: 100%;
  height: 100%;
  border-radius: 8px;
  object-fit: cover;
}

.status-dot {
  position: absolute;
  bottom: -2px;
  right: -2px;
  width: 12px;
  height: 12px;
  background: #22c55e;
  border: 2px solid white;
  border-radius: 50%;
}

.profile-info {
  display: flex;
  flex-direction: column;
}

.profile-name {
  font-size: 15px;
  font-weight: 700;
  color: #1f2937;
  line-height: 1.1;
}

.profile-role {
  font-size: 12px;
  color: #6b7280;
  font-weight: 500;
}

.profile-arrow {
  color: #9ca3af;
  font-size: 12px;
  transition: transform 0.3s ease;
}

.user-profile.active .profile-arrow {
  transform: rotate(180deg);
}

.profile-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  background: white;
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
  margin-top: 8px;
  min-width: 280px;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  transition: all 0.3s ease;
}

.profile-dropdown.active {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
}

.profile-header {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 16px;
  background: #f8fafc;
  border-radius: 12px 12px 0 0;
}

.profile-header img {
  width: 48px;
  height: 48px;
  border-radius: 8px;
}

.dropdown-name {
  font-size: 16px;
  font-weight: 700;
  color: #1f2937;
}

.dropdown-email {
  font-size: 13px;
  color: #6b7280;
}

.profile-divider {
  height: 1px;
  background: #e5e7eb;
  margin: 8px 0;
}

.profile-item {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 16px;
  color: #374151;
  text-decoration: none;
  transition: all 0.2s ease;
  font-size: 14px;
}

.profile-item:hover {
  background: #f0fdf4;
  color: #22c55e;
}

.profile-item.logout:hover {
  background: #fef2f2;
  color: #ef4444;
}

@media (max-width: 1024px) {
  .search-area { max-width: 300px; }
  .brand-text span { font-size: 10px; }
}

@media (max-width: 768px) {
  .premium-header { height: 60px; }
  .header-container { padding: 0 12px; }
  .search-area { display: none; }
  .brand-text { display: none; }
  .profile-info { display: none; }
  .actions-area { gap: 8px; }
  .action-link { width: 36px; height: 36px; font-size: 14px; }
  .user-profile { padding: 6px 12px; }
  .logo-icon { width: 36px; height: 36px; font-size: 16px; }
  .brand-logo { gap: 8px; }
}

@media (max-width: 480px) {
  .premium-header { height: 55px; }
  .header-container { padding: 0 8px; }
  .quick-actions { display: none; }
  .user-profile { padding: 4px 8px; }
  .logo-icon { width: 32px; height: 32px; font-size: 14px; }
}

.mobile-menu-btn {
  display: none;
  width: 40px;
  height: 40px;
  background: #22c55e;
  border: none;
  border-radius: 8px;
  color: white;
  font-size: 16px;
  margin-right: 12px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.mobile-menu-btn:hover {
  background: #16a34a;
  transform: scale(1.05);
}

@media (max-width: 768px) {
  .mobile-menu-btn {
    display: flex;
    align-items: center;
    justify-content: center;
  }
}
</style>

<script>
function toggleSearchFilter() {
  const dropdown = document.getElementById('searchFilter');
  dropdown.classList.toggle('active');
}

function toggleQuickAdd() {
  const dropdown = document.getElementById('quickAdd');
  dropdown.classList.toggle('active');
}

function toggleUserMenu() {
  const dropdown = document.getElementById('userMenu');
  const profile = document.querySelector('.user-profile');
  dropdown.classList.toggle('active');
  profile.classList.toggle('active');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
  if (!e.target.closest('.search-area')) {
    document.getElementById('searchFilter').classList.remove('active');
  }
  if (!e.target.closest('.action-item')) {
    document.getElementById('quickAdd').classList.remove('active');
  }
  if (!e.target.closest('.user-profile')) {
    document.getElementById('userMenu').classList.remove('active');
    document.querySelector('.user-profile').classList.remove('active');
  }
});
</script>