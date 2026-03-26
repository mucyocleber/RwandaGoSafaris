<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0) { 
    header('location:index.php');
    exit;
}

// Lightweight live update endpoint (AJAX pulse)
if (isset($_GET['pulse'])) {
    header('Content-Type: application/json');
    $out = [ 'counts' => [], 'events' => [] ];
    try {
        // Counts (use COUNT(*) for efficiency)
        $out['counts']['users'] = (int)$dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();
        $out['counts']['issues'] = (int)$dbh->query("SELECT COUNT(*) FROM tblissues")->fetchColumn();
        $out['counts']['packages'] = (int)$dbh->query("SELECT COUNT(*) FROM tbltourpackages")->fetchColumn();
        $out['counts']['enquiries'] = (int)$dbh->query("SELECT COUNT(*) FROM tblenquiry")->fetchColumn();
        $out['counts']['enquiries_new'] = (int)$dbh->query("SELECT COUNT(*) FROM tblenquiry WHERE (Status IS NULL OR Status='' OR Status=0)")->fetchColumn();
        $out['counts']['bookings'] = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking")->fetchColumn();
        $out['counts']['bookings_pending'] = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE (status IS NULL OR status='' OR status=0)")->fetchColumn();
        $out['counts']['bookings_confirmed'] = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=1")->fetchColumn();
        $out['counts']['bookings_cancelled'] = (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=2")->fetchColumn();
        $out['counts']['tours'] = (int)$dbh->query("SELECT COUNT(*) FROM tbltours")->fetchColumn();
        $out['counts']['hotels'] = (int)$dbh->query("SELECT COUNT(*) FROM tblhotels")->fetchColumn();
        $out['counts']['cars'] = (int)$dbh->query("SELECT COUNT(*) FROM tblcarrental")->fetchColumn();
        $out['counts']['partners'] = (int)$dbh->query("SELECT COUNT(*) FROM tblpartners")->fetchColumn();
        $out['counts']['car_bookings'] = (int)$dbh->query("SELECT COUNT(*) FROM tblcarbooking")->fetchColumn();
        $out['counts']['hotel_bookings'] = (int)$dbh->query("SELECT COUNT(*) FROM tblhotelbooking")->fetchColumn();
        $out['counts']['pages'] = (int)$dbh->query("SELECT COUNT(*) FROM tblpages")->fetchColumn();
        $out['counts']['holiday_packages'] = (int)$dbh->query("SELECT COUNT(*) FROM tbltourpackages WHERE PackageType='Holiday'")->fetchColumn();

        // Events feed: latest activities from bookings, enquiries, issues
        $events = [];
        // Latest tour bookings
        $stmt = $dbh->query("SELECT BookingId, RegDate as T, 'booking' as K, status FROM tblbooking ORDER BY RegDate DESC LIMIT 5");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $events[] = [
                'time' => $r['T'],
                'type' => 'booking',
                'title' => 'New/Updated Tour Booking #'.$r['BookingId'],
                'url' => 'manage-tour-bookings.php',
                'status' => (string)$r['status']
            ];
        }
        // Latest hotel bookings
        $stmt = $dbh->query("SELECT BookingId, CreationDate as T, 'hotel_booking' as K, BookingStatus as status FROM tblhotelbooking ORDER BY CreationDate DESC LIMIT 5");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $events[] = [
                'time' => $r['T'],
                'type' => 'hotel_booking',
                'title' => 'Hotel Booking #'.$r['BookingId'],
                'url' => 'manage-hotel-bookings.php',
                'status' => (string)$r['status']
            ];
        }
        // Latest enquiries
        $stmt = $dbh->query("SELECT id, PostingDate as T FROM tblenquiry ORDER BY PostingDate DESC LIMIT 5");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $events[] = [
                'time' => $r['T'],
                'type' => 'enquiry',
                'title' => 'New Enquiry #'.$r['id'],
                'url' => 'manage-enquires.php'
            ];
        }
        // Latest issues
        $stmt = $dbh->query("SELECT id, PostingDate as T FROM tblissues ORDER BY PostingDate DESC LIMIT 5");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $events[] = [
                'time' => $r['T'],
                'type' => 'issue',
                'title' => 'New Issue #'.$r['id'],
                'url' => 'manageissues.php'
            ];
        }
        // Sort events by time desc
        usort($events, function($a,$b){ return strtotime($b['time']) <=> strtotime($a['time']); });
        $out['events'] = array_slice($events, 0, 10);
    } catch (Exception $e) {
        $out['error'] = $e->getMessage();
    }
    echo json_encode($out);
    exit;
}
?>
<!DOCTYPE HTML>
<html>
<head>
<title>🚀 RwandaGo & Safaris Dashboard | Revolutionary Tourism Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
<script src="js/jquery-2.1.4.min.js"></script>
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<style>
    body {
        font-family: 'Inter', system-ui, sans-serif;
        background: radial-gradient(circle at 20% 80%, rgba(34,197,94,0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(59,130,246,0.1) 0%, transparent 50%),
                    radial-gradient(circle at 40% 40%, rgba(168,85,247,0.05) 0%, transparent 50%),
                    linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        margin: 0;
        padding: 0;
        min-height: 100vh;
        overflow-x: hidden;
    }
    
    .app-container {
        position: relative;
        min-height: 100vh;
    }
    
    .main-content {
        margin-left: 300px;
        margin-top: 75px;
        min-height: calc(100vh - 75px);
        padding: 24px;
        background: #f8fafc;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .page-header {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px 24px;
        margin-bottom: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .page-title {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 4px 0;
        color: #1f2937;
    }
    
    .page-subtitle {
        font-size: 14px;
        color: #6b7280;
        margin: 0;
        font-weight: 500;
    }
    
    .copyrights {
        background: white;
        border-top: 1px solid #e2e8f0;
        padding: 16px 24px;
        text-align: center;
        margin-top: 32px;
    }
    
    .copyrights p {
        margin: 0;
        color: #64748b;
        font-size: 14px;
        font-weight: 500;
    }
    
    .copyrights a {
        color: #22c55e;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.3s ease;
    }
    
    .copyrights a:hover {
        color: #10b981;
    }
    
    @media (max-width: 1024px) {
        .main-content {
            margin-left: 280px;
        }
    }
    
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            margin-top: 60px;
            padding: 16px;
        }
        .page-header {
            padding: 16px;
        }
        .page-title {
            font-size: 20px;
        }
        .kpi-card {
            padding: 16px;
        }
        .gov-card {
            padding: 16px;
        }
        .grid {
            gap: 12px;
        }
        .copyrights {
            padding: 12px 16px;
        }
        .grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4 {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (max-width: 480px) {
        .main-content {
            margin-top: 55px;
            padding: 12px;
        }
        .page-title {
            font-size: 18px;
        }
        .kpi-card {
            padding: 12px;
        }
        .kpi-value {
            font-size: 24px;
        }
        .grid.grid-cols-1.md\:grid-cols-2.lg\:grid-cols-4 {
            grid-template-columns: 1fr;
        }
        .grid.grid-cols-2.md\:grid-cols-4.lg\:grid-cols-7 {
            grid-template-columns: 1fr;
        }
    }
    
    .neural-bg {
        position: relative;
        overflow: hidden;
    }
    
    .neural-bg::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(0, 255, 136, 0.1) 0%, transparent 50%),
                    radial-gradient(circle at 40% 80%, rgba(22, 163, 74, 0.1) 0%, transparent 50%);
        pointer-events: none;
    }
    
    .gov-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.2s ease;
    }
    
    .gov-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        border-color: #22c55e;
    }
    
    .kpi-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 24px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.2s ease;
    }
    
    .kpi-card:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transform: translateY(-2px);
    }
    
    .kpi-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    
    .kpi-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
    }
    
    .kpi-value {
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    
    .kpi-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 500;
        margin: 4px 0 0 0;
    }
    
    .kpi-link {
        color: #22c55e;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .kpi-link:hover {
        color: #16a34a;
    }
    
    .kpi-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 24px;
        background: linear-gradient(135deg, var(--icon-color-1), var(--icon-color-2));
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .kpi-value {
        font-size: 32px;
        font-weight: 800;
        margin: 8px 0 4px;
        background: linear-gradient(135deg, #1f2937, #374151);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .kpi-label {
        color: #6b7280;
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }
    
    .accent-green { --icon-color-1: #22c55e; --icon-color-2: #16a34a; }
    .accent-blue { --icon-color-1: #3b82f6; --icon-color-2: #1d4ed8; }
    .accent-orange { --icon-color-1: #f59e0b; --icon-color-2: #d97706; }
    .accent-red { --icon-color-1: #ef4444; --icon-color-2: #dc2626; }
    .accent-purple { --icon-color-1: #8b5cf6; --icon-color-2: #7c3aed; }
    .accent-gray { --icon-color-1: #6b7280; --icon-color-2: #4b5563; }
    
    .cta-button {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }
    
    .cta-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
        transition: left 0.5s;
    }
    
    .cta-button:hover::before {
        left: 100%;
    }
    
    .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
    }
    
    .feed-item {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease;
    }
    
    .feed-item:hover {
        background: rgba(34, 197, 94, 0.02);
        border-radius: 8px;
        padding-left: 8px;
        padding-right: 8px;
    }
    
    .feed-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        margin-right: 12px;
        font-size: 16px;
    }
    
    .feed-booking { background: linear-gradient(135deg, #22c55e, #16a34a); }
    .feed-enquiry { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
    .feed-issue { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .feed-hotel { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    
    .reveal {
        opacity: 0;
        transform: translateY(30px);
        animation: slideUp 0.8s ease-out forwards;
    }
    
    @keyframes slideUp {
        0% { opacity: 0; transform: translateY(30px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    
    .reveal-delay-1 { animation-delay: 0.1s; }
    .reveal-delay-2 { animation-delay: 0.2s; }
    .reveal-delay-3 { animation-delay: 0.3s; }
    .reveal-delay-4 { animation-delay: 0.4s; }
    
    .breadcrumb {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        padding: 12px 20px;
        margin-bottom: 20px;
    }
    
    .section-title {
        font-weight: 700;
        font-size: 20px;
        margin: 0 0 20px;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .quick-actions .btn {
        margin: 4px 8px 4px 0;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .quick-actions .btn:hover {
        transform: translateY(-2px);
    }
</style>
</head>
<body>
<div class="app-container">
  <?php include('includes/header.php');?>
  <?php include('includes/sidebarmenu.php');?>
  <div class="main-content">
    <div class="page-header">
      <h1 class="page-title">Dashboard</h1>
      <p class="page-subtitle">Tourism Management System Overview</p>
    </div>
      <!-- Key Performance Indicators -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon" style="background: #22c55e;">
              <i class="fas fa-users"></i>
            </div>
            <div class="text-right">
              <div class="kpi-value" id="count-users"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn(); ?></div>
              <p class="kpi-label">Total Users</p>
            </div>
          </div>
          <a href="manage-users.php" class="kpi-link">
            <span>Manage Users</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
        <div class="kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon" style="background: #3b82f6;">
              <i class="fas fa-suitcase"></i>
            </div>
            <div class="text-right">
              <div class="kpi-value" id="count-packages"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tbltourpackages")->fetchColumn(); ?></div>
              <p class="kpi-label">Tour Packages</p>
            </div>
          </div>
          <a href="manage-packages.php" class="kpi-link">
            <span>Manage Packages</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
        <div class="kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon" style="background: #f59e0b;">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="text-right">
              <div class="kpi-value" id="count-enquiries"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblenquiry")->fetchColumn(); ?></div>
              <p class="kpi-label">Enquiries</p>
            </div>
          </div>
          <div class="flex items-center justify-between">
            <span class="text-xs text-gray-500">New: <span class="font-semibold text-orange-600" id="count-enquiries-new"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblenquiry WHERE (Status IS NULL OR Status='' OR Status=0)")->fetchColumn(); ?></span></span>
            <a href="manage-enquires.php" class="kpi-link">
              <span>Manage</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          </div>
        </div>
        <div class="kpi-card">
          <div class="kpi-header">
            <div class="kpi-icon" style="background: #ef4444;">
              <i class="fas fa-calendar-check"></i>
            </div>
            <div class="text-right">
              <div class="kpi-value" id="count-bookings"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblbooking")->fetchColumn(); ?></div>
              <p class="kpi-label">Tour Bookings</p>
            </div>
          </div>
          <div class="space-y-1 mb-3">
            <div class="flex justify-between text-xs">
              <span class="text-gray-500">Pending:</span>
              <span class="font-semibold text-yellow-600" id="count-bookings-pending"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE (status IS NULL OR status='' OR status=0)")->fetchColumn(); ?></span>
            </div>
            <div class="flex justify-between text-xs">
              <span class="text-gray-500">Confirmed:</span>
              <span class="font-semibold text-green-600" id="count-bookings-confirmed"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblbooking WHERE status=1")->fetchColumn(); ?></span>
            </div>
          </div>
          <a href="manage-tour-bookings.php" class="kpi-link">
            <span>Manage Bookings</span>
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>

      <!-- Service Statistics -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="kpi-card">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-purple">
              <i class="fas fa-bed"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Hotels</p>
              <div class="kpi-value" id="count-hotels"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblhotels")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-hotels.php" class="text-sm text-purple-600 hover:text-purple-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Manage Hotels
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-2">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-gray">
              <i class="fas fa-car"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Cars</p>
              <div class="kpi-value" id="count-cars"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblcarrental")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-cars.php" class="text-sm text-gray-600 hover:text-gray-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Manage Cars
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-3">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-green">
              <i class="fas fa-handshake"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Partners</p>
              <div class="kpi-value" id="count-partners"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblpartners")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-partners.php" class="text-sm text-green-600 hover:text-green-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Manage Partners
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-4">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-blue">
              <i class="fas fa-file-text"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Pages</p>
              <div class="kpi-value" id="count-pages"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblpages")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-pages.php" class="text-sm text-blue-600 hover:text-blue-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Manage Pages
          </a>
        </div>
      </div>

      <!-- Tertiary Matrix -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-1">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-red">
              <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Issues</p>
              <div class="kpi-value" id="count-issues"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblissues")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manageissues.php" class="text-sm text-red-600 hover:text-red-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Manage Issues
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-2">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-orange">
              <i class="fas fa-sun"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Holiday Packages</p>
              <div class="kpi-value" id="count-holiday"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tbltourpackages WHERE PackageType='Holiday'")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-holiday-packages.php" class="text-sm text-orange-600 hover:text-orange-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Holiday Packages
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-3">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-purple">
              <i class="fas fa-bed"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Hotel Bookings</p>
              <div class="kpi-value" id="count-hotel-bookings"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblhotelbooking")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="manage-hotel-bookings.php" class="text-sm text-purple-600 hover:text-purple-700 font-semibold flex items-center">
            <i class="fas fa-arrow-right mr-2"></i>Hotel Bookings
          </a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal reveal-delay-4">
          <div class="flex items-center justify-between mb-4">
            <div class="kpi-icon accent-gray">
              <i class="fas fa-car"></i>
            </div>
            <div class="text-right">
              <p class="kpi-label">Car Bookings</p>
              <div class="kpi-value" id="count-car-bookings"><?php echo (int)$dbh->query("SELECT COUNT(*) FROM tblcarbooking")->fetchColumn(); ?></div>
            </div>
          </div>
          <a href="#" class="text-sm text-gray-600 hover:text-gray-700 font-semibold flex items-center" onclick="alert('Manage Car Bookings page pending'); return false;">
            <i class="fas fa-arrow-right mr-2"></i>Car Bookings
          </a>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="gov-card p-6 mb-8">
        <h3 class="section-title">
          <i class="fas fa-bolt text-yellow-500"></i>
          Quick Actions
        </h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
          <a href="create-package.php" class="cta-button text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-plus mr-2"></i>New Package
          </a>
          <a href="create-holiday-package.php" class="bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-sun mr-2"></i>Holiday Package
          </a>
          <a href="create-hotel.php" class="bg-gradient-to-r from-purple-500 to-purple-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-bed mr-2"></i>Add Hotel
          </a>
          <a href="create-car.php" class="bg-gradient-to-r from-gray-500 to-gray-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-car mr-2"></i>Add Car
          </a>
          <a href="create-tour.php" class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-map mr-2"></i>Add Tour
          </a>
          <a href="create-partner.php" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-handshake mr-2"></i>Add Partner
          </a>
          <a href="create-tour-booking.php" class="bg-gradient-to-r from-red-500 to-red-600 text-white px-4 py-3 rounded-2xl font-semibold text-sm flex items-center justify-center hover:scale-105 transition">
            <i class="fas fa-calendar-plus mr-2"></i>Add Booking
          </a>
        </div>
      </div>

      <!-- Live Activity Dashboard -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <div class="smart-card rounded-3xl shadow-xl p-8 reveal">
          <h3 class="section-title">
            <i class="fas fa-broadcast-tower text-green-500"></i>
            Live Activity Feed
          </h3>
          <div id="live-feed" class="space-y-2">
              <?php
              // Build server-rendered initial events (same logic as pulse)
              $events = [];
              $stmt = $dbh->query("SELECT BookingId, RegDate as T, status FROM tblbooking ORDER BY RegDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $events[] = ['time'=>$r['T'],'type'=>'booking','title'=>'New/Updated Tour Booking #'.$r['BookingId'],'url'=>'manage-tour-bookings.php','status'=>$r['status']];
              }
              $stmt = $dbh->query("SELECT BookingId, CreationDate as T, BookingStatus as status FROM tblhotelbooking ORDER BY CreationDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $events[] = ['time'=>$r['T'],'type'=>'hotel_booking','title'=>'Hotel Booking #'.$r['BookingId'],'url'=>'manage-hotel-bookings.php','status'=>$r['status']];
              }
              $stmt = $dbh->query("SELECT id, PostingDate as T FROM tblenquiry ORDER BY PostingDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $events[] = ['time'=>$r['T'],'type'=>'enquiry','title'=>'New Enquiry #'.$r['id'],'url'=>'manage-enquires.php'];
              }
              $stmt = $dbh->query("SELECT id, PostingDate as T FROM tblissues ORDER BY PostingDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
                $events[] = ['time'=>$r['T'],'type'=>'issue','title'=>'New Issue #'.$r['id'],'url'=>'manageissues.php'];
              }
              usort($events, function($a,$b){ return strtotime($b['time']) <=> strtotime($a['time']); });
              $events = array_slice($events, 0, 10);
              foreach ($events as $e) {
                $icon = 'fa-bell'; $cls = 'feed-enquiry';
                if ($e['type']==='booking') { $icon='fa-list-alt'; $cls='feed-booking'; }
                if ($e['type']==='hotel_booking') { $icon='fa-bed'; $cls='feed-hotel'; }
                if ($e['type']==='issue') { $icon='fa-exclamation-triangle'; $cls='feed-issue'; }
                echo '<div class="feed-item">'
                   .'<div class="feed-icon '.$cls.'"><i class="fa '.$icon.'"></i></div>'
                   .'<div class="feed-text"><a href="'.htmlentities($e['url']).'">'.htmlentities($e['title']).'</a><div class="feed-time">'.htmlentities($e['time']).'</div></div>'
                   .'</div>';
              }
              ?>
            </div>
          </div>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-8 reveal">
          <h3 class="section-title">
            <i class="fas fa-clock text-blue-500"></i>
            Recents by Section
          </h3>
            <div class="row">
              <div class="col-sm-6">
                <h5 class="small"><i class="fa fa-list-alt"></i> Tour Bookings</h5>
                <ul class="list-unstyled">
                <?php
                  $stmt = $dbh->query("SELECT b.BookingId, b.RegDate, p.PackageName, b.status FROM tblbooking b LEFT JOIN tbltourpackages p ON b.PackageId=p.PackageId ORDER BY b.RegDate DESC LIMIT 5");
                  foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                    $badge = '<span class=\'badge-pill badge-pending\'>Pending</span>';
                    if ($r->status==1) $badge = '<span class=\'badge-pill badge-confirmed\'>Confirmed</span>';
                    if ($r->status==2) $badge = '<span class=\'badge-pill badge-cancelled\'>Cancelled</span>';
                    echo '<li class="item-row"><span>#BK-'.(int)$r->BookingId.' · '.htmlentities($r->PackageName).'</span><span class="item-meta">'.htmlentities($r->RegDate).' '.$badge.'</span></li>';
                  }
                ?>
                </ul>

                <h5 class="small" style="margin-top:12px;"><i class="fa fa-envelope"></i> Enquiries</h5>
                <ul class="list-unstyled">
                <?php
                  $stmt = $dbh->query("SELECT id, FullName, PostingDate, Status FROM tblenquiry ORDER BY PostingDate DESC LIMIT 5");
                  foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                    $badge = ($r->Status==1)?'<span class=\'badge-pill badge-confirmed\'>Read</span>':'<span class=\'badge-pill badge-pending\'>New</span>';
                    echo '<li class="item-row"><span>#ENQ-'.(int)$r->id.' · '.htmlentities($r->FullName).'</span><span class="item-meta">'.htmlentities($r->PostingDate).' '.$badge.'</span></li>';
                  }
                ?>
                </ul>
              </div>
              <div class="col-sm-6">
                <h5 class="small"><i class="fa fa-exclamation-circle"></i> Issues</h5>
                <ul class="list-unstyled">
                <?php
                  $stmt = $dbh->query("SELECT id, Issue, PostingDate, AdminRemark FROM tblissues ORDER BY PostingDate DESC LIMIT 5");
                  foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                    $badge = ($r->AdminRemark)?'<span class=\'badge-pill badge-confirmed\'>Responded</span>':'<span class=\'badge-pill badge-pending\'>New</span>';
                    echo '<li class="item-row"><span>#ISS-'.(int)$r->id.' · '.htmlentities($r->Issue).'</span><span class="item-meta">'.htmlentities($r->PostingDate).' '.$badge.'</span></li>';
                  }
                ?>
                </ul>

                <h5 class="small" style="margin-top:12px;"><i class="fa fa-handshake-o"></i> Partners</h5>
                <ul class="list-unstyled">
                <?php
                  $stmt = $dbh->query("SELECT id, PartnerName, RegistrationDate FROM tblpartners ORDER BY RegistrationDate DESC LIMIT 5");
                  foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                    echo '<li class="item-row"><span>#PRT-'.(int)$r->id.' · '.htmlentities($r->PartnerName).'</span><span class="item-meta">'.htmlentities($r->RegistrationDate).'</span></li>';
                  }
                ?>
                </ul>
              </div>
            </div>
        </div>
      </div>

      <!-- Content Recents -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal">
          <h4 class="section-title text-base">
            <i class="fas fa-suitcase text-green-500"></i>
            Recent Packages
          </h4>
            <ul class="list-unstyled">
            <?php
              $stmt = $dbh->query("SELECT PackageId, PackageName, Creationdate FROM tbltourpackages ORDER BY Creationdate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                echo '<li class="item-row"><span>#PKG-'.(int)$r->PackageId.' · '.htmlentities($r->PackageName).'</span><span class="item-meta">'.htmlentities($r->Creationdate).'</span></li>';
              }
            ?>
            </ul>
            <a href="manage-packages.php" class="text-sm text-green-600 hover:text-green-700 font-semibold">View all</a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal">
          <h4 class="section-title text-base">
            <i class="fas fa-map text-blue-500"></i>
            Recent Tours
          </h4>
            <ul class="list-unstyled">
            <?php
              $stmt = $dbh->query("SELECT TourId, TourName, CreationDate FROM tbltours ORDER BY CreationDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                echo '<li class="item-row"><span>#TOUR-'.(int)$r->TourId.' · '.htmlentities($r->TourName).'</span><span class="item-meta">'.htmlentities($r->CreationDate).'</span></li>';
              }
            ?>
            </ul>
            <a href="manage-tours.php" class="text-sm text-blue-600 hover:text-blue-700 font-semibold">View all</a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal">
          <h4 class="section-title text-base">
            <i class="fas fa-bed text-purple-500"></i>
            Recent Hotels
          </h4>
            <ul class="list-unstyled">
            <?php
              $stmt = $dbh->query("SELECT id, HotelName, CreationDate FROM tblhotels ORDER BY CreationDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                echo '<li class="item-row"><span>#HTL-'.(int)$r->id.' · '.htmlentities($r->HotelName).'</span><span class="item-meta">'.htmlentities($r->CreationDate).'</span></li>';
              }
            ?>
            </ul>
            <a href="manage-hotels.php" class="text-sm text-purple-600 hover:text-purple-700 font-semibold">View all</a>
        </div>
        <div class="smart-card rounded-3xl shadow-xl p-6 reveal">
          <h4 class="section-title text-base">
            <i class="fas fa-car text-gray-500"></i>
            Recent Cars
          </h4>
            <ul class="list-unstyled">
            <?php
              $stmt = $dbh->query("SELECT id, CarName, CreationDate FROM tblcarrental ORDER BY CreationDate DESC LIMIT 5");
              foreach ($stmt->fetchAll(PDO::FETCH_OBJ) as $r) {
                echo '<li class="item-row"><span>#CAR-'.(int)$r->id.' · '.htmlentities($r->CarName).'</span><span class="item-meta">'.htmlentities($r->CreationDate).'</span></li>';
              }
            ?>
            </ul>
            <a href="manage-cars.php" class="text-sm text-gray-600 hover:text-gray-700 font-semibold">View all</a>
        </div>
      </div>

      <div class="copyrights">
        <p>&copy; 2024 RwandaGo & Safaris. All Rights Reserved | Powered by <a href="#">RwandaGo & Safaris</a></p>
      </div>
    </div>
</div>

<script>
var toggle = true;
$(".sidebar-icon").click(function() {                
  if (toggle) {
    $(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
    $("#menu span").css({"position":"absolute"});
  } else {
    $(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
    setTimeout(function() { $("#menu span").css({"position":"relative"}); }, 400);
  }
  toggle = !toggle;
});

// Live pulse updater
function updateDashboardPulse() {
  $.getJSON('dashboard.php?pulse=1', function(res){
    if (!res || res.error) return;
    var c = res.counts || {};
    if (typeof c.users !== 'undefined') $("#count-users").text(c.users);
    if (typeof c.packages !== 'undefined') $("#count-packages").text(c.packages);
    if (typeof c.enquiries !== 'undefined') $("#count-enquiries").text(c.enquiries);
    if (typeof c.enquiries_new !== 'undefined') $("#count-enquiries-new").text(c.enquiries_new);
    if (typeof c.bookings !== 'undefined') $("#count-bookings").text(c.bookings);
    if (typeof c.bookings_pending !== 'undefined') $("#count-bookings-pending").text(c.bookings_pending);
    if (typeof c.bookings_confirmed !== 'undefined') $("#count-bookings-confirmed").text(c.bookings_confirmed);
    if (typeof c.bookings_cancelled !== 'undefined') $("#count-bookings-cancelled").text(c.bookings_cancelled);
    if (typeof c.tours !== 'undefined') $("#count-tours").text(c.tours);
    if (typeof c.hotels !== 'undefined') $("#count-hotels").text(c.hotels);
    if (typeof c.cars !== 'undefined') $("#count-cars").text(c.cars);
    if (typeof c.partners !== 'undefined') $("#count-partners").text(c.partners);
    if (typeof c.pages !== 'undefined') $("#count-pages").text(c.pages);
    if (typeof c.holiday_packages !== 'undefined') $("#count-holiday").text(c.holiday_packages);
    if (typeof c.hotel_bookings !== 'undefined') $("#count-hotel-bookings").text(c.hotel_bookings);
    if (typeof c.car_bookings !== 'undefined') $("#count-car-bookings").text(c.car_bookings);

    // Live feed
    if (res.events && res.events.length) {
      var html = '';
      res.events.forEach(function(e){
        var icon = 'fa-bell', cls = 'feed-enquiry';
        if (e.type === 'booking') { icon='fa-list-alt'; cls='feed-booking'; }
        if (e.type === 'hotel_booking') { icon='fa-bed'; cls='feed-hotel'; }
        if (e.type === 'issue') { icon='fa-exclamation-triangle'; cls='feed-issue'; }
        html += '<div class="feed-item">'
              + '<div class="feed-icon '+cls+'"><i class="fa '+icon+'"></i></div>'
              + '<div class="feed-text"><a href="'+(e.url||'#')+'">'+(e.title||'')+'</a><div class="feed-time">'+(e.time||'')+'</div></div>'
              + '</div>';
      });
      $("#live-feed").html(html);
    }
  });
}
setInterval(updateDashboardPulse, 30000);
</script>
<script src="js/jquery.nicescroll.js"></script>
<script src="js/scripts.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>