<?php
$current = basename($_SERVER['PHP_SELF']);
function is_active($files) { return in_array($GLOBALS['current'], (array)$files) ? 'active' : ''; }
function is_open($files) { return in_array($GLOBALS['current'], (array)$files) ? 'open' : ''; }
?>
<div class="premium-sidebar" id="sidebar">

    
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="fas fa-mountain"></i>
        </div>
        <div class="brand-details">
            <h3>RwandaGo</h3>
            <span>Tourism Portal</span>
        </div>
    </div>
    
    <nav class="sidebar-navigation">
        <!-- Dashboard -->
        <div class="nav-group">
            <div class="nav-item <?php echo is_active(['dashboard.php']); ?>">
                <a href="dashboard.php" class="nav-link">
                    <div class="nav-icon">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <span class="nav-text">Dashboard</span>
                    <div class="nav-indicator"></div>
                </a>
            </div>
        </div>
        
        <!-- Tourism Management -->
        <div class="nav-group">
            <div class="group-header" onclick="toggleGroup(this)">
                <i class="fas fa-suitcase"></i>
                <span>Tourism Management</span>
                <i class="fas fa-chevron-down group-arrow"></i>
            </div>
            <div class="group-items">
                <div class="nav-item <?php echo is_active(['create-package.php']); ?>">
                    <a href="create-package.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <span class="nav-text">Create Package</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-packages.php']); ?>">
                    <a href="manage-packages.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <span class="nav-text">Manage Packages</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['create-holiday-package.php']); ?>">
                    <a href="create-holiday-package.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-sun"></i>
                        </div>
                        <span class="nav-text">Holiday Packages</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-tours.php']); ?>">
                    <a href="manage-tours.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <span class="nav-text">Tours</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Services & Bookings -->
        <div class="nav-group">
            <div class="group-header" onclick="toggleGroup(this)">
                <i class="fas fa-calendar-alt"></i>
                <span>Services & Bookings</span>
                <i class="fas fa-chevron-down group-arrow"></i>
            </div>
            <div class="group-items">
                <div class="nav-item <?php echo is_active(['manage-tour-bookings.php']); ?>">
                    <a href="manage-tour-bookings.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <span class="nav-text">Tour Bookings</span>
                        <?php 
                        try {
                            $pendingBookings = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=0")->fetchColumn();
                            if($pendingBookings > 0) echo '<span class="nav-badge">'.$pendingBookings.'</span>';
                        } catch(Exception $e) {}
                        ?>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-hotels.php']); ?>">
                    <a href="manage-hotels.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <span class="nav-text">Hotels</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-hotel-bookings.php']); ?>">
                    <a href="manage-hotel-bookings.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-bed"></i>
                        </div>
                        <span class="nav-text">Hotel Bookings</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-cars.php']); ?>">
                    <a href="manage-cars.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <span class="nav-text">Vehicle Rentals</span>
                    </a>
                </div>
            </div>
        </div>
        
        <!-- System Administration -->
        <div class="nav-group">
            <div class="group-header" onclick="toggleGroup(this)">
                <i class="fas fa-cogs"></i>
                <span>System Administration</span>
                <i class="fas fa-chevron-down group-arrow"></i>
            </div>
            <div class="group-items">
                <div class="nav-item <?php echo is_active(['manage-users.php']); ?>">
                    <a href="manage-users.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="nav-text">User Management</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-enquires.php']); ?>">
                    <a href="manage-enquires.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <span class="nav-text">Enquiries</span>
                        <?php 
                        try {
                            $newEnquiries = (int)$dbh->query("SELECT COUNT(*) FROM tblenquiry WHERE Status=0 OR Status IS NULL")->fetchColumn();
                            if($newEnquiries > 0) echo '<span class="nav-badge">'.$newEnquiries.'</span>';
                        } catch(Exception $e) {}
                        ?>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manageissues.php']); ?>">
                    <a href="manageissues.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <span class="nav-text">Issues & Support</span>
                        <?php 
                        try {
                            $pendingIssues = (int)$dbh->query("SELECT COUNT(*) FROM tblissues WHERE AdminRemark IS NULL")->fetchColumn();
                            if($pendingIssues > 0) echo '<span class="nav-badge">'.$pendingIssues.'</span>';
                        } catch(Exception $e) {}
                        ?>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-pages.php']); ?>">
                    <a href="manage-pages.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <span class="nav-text">Content Pages</span>
                    </a>
                </div>
                <div class="nav-item <?php echo is_active(['manage-partners.php']); ?>">
                    <a href="manage-partners.php" class="nav-link">
                        <div class="nav-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <span class="nav-text">Partners</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="sidebar-footer">
        <div class="footer-info">
            <div class="version">v2.1.0</div>
            <div class="copyright">&copy; 2024 RwandaGo</div>
        </div>
    </div>

    <style>
        .premium-sidebar {
            position: fixed;
            left: 0;
            top: 75px;
            width: 300px;
            height: calc(100vh - 75px);
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-right: 2px solid #e5e7eb;
            overflow-y: auto;
            z-index: 1500;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 20px rgba(0,0,0,0.08);
        }
        
        .premium-sidebar.collapsed {
            width: 70px;
        }
        

        
        .sidebar-brand {
            padding: 24px 20px;
            border-bottom: 2px solid #e5e7eb;
            background: white;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .brand-icon {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(34,197,94,0.3);
        }
        
        .brand-details h3 {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            color: #1f2937;
            line-height: 1.1;
        }
        
        .brand-details span {
            font-size: 12px;
            color: #6b7280;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .sidebar-navigation {
            padding: 20px 0;
        }
        
        .nav-group {
            margin-bottom: 24px;
        }
        
        .group-header {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #374151;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 0 25px 25px 0;
            margin-right: 20px;
        }
        
        .group-header:hover {
            background: #f0fdf4;
            color: #22c55e;
        }
        
        .group-header i:first-child {
            width: 20px;
            margin-right: 12px;
            font-size: 14px;
        }
        
        .group-header span {
            flex: 1;
        }
        
        .group-arrow {
            font-size: 10px;
            transition: transform 0.3s ease;
        }
        
        .group-header.active .group-arrow {
            transform: rotate(180deg);
        }
        
        .group-items {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease;
        }
        
        .group-header.active + .group-items {
            max-height: 500px;
        }
        
        .nav-item {
            margin-bottom: 4px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 20px 14px 40px;
            color: #6b7280;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            border-radius: 0 25px 25px 0;
            margin-right: 20px;
        }
        
        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            transition: all 0.3s ease;
            font-size: 16px;
        }
        
        .nav-text {
            font-size: 14px;
            font-weight: 600;
            flex: 1;
        }
        
        .nav-indicator {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #22c55e;
            border-radius: 0 4px 4px 0;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .nav-item.active .nav-link {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            color: #22c55e;
            font-weight: 700;
        }
        
        .nav-item.active .nav-icon {
            background: #22c55e;
            color: white;
            box-shadow: 0 4px 12px rgba(34,197,94,0.3);
        }
        
        .nav-item.active .nav-indicator {
            opacity: 1;
        }
        
        .nav-link:hover {
            background: #f0fdf4;
            color: #22c55e;
            transform: translateX(4px);
        }
        
        .nav-link:hover .nav-icon {
            background: #22c55e;
            color: white;
            transform: scale(1.05);
        }
        
        .nav-badge {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 12px;
            min-width: 20px;
            text-align: center;
            margin-left: 8px;
            box-shadow: 0 2px 8px rgba(239,68,68,0.4);
        }
        
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 16px 20px;
            background: #f8fafc;
            border-top: 1px solid #e5e7eb;
        }
        
        .footer-info {
            text-align: center;
        }
        
        .version {
            font-size: 11px;
            color: #22c55e;
            font-weight: 600;
        }
        
        .copyright {
            font-size: 10px;
            color: #9ca3af;
            margin-top: 2px;
        }
        
        .premium-sidebar::-webkit-scrollbar { width: 6px; }
        .premium-sidebar::-webkit-scrollbar-track { background: #f1f5f9; }
        .premium-sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #22c55e, #16a34a);
            border-radius: 3px;
        }
        .premium-sidebar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #16a34a, #15803d);
        }
        
        @media (max-width: 1024px) {
            .premium-sidebar {
                width: 280px;
            }

        }
        
        @media (max-width: 768px) {
            .premium-sidebar {
                width: 260px;
                transform: translateX(-100%);
                z-index: 2500;
            }
            .premium-sidebar.mobile-open {
                transform: translateX(0);
            }
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 2000;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }
            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }
        
        @media (max-width: 480px) {
            .premium-sidebar {
                width: 240px;
            }
            .brand-details h3 {
                font-size: 16px;
            }
            .nav-text {
                font-size: 13px;
            }
            .group-header {
                font-size: 12px;
            }
        }
    </style>

    <script>

        
        function toggleGroup(header) {
            header.classList.toggle('active');
            const items = header.nextElementSibling;
            
            if (header.classList.contains('active')) {
                items.style.maxHeight = items.scrollHeight + 'px';
            } else {
                items.style.maxHeight = '0';
            }
        }
        
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (window.innerWidth <= 768) {
                // Mobile behavior
                sidebar.classList.toggle('mobile-open');
                if (overlay) overlay.classList.toggle('active');
            } else {
                // Desktop behavior
                sidebar.classList.toggle('collapsed');
                if (sidebar.classList.contains('collapsed')) {
                    if (mainContent) mainContent.style.marginLeft = '70px';
                } else {
                    if (mainContent) mainContent.style.marginLeft = '300px';
                }
            }
        }
        
        // Auto-open active groups
        document.addEventListener('DOMContentLoaded', function() {
            // Add mobile overlay
            if (!document.querySelector('.sidebar-overlay')) {
                const overlay = document.createElement('div');
                overlay.className = 'sidebar-overlay';
                overlay.onclick = toggleSidebar;
                document.body.appendChild(overlay);
            }
            
            const activeItems = document.querySelectorAll('.nav-item.active');
            activeItems.forEach(item => {
                const group = item.closest('.nav-group');
                if (group) {
                    const header = group.querySelector('.group-header');
                    if (header) {
                        toggleGroup(header);
                    }
                }
            });
        });
        
        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.querySelector('.main-content');
            const overlay = document.querySelector('.sidebar-overlay');
            
            if (window.innerWidth > 768) {
                sidebar.classList.remove('mobile-open');
                if (overlay) overlay.classList.remove('active');
                if (mainContent && !sidebar.classList.contains('collapsed')) {
                    mainContent.style.marginLeft = '300px';
                }
            } else {
                if (mainContent) mainContent.style.marginLeft = '0';
            }
        });
    </script>
</div>