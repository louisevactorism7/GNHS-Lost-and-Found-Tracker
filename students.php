<?php
// ── Session guard ─────────────────────────────────────────────
session_name('gnhs_student');
session_start();
if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'student') {
    header('Location: index.php'); exit;
}
// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php'); exit;
}
$sessionUsername = htmlspecialchars($_SESSION['username'] ?? 'Student');
$sessionFullname = htmlspecialchars($_SESSION['fullname'] ?? $sessionUsername);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GNHS Lost & Found - Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f3f4f6;
            color: #1f2937;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
        }

        .logo-section {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
        }

        .logo-text {
            color: white;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
        }

        .user-section {
            padding: 20px;
            margin: 16px;
            background: rgba(255,255,255,0.05);
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        .user-info {
            flex: 1;
        }

        .user-name {
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .user-status {
            color: #10b981;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 2px;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            box-shadow: 0 0 8px #10b981;
        }

        .nav-menu {
            flex: 1;
            padding: 16px 12px;
            overflow-y: auto;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 4px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
            font-weight: 500;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            color: white;
        }

        .nav-item.active {
            background: linear-gradient(90deg, rgba(59,130,246,0.2) 0%, rgba(59,130,246,0.05) 100%);
            color: #3b82f6;
            border-left: 3px solid #3b82f6;
        }

        .nav-item i {
            width: 20px;
            font-size: 16px;
        }

        .logout-section {
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            background: rgba(239,68,68,0.1);
            color: #ef4444;
            border: 1px solid rgba(239,68,68,0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.2);
        }

        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        .header {
            background: white;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .menu-toggle {
            background: none;
            border: none;
            color: #6b7280;
            font-size: 20px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .menu-toggle:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .page-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            position: relative;
        }

        .search-box input {
            width: 280px;
            padding: 10px 40px 10px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }

        .search-box i {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 14px;
        }

        .header-icons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: none;
            background: #f3f4f6;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
        }

        .icon-btn:hover {
            background: #e5e7eb;
            color: #374151;
        }

        .user-menu {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
        }

        .content {
            padding: 32px;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #f3f4f6;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        .stat-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.blue {
            background: rgba(59,130,246,0.1);
            color: #3b82f6;
        }

        .stat-icon.green {
            background: rgba(16,185,129,0.1);
            color: #10b981;
        }

        .stat-icon.orange {
            background: rgba(245,158,11,0.1);
            color: #f59e0b;
        }

        .stat-icon.red {
            background: rgba(239,68,68,0.1);
            color: #ef4444;
        }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .trend-up {
            color: #10b981;
            background: rgba(16,185,129,0.1);
        }

        .trend-down {
            color: #ef4444;
            background: rgba(239,68,68,0.1);
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 4px;
        }

        .stat-subtext {
            font-size: 13px;
            color: #9ca3af;
        }

        .section {
            background: white;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #f3f4f6;
            display: none;
        }

        .section.active {
            display: block;
        }

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        .section-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
        }

        .data-table td {
            padding: 16px;
            font-size: 14px;
            color: #374151;
            border-bottom: 1px solid #f3f4f6;
        }

        .data-table tr:hover td {
            background: #f9fafb;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background: rgba(245,158,11,0.1);
            color: #f59e0b;
        }

        .status-claimed {
            background: rgba(16,185,129,0.1);
            color: #10b981;
        }

        .status-lost {
            background: rgba(239,68,68,0.1);
            color: #ef4444;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #9ca3af;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: #f3f4f6;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
            color: #d1d5db;
        }

        .empty-title {
            font-size: 18px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .empty-text {
            font-size: 14px;
            color: #9ca3af;
        }

        .items-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
        }

        .item-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(0,0,0,0.1);
        }

        .item-card-img {
            height: 160px;
            background: linear-gradient(135deg, #f0f4ff 0%, #e8ecf4 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #94a3b8;
            position: relative;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .item-card-img img.item-photo {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            object-fit: contain;
        }

        .item-card-img .item-status {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .item-card-body {
            padding: 16px;
        }

        .item-card-category {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #3b82f6;
            margin-bottom: 6px;
        }

        .item-card-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin-bottom: 10px;
        }

        .item-card-meta {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .item-card-meta span {
            font-size: 13px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .item-card-meta span i {
            width: 14px;
            color: #9ca3af;
            font-size: 12px;
        }

        .item-card-actions {
            display: flex;
            gap: 8px;
        }

        .item-card-actions .btn {
            flex: 1;
            justify-content: center;
            padding: 8px 12px;
            font-size: 13px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                z-index: 1000;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .search-box input {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }

            .content {
                padding: 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .search-box {
                display: none;
            }
        }
        
        @media (max-width: 480px) {
            .items-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <aside class="sidebar">
        <div class="logo-section">
            <img src="logo.png" alt="GNHS Logo" class="logo-icon">
            <div class="logo-text">GNHS Lost & Found</div>
        </div>

        <div class="user-section">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-info">
                <div class="user-name" id="student-name"><?= $sessionFullname ?></div>
                <div class="user-status">
                    <span class="status-dot"></span>
                    Online
                </div>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="#" class="nav-item active" data-section="dashboard">
                <i class="fas fa-chart-pie"></i>
                <span>Dashboard</span>
            </a>
            <a href="#" class="nav-item" data-section="browse-items">
                <i class="fas fa-list"></i>
                <span>Browse Items</span>
            </a>
            <a href="#" class="nav-item" data-section="my-claims">
                <i class="fas fa-file-alt"></i>
                <span>My Claims</span>
            </a>
            <a href="#" class="nav-item" data-section="report-item">
                <i class="fas fa-folder"></i>
                <span>Report Found Item</span>
            </a>
            <a href="#" class="nav-item" data-section="notifications">
                <i class="fas fa-bell"></i>
                <span>Notifications</span>
            </a>
            <a href="#" class="nav-item" data-section="my-profile">
                <i class="fas fa-user-circle"></i>
                <span>My Profile</span>
            </a>
        </nav>

        <div class="logout-section">
            <button class="logout-btn" id="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </div>
    </aside>

    <main class="main-content">
        <header class="header">
            <div class="header-left">
                <button class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">Student Dashboard</h1>
            </div>

            <div class="header-right">
                <div class="search-box">
                    <input type="text" placeholder="Search...">
                    <i class="fas fa-search"></i>
                </div>

                <div class="header-icons">
                    <button class="icon-btn">
                        <i class="fas fa-bell"></i>
                    </button>
                    <div class="user-menu" id="user-initial">S</div>
                </div>
            </div>
        </header>

        <div class="content">
            <!-- Dashboard Section -->
            <div id="dashboard" class="section active">
                <div class="dashboard-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon blue"><i class="fas fa-search"></i></div>
                            <div class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> New</div>
                        </div>
                        <div class="stat-label">Found Items Available</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">Browse unclaimed items</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon green"><i class="fas fa-file-alt"></i></div>
                        </div>
                        <div class="stat-label">My Active Claims</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">0 pending review</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon orange"><i class="fas fa-check-circle"></i></div>
                        </div>
                        <div class="stat-label">Items Returned to Me</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">Successfully claimed</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon red"><i class="fas fa-box-open"></i></div>
                        </div>
                        <div class="stat-label">Items I've Reported</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">Found items turned in</div>
                    </div>
                </div>

                <div style="background:white;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.05);border:1px solid #f3f4f6;">
                    <div class="section-header">
                        <h2 class="section-title">My Recent Activity</h2>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Activity</th>
                                    <th>Item</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-history"></i></div>
                                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No recent activity</div>
                                        <div style="font-size:13px;">Your activities will appear here.</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Browse Items Section -->
            <div id="browse-items" class="section">
                <div class="section-header">
                    <h2 class="section-title">Browse Found Items</h2>
                    <div class="section-actions">
                        <select class="filter-category btn btn-secondary" style="border: 1px solid #e5e7eb; background: white; outline: none; padding: 8px 12px; border-radius: 8px; font-size: 14px; cursor: pointer; color: #374151;">
                            <option value="All">All Categories</option>
                            <option value="Personal Items">Personal Items</option>
                            <option value="School Supplies">School Supplies</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Accessories">Accessories</option>
                            <option value="Books">Books</option>
                            <option value="ID/Cards">ID/Cards</option>
                            <option value="Others">Others</option>
                        </select>
                        <select class="filter-status btn btn-secondary" style="border: 1px solid #e5e7eb; background: white; outline: none; padding: 8px 12px; border-radius: 8px; font-size: 14px; cursor: pointer; color: #374151;">
                            <option value="All">All Statuses</option>
                            <option value="Available">Available</option>
                            <option value="Pending">Pending</option>
                            <option value="Claimed">Claimed</option>
                        </select>
                    </div>
                </div>
                <div class="items-grid">
                </div>
            </div>

            <!-- My Claims Section -->
            <div id="my-claims" class="section">
                <div class="section-header">
                    <h2 class="section-title">My Claims</h2>
                    <select class="filter-status btn btn-secondary" style="border: 1px solid #e5e7eb; background: white; outline: none; padding: 8px 12px; border-radius: 8px; font-size: 14px; cursor: pointer; color: #374151;">
                        <option value="All">All Statuses</option>
                        <option value="Pending">Pending Review</option>
                        <option value="Approved">Approved</option>
                        <option value="Denied">Denied</option>
                    </select>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Claim ID</th>
                                <th>Item</th>
                                <th>Date Filed</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                    <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-folder-open"></i></div>
                                    <div style="font-weight:600;color:#374151;margin-bottom:4px;">No claims yet</div>
                                    <div style="font-size:13px;">You haven't submitted any claims.</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Report Found Item Section -->
            <div id="report-item" class="section">
                <div class="section-header">
                    <h2 class="section-title">Report a Found Item</h2>
                </div>
                <div style="max-width:600px;">
                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Item Name *</label>
                        <input type="text" id="reportItemName" placeholder="e.g. Blue Water Bottle" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                    </div>
                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Category *</label>
                        <select id="reportItemCategory" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;background:white;">
                            <option value="">Select a category</option>
                            <option>Personal Items</option>
                            <option>School Supplies</option>
                            <option>Electronics</option>
                            <option>Clothing</option>
                            <option>Accessories</option>
                            <option>Others</option>
                        </select>
                    </div>
                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Where was it found? *</label>
                        <input type="text" id="reportItemLocation" placeholder="e.g. Canteen, Room 204, Lobby" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                    </div>
                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Date Found *</label>
                        <input type="date" id="reportItemDate" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                    </div>
                    <div style="margin-bottom:20px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Description</label>
                        <textarea id="reportItemDesc" rows="4" placeholder="Provide additional details about the item..." style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;resize:vertical;"></textarea>
                    </div>
                    <div style="margin-bottom:24px;">
                        <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Upload Photo (optional)</label>
                        <div id="reportImageDropZone" style="border:2px dashed #e5e7eb;border-radius:8px;padding:32px;text-align:center;color:#9ca3af;cursor:pointer;background:#f9fafb;transition:all 0.3s;">
                            <div id="reportImagePreviewArea">
                                <i class="fas fa-cloud-upload-alt" style="font-size:28px;margin-bottom:8px;display:block;"></i>
                                <div style="font-size:14px;">Click to upload or drag & drop</div>
                                <div style="font-size:12px;margin-top:4px;">PNG, JPG up to 5MB</div>
                            </div>
                        </div>
                        <input type="file" id="reportItemImage" accept="image/*" style="display:none;">
                    </div>
                    <button class="btn btn-primary" id="submitReportBtn" style="padding:12px 24px;font-size:15px;"><i class="fas fa-paper-plane"></i> Submit Report</button>
                </div>
            </div>

            <!-- Notifications Section -->
            <div id="notifications" class="section">
                <div class="section-header">
                    <h2 class="section-title">Notifications</h2>
                    <button class="btn btn-secondary"><i class="fas fa-check-double"></i> Mark All Read</button>
                </div>
                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div style="text-align:center;padding:40px 20px;color:#9ca3af;background:white;border-radius:12px;border:1px dashed #d1d5db;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-bell-slash"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No notifications</div>
                        <div style="font-size:13px;">You're all caught up!</div>
                    </div>
                </div>
            </div>

            <!-- My Profile Section -->
            <div id="my-profile" class="section">
                <div class="section-header">
                    <h2 class="section-title">My Profile</h2>
                    <button class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
                <div style="display:grid;grid-template-columns:200px 1fr;gap:32px;align-items:start;">
                    <div style="text-align:center;">
                        <div style="width:120px;height:120px;background:linear-gradient(135deg,#3b82f6,#2563eb);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:48px;color:white;">
                            <i class="fas fa-user"></i>
                        </div>
                        <button class="btn btn-secondary" style="margin:0 auto;"><i class="fas fa-camera"></i> Change Photo</button>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Full Name</label>
                            <input type="text" id="profile-fullname" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Student ID</label>
                            <input type="text" id="profile-username" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;background:#f9fafb;font-family:inherit;" readonly>
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Email</label>
                            <input type="email" id="profile-email" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Grade & Section</label>
                            <input type="text" id="profile-grade" placeholder="e.g. Grade 10 - Einstein" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                        <div style="grid-column:span 2;">
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Change Password</label>
                            <input type="password" placeholder="Enter new password" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Overlay -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal" id="modalContent">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Modal</h3>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMsg">Success!</span>
    </div>

    <style>
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 540px;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 25px 60px rgba(0,0,0,0.2);
            animation: modalIn 0.3s ease;
        }
        @keyframes modalIn {
            from { opacity: 0; transform: scale(0.95) translateY(10px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
        }
        .modal-title { font-size: 18px; font-weight: 600; color: #111827; }
        .modal-close {
            width: 32px; height: 32px;
            border: none; background: #f3f4f6;
            border-radius: 8px; font-size: 20px;
            cursor: pointer; color: #6b7280;
            display: flex; align-items: center; justify-content: center;
        }
        .modal-close:hover { background: #e5e7eb; }
        .modal-body { padding: 24px; }
        .modal-field { margin-bottom: 16px; }
        .modal-field label {
            display: block; font-size: 13px;
            font-weight: 600; color: #374151; margin-bottom: 6px;
        }
        .modal-field input, .modal-field select, .modal-field textarea {
            width: 100%; padding: 10px 14px;
            border: 1px solid #e5e7eb; border-radius: 8px;
            font-size: 14px; outline: none; font-family: inherit;
        }
        .modal-field input:focus, .modal-field select:focus, .modal-field textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
        }
        .modal-actions {
            display: flex; gap: 12px;
            justify-content: flex-end;
            padding-top: 8px;
        }
        .toast {
            position: fixed;
            bottom: 32px; right: 32px;
            background: #111827; color: white;
            padding: 14px 24px;
            border-radius: 12px;
            display: flex; align-items: center; gap: 10px;
            font-size: 14px; font-weight: 500;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s ease;
            z-index: 2000;
        }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast i { color: #10b981; font-size: 18px; }
        .toast.error i { color: #ef4444; }
    </style>

    <script>
        // ── PHP session values injected server-side ───────────────────
        const SESSION_FULLNAME = '<?= $sessionFullname ?>';
        const SESSION_USERNAME = '<?= $sessionUsername ?>';

        // ── Helper: escape HTML ───────────────────────────────────────
        function escHtml(str) {
            return String(str||'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }
        function formatDate(d) {
            if (!d) return '—';
            const dt = new Date(d);
            return isNaN(dt) ? d : dt.toLocaleDateString('en-US',{year:'numeric',month:'short',day:'numeric'});
        }
        function statusBadge(status) {
            const map = {
                pending:  ['status-pending',  'fa-clock',       'Pending Review'],
                approved: ['status-claimed',  'fa-check-circle','Approved'],
                denied:   ['status-lost',     'fa-times-circle','Denied'],
                available:['status-available','fa-check',       'Available'],
                claimed:  ['status-claimed',  'fa-box',         'Claimed'],
            };
            const [cls, ico, lbl] = map[status] || ['status-pending','fa-clock', status];
            return `<span class="status-badge ${cls}"><i class="fas ${ico}"></i> ${lbl}</span>`;
        }

        const iconMap = {
            'Personal Items':  'fa-tint',
            'School Supplies': 'fa-calculator',
            'Electronics':     'fa-headphones',
            'Clothing':        'fa-tshirt',
            'Accessories':     'fa-id-badge',
            'Books':           'fa-book',
            'ID/Cards':        'fa-id-card',
            'Others':          'fa-box'
        };

        // ── Init ──────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('student-name').textContent    = SESSION_FULLNAME;
            document.getElementById('user-initial').textContent    = SESSION_FULLNAME.charAt(0).toUpperCase();
            document.getElementById('profile-fullname').value      = SESSION_FULLNAME;
            loadDashboardStats();
            loadItems();
            loadMyClaims();
            loadProfile();
        });

        // ── Sidebar & Navigation ──────────────────────────────────────
        const menuToggle = document.querySelector('.menu-toggle');
        const sidebar    = document.querySelector('.sidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar() {
            const isOpen = sidebar.classList.toggle('open');
            if (sidebarBackdrop) {
                if (isOpen) sidebarBackdrop.classList.add('show');
                else sidebarBackdrop.classList.remove('show');
            }
        }

        menuToggle.addEventListener('click', toggleSidebar);

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', () => {
                sidebar.classList.remove('open');
                sidebarBackdrop.classList.remove('show');
            });
        }

        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024 && !sidebar.contains(e.target) && !menuToggle.contains(e.target)) {
                sidebar.classList.remove('open');
                if (sidebarBackdrop) sidebarBackdrop.classList.remove('show');
            }
        });
        const navItems = document.querySelectorAll('.nav-item');
        const sections = document.querySelectorAll('.section');
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = item.getAttribute('data-section');
                navItems.forEach(n => n.classList.remove('active'));
                item.classList.add('active');
                sections.forEach(s => s.classList.remove('active'));
                const target = document.getElementById(sectionId);
                if (target) target.classList.add('active');
                document.querySelector('.page-title').textContent = item.querySelector('span').textContent;
                if (window.innerWidth <= 1024) {
                    sidebar.classList.remove('open');
                    if (sidebarBackdrop) sidebarBackdrop.classList.remove('show');
                }
                if (typeof triggerSearchAndFilter === 'function') triggerSearchAndFilter();
            });
        });

        document.getElementById('logout-btn').addEventListener('click', () => {
            window.location.href = 'students.php?logout=1';
        });

        // ── Toast ─────────────────────────────────────────────────────
        function showToast(msg, isError = false) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = msg;
            toast.classList.toggle('error', isError);
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }

        // ── Modal ─────────────────────────────────────────────────────
        function openModal(title, bodyHTML) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalBody').innerHTML = bodyHTML;
            document.getElementById('modalOverlay').classList.add('active');
        }
        function closeModal() {
            document.getElementById('modalOverlay').classList.remove('active');
        }
        document.getElementById('modalOverlay').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeModal();
        });

        // ════════════════════════════════════════════════════════
        //  DASHBOARD STATS
        // ════════════════════════════════════════════════════════
        async function loadDashboardStats() {
            try {
                const [itemsRes, claimsRes] = await Promise.all([
                    fetch('api_items.php?portal=student', { cache: 'no-store' }),
                    fetch('api_claims.php?portal=student', { cache: 'no-store' })
                ]);
                const items  = (await itemsRes.json()).data  || [];
                const claims = (await claimsRes.json()).data || [];

                const available = items.filter(i => i.status === 'available').length;
                const myClaims  = claims.length;
                const approved  = claims.filter(c => c.status === 'approved').length;
                const reported  = items.filter(i => i.reporter === SESSION_USERNAME).length;

                const vals = document.querySelectorAll('#dashboard .stat-value');
                if (vals[0]) vals[0].textContent = available;
                if (vals[1]) vals[1].textContent = myClaims;
                if (vals[2]) vals[2].textContent = approved;
                if (vals[3]) vals[3].textContent = reported;

                // Recent activity table
                const tbody = document.querySelector('#dashboard .data-table tbody');
                if (!tbody) return;
                if (claims.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-history"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No recent activity</div>
                        <div style="font-size:13px;">Your activities will appear here.</div></td></tr>`;
                    return;
                }
                tbody.innerHTML = claims.slice(0,10).map(c => `
                    <tr>
                        <td>Claim Submitted</td>
                        <td>${escHtml(c.item_name)}</td>
                        <td>${formatDate(c.created_at)}</td>
                        <td>${statusBadge(c.status)}</td>
                    </tr>`).join('');
            } catch(err) { console.error('Stats error:', err); }
        }

        // ════════════════════════════════════════════════════════
        //  BROWSE ITEMS  (load from DB)
        // ════════════════════════════════════════════════════════
        async function loadItems() {
            try {
                const res   = await fetch('api_items.php?portal=student', { cache: 'no-store' });
                const data  = await res.json();
                const items = (data.data || []).filter(i => i.status === 'available' || i.status === 'pending');
                const grid  = document.querySelector('#browse-items .items-grid');
                if (!grid) return;

                if (items.length === 0) {
                    grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#9ca3af;">
                        <div style="font-size:48px;margin-bottom:16px;color:#d1d5db;"><i class="fas fa-search"></i></div>
                        <div style="font-weight:600;color:#374151;font-size:16px;margin-bottom:4px;">No items available yet</div>
                        <div style="font-size:13px;">Check back later or report a found item.</div></div>`;
                    return;
                }
                grid.innerHTML = items.map(item => renderItemCard(item)).join('');
            } catch(err) { console.error('Items error:', err); }
        }

        function renderItemCard(item) {
            const icon = iconMap[item.category] || 'fa-box';
            const statusClass = item.status === 'available' ? 'status-available' : 'status-pending';
            const statusLabel = item.status === 'available' ? 'Available' : 'Pending';
            const canClaim    = item.status === 'available';
            const hasImage    = item.image_path && item.image_path.length > 0;
            const imgHtml     = hasImage
                ? `<img class="item-photo" src="${escHtml(item.image_path)}" alt="${escHtml(item.name)}">`
                : `<i class="fas ${icon}"></i>`;
            return `
                <div class="item-card" data-id="${item.id}" data-image="${escHtml(item.image_path || '')}">
                    <div class="item-card-img" style="cursor:pointer;" onclick="viewItemDetail(this)">
                        <span class="item-id">#${String(item.id).padStart(3,'0')}</span>
                        ${imgHtml}
                        <span class="item-status"><span class="status-badge ${statusClass}">
                            <i class="fas ${item.status==='available'?'fa-check':'fa-clock'}"></i> ${statusLabel}
                        </span></span>
                    </div>
                    <div class="item-card-body">
                        <div class="item-card-category">${escHtml(item.category)}</div>
                        <div class="item-card-title">${escHtml(item.name)}</div>
                        <div class="item-card-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${escHtml(item.location)}</span>
                            <span><i class="fas fa-calendar"></i> ${formatDate(item.found_date)}</span>
                        </div>
                        <div class="item-card-actions">
                            <button class="btn btn-secondary" onclick="viewItemDetail(this.closest('.item-card').querySelector('.item-card-img'))"><i class="fas fa-eye"></i> View</button>
                            ${canClaim ? `<button class="btn btn-primary" onclick="openClaimModal(${item.id},'${escHtml(item.name)}','${escHtml(item.category)}','${escHtml(item.location)}','${icon}','${escHtml(item.image_path || '')}')"><i class="fas fa-hand-paper"></i> Claim</button>` : `<button class="btn btn-secondary" disabled style="opacity:0.5;cursor:not-allowed;">Pending</button>`}
                        </div>
                    </div>
                </div>`;
        }

        function viewItemDetail(imgEl) {
            const card      = imgEl.closest('.item-card');
            const title     = card.querySelector('.item-card-title').textContent;
            const category  = card.querySelector('.item-card-category').textContent;
            const meta      = card.querySelectorAll('.item-card-meta span');
            const location  = meta[0]?.textContent.trim() || '';
            const date      = meta[1]?.textContent.trim() || '';
            const status    = card.querySelector('.status-badge')?.textContent.trim() || '';
            const imagePath = card.dataset.image || '';
            const icon      = card.querySelector('.item-card-img > i')?.className || '';
            let imgDisplayHtml;
            if (imagePath) {
                imgDisplayHtml = `<img src="${escHtml(imagePath)}" alt="${escHtml(title)}" style="width:100%;max-height:220px;object-fit:contain;border-radius:12px;margin-bottom:16px;box-shadow:0 4px 12px rgba(0,0,0,0.1);">`;
            } else {
                imgDisplayHtml = `<div style="width:80px;height:80px;background:linear-gradient(135deg,#f0f4ff,#e8ecf4);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;color:#94a3b8;"><i class="${icon}"></i></div>`;
            }
            openModal('Item Details', `
                <div style="text-align:center;padding:20px 0;">
                    ${imgDisplayHtml}
                    <h3 style="font-size:20px;font-weight:600;color:#111827;">${escHtml(title)}</h3>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px;">
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Category</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(category)}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Status</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(status)}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Location</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(location)}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Date Found</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(date)}</div></div>
                </div>
                <div class="modal-actions" style="margin-top:20px;">
                    <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                </div>`);
        }

        // ════════════════════════════════════════════════════════
        //  CLAIM FLOW
        // ════════════════════════════════════════════════════════
        function openClaimModal(itemId, itemName, category, location, icon, imagePath) {
            let imgHtml;
            if (imagePath) {
                imgHtml = `<img src="${escHtml(imagePath)}" alt="${escHtml(itemName)}" style="width:100%;max-height:140px;object-fit:contain;border-radius:12px;margin-bottom:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">`;
            } else {
                imgHtml = `<div style="width:64px;height:64px;background:linear-gradient(135deg,#f0f4ff,#e8ecf4);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:28px;color:#94a3b8;"><i class="fas ${icon}"></i></div>`;
            }
            openModal('Claim Item', `
                <div style="text-align:center;padding:16px 0;">
                    ${imgHtml}
                    <h3 style="font-size:18px;font-weight:600;color:#111827;">${escHtml(itemName)}</h3>
                    <p style="font-size:13px;color:#6b7280;margin-top:4px;">${escHtml(category)} • ${escHtml(location)}</p>
                </div>
                <div class="modal-field"><label>Why do you believe this is yours? *</label>
                    <textarea id="claimReason" rows="3" placeholder="Describe identifying features (color, brand, marks, contents, etc.)"></textarea></div>
                <div class="modal-field"><label>When did you lose it? *</label>
                    <input type="date" id="claimDate"></div>
                <div class="modal-field"><label>Contact Number</label>
                    <input type="text" id="claimContact" placeholder="e.g. 0917-xxx-xxxx"></div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="submitClaim(${itemId},'${escHtml(itemName)}')"><i class="fas fa-paper-plane"></i> Submit Claim</button>
                </div>`);
        }

        async function submitClaim(itemId, itemName) {
            const reason = document.getElementById('claimReason').value.trim();
            const date   = document.getElementById('claimDate').value;
            if (!reason || !date) { showToast('Please fill in all required fields.', true); return; }

            const fd = new FormData();
            fd.append('action',    'submit');
            fd.append('item_id',   itemId);
            fd.append('reason',    reason);
            fd.append('loss_date', date);
            fd.append('portal',    'student');
            try {
                const res  = await fetch('api_claims.php', { method:'POST', body:fd });
                const data = await res.json();
                if (data.success) {
                    closeModal();
                    showToast(`Claim #C-${String(data.claim_id).padStart(3,'0')} for "${itemName}" submitted!`);
                    loadMyClaims();
                    loadItems();
                    loadDashboardStats();
                } else {
                    showToast(data.message || 'Failed to submit claim.', true);
                }
            } catch(err) { showToast('Connection error.', true); }
        }

        // ════════════════════════════════════════════════════════
        //  MY CLAIMS  (load from DB)
        // ════════════════════════════════════════════════════════
        async function loadMyClaims() {
            try {
                const res    = await fetch('api_claims.php?portal=student', { cache: 'no-store' });
                const data   = await res.json();
                const claims = data.data || [];
                const tbody  = document.querySelector('#my-claims .data-table tbody');
                if (!tbody) return;
                if (claims.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-folder-open"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No claims yet</div>
                        <div style="font-size:13px;">You haven't submitted any claims.</div></td></tr>`;
                    return;
                }
                tbody.innerHTML = claims.map(c => `
                    <tr>
                        <td>#C-${String(c.id).padStart(3,'0')}</td>
                        <td>${escHtml(c.item_name)}</td>
                        <td>${formatDate(c.created_at)}</td>
                        <td>${statusBadge(c.status)}</td>
                        <td><button class="btn btn-secondary" style="padding:4px 10px;font-size:12px;"
                            onclick="viewClaimDetail(${c.id},'${escHtml(c.item_name)}','${formatDate(c.created_at)}','${c.status}')">
                            <i class="fas fa-eye"></i> View</button></td>
                    </tr>`).join('');
            } catch(err) { console.error('Claims error:', err); }
        }

        // ── View Claim Detail ─────────────────────────────────────────
        function viewClaimDetail(id, item, date, status) {
            openModal('Claim Details', `
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Claim ID</div><div style="font-size:14px;color:#111827;margin-top:4px;">#C-${String(id).padStart(3,'0')}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Item</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(item)}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Date Filed</div><div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(date)}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Status</div><div style="margin-top:6px;">${statusBadge(status)}</div></div>
                </div>
                <div class="modal-actions" style="margin-top:16px;"><button class="btn btn-secondary" onclick="closeModal()">Close</button></div>`);
        }

        // ════════════════════════════════════════════════════════
        //  REPORT FOUND ITEM  (save to DB)
        // ════════════════════════════════════════════════════════
        document.querySelector('#submitReportBtn')?.addEventListener('click', async function() {
            const btn = this;
            if (btn.disabled) return;
            
            const form     = document.querySelector('#report-item');
            const nameEl   = document.getElementById('reportItemName');
            const catEl    = document.getElementById('reportItemCategory');
            const locEl    = document.getElementById('reportItemLocation');
            const dateEl   = document.getElementById('reportItemDate');
            const descEl   = document.getElementById('reportItemDesc');
            const fileEl   = document.getElementById('reportItemImage');

            const name     = nameEl?.value.trim();
            const category = catEl?.value;
            const location = locEl?.value.trim();
            const date     = dateEl?.value;
            const desc     = descEl?.value.trim();

            if (!name || !category || !location || !date) {
                showToast('Please fill in all required fields.', true); return;
            }

            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';

            const fd = new FormData();
            fd.append('action',      'add');
            fd.append('name',        name);
            fd.append('category',    category);
            fd.append('location',    location);
            fd.append('found_date',  date);
            fd.append('description', desc);
            fd.append('portal',      'student');
            if (fileEl && fileEl.files[0]) {
                fd.append('image', fileEl.files[0]);
            }

            try {
                const res  = await fetch('api_items.php', { method:'POST', body:fd });
                const data = await res.json();
                if (data.success) {
                    openModal('Report Submitted!', `
                        <div style="text-align:center;padding:24px 0;">
                            <div style="width:72px;height:72px;background:rgba(16,185,129,0.1);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:32px;color:#10b981;"><i class="fas fa-check-circle"></i></div>
                            <h3 style="font-size:20px;font-weight:600;color:#111827;margin-bottom:8px;">Thank You!</h3>
                            <p style="font-size:14px;color:#6b7280;line-height:1.6;">Your report for "<strong>${escHtml(name)}</strong>" has been submitted. The admin will review and list it shortly.</p>
                        </div>
                        <div class="modal-actions"><button class="btn btn-primary" onclick="closeModal()" style="width:100%;justify-content:center;">Done</button></div>`);
                    nameEl.value = ''; catEl.selectedIndex = 0; if(locEl) locEl.value=''; if(dateEl) dateEl.value=''; if(descEl) descEl.value='';
                    if(fileEl) fileEl.value = '';
                    const preview = document.getElementById('reportImagePreviewArea');
                    if (preview) {
                        preview.innerHTML = `
                            <i class="fas fa-cloud-upload-alt" style="font-size:28px;margin-bottom:8px;display:block;"></i>
                            <div style="font-size:14px;">Click to upload or drag & drop</div>
                            <div style="font-size:12px;margin-top:4px;">PNG, JPG up to 5MB</div>`;
                        document.getElementById('reportImageDropZone').style.borderColor = '#e5e7eb';
                    }
                    showToast(`"${name}" reported successfully!`);
                    loadItems();
                    loadDashboardStats();
                } else {
                    showToast(data.message || 'Failed to submit report.', true);
                }
            } catch(err) { 
                showToast('Connection error.', true); 
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });

        // ════════════════════════════════════════════════════════
        //  PROFILE  (load from DB + save)
        // ════════════════════════════════════════════════════════
        async function loadProfile() {
            try {
                const res  = await fetch('api_profile.php?portal=student', { cache: 'no-store' });
                const data = await res.json();
                if (!data.success) return;
                const u = data.user;
                const fn = document.getElementById('profile-fullname');
                const un = document.getElementById('profile-username');
                const em = document.getElementById('profile-email');
                const gr = document.getElementById('profile-grade');
                if (fn) fn.value = u.fullname || '';
                if (un) un.value = u.username || '';
                if (em) em.value = u.email    || '';
                if (gr) gr.value = u.grade    || '';
            } catch(err) { /* silent */ }
        }

        document.querySelector('#my-profile .btn-primary')?.addEventListener('click', async () => {
            const fullname = document.getElementById('profile-fullname')?.value.trim();
            const email    = document.getElementById('profile-email')?.value.trim();
            const grade    = document.getElementById('profile-grade')?.value.trim();
            const password = document.querySelector('#my-profile input[type="password"]')?.value;
            const fd = new FormData();
            fd.append('action', 'update');
            fd.append('portal', 'student');
            if (fullname) fd.append('fullname', fullname);
            if (email)    fd.append('email',    email);
            if (grade)    fd.append('grade',    grade);
            if (password) fd.append('password', password);
            try {
                const res  = await fetch('api_profile.php', { method:'POST', body:fd });
                const data = await res.json();
                showToast(data.message || (data.success ? 'Profile saved!' : 'Save failed.'), !data.success);
            } catch(err) { showToast('Connection error.', true); }
        });

        // ── Notifications: Mark All Read ──────────────────────────────
        document.querySelector('#notifications .btn-secondary')?.addEventListener('click', function() {
            document.querySelectorAll('#notifications [style*="border-left"]').forEach(n => {
                n.style.opacity = '0.5';
                n.style.borderLeftColor = '#d1d5db';
            });
            showToast('All notifications marked as read.');
        });

        // ── Header Search & Filter ────────────────────────────────────
        document.querySelector('.search-box input')?.addEventListener('input', function() {
            triggerSearchAndFilter();
        });
        
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('filter-category') || e.target.classList.contains('filter-status')) {
                triggerSearchAndFilter();
            }
        });

        function triggerSearchAndFilter() {
            const activeSection = document.querySelector('.section.active');
            if (!activeSection) return;
            
            const q = (document.querySelector('.search-box input')?.value || '').toLowerCase();
            
            const catSelect = activeSection.querySelector('.filter-category');
            const statSelect = activeSection.querySelector('.filter-status');
            const categoryFilter = catSelect ? catSelect.value : 'All';
            const statusFilter = statSelect ? statSelect.value : 'All';
            
            activeSection.querySelectorAll('.data-table tbody tr').forEach(row => {
                if (row.querySelector('td')?.colSpan > 1) return; // skip empty state
                const matchesSearch = row.textContent.toLowerCase().includes(q);
                let matchesStatus = true;
                
                if (statusFilter !== 'All') {
                    const statusBadge = row.querySelector('.status-badge');
                    if (statusBadge) {
                        matchesStatus = statusBadge.textContent.includes(statusFilter);
                    }
                }
                
                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
            
            activeSection.querySelectorAll('.item-card').forEach(card => {
                const matchesSearch = card.textContent.toLowerCase().includes(q);
                const itemCat = card.querySelector('.item-card-category')?.textContent.trim();
                const itemStatus = card.querySelector('.status-badge')?.textContent.trim();
                
                const matchesCat = categoryFilter === 'All' || itemCat === categoryFilter;
                
                let matchesStatus = true;
                if (statusFilter !== 'All' && itemStatus) {
                    matchesStatus = itemStatus.includes(statusFilter);
                }
                
                card.style.display = (matchesSearch && matchesCat && matchesStatus) ? '' : 'none';
            });
        }

        // ── Image Drop Zone Helper ────────────────────────────────────
        function setupImageDropZone(dropZoneId, fileInputId, previewAreaId) {
            const dropZone = document.getElementById(dropZoneId);
            const fileInput = document.getElementById(fileInputId);
            const previewArea = document.getElementById(previewAreaId);
            if (!dropZone || !fileInput || !previewArea) return;

            dropZone.addEventListener('click', () => fileInput.click());
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#3b82f6';
                dropZone.style.background = 'rgba(59,130,246,0.04)';
            });
            dropZone.addEventListener('dragleave', () => {
                dropZone.style.borderColor = '#e5e7eb';
                dropZone.style.background = '#f9fafb';
            });
            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#e5e7eb';
                dropZone.style.background = '#f9fafb';
                if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                    fileInput.files = e.dataTransfer.files;
                    showPreview(e.dataTransfer.files[0]);
                }
            });

            fileInput.addEventListener('change', () => {
                if (fileInput.files && fileInput.files[0]) {
                    showPreview(fileInput.files[0]);
                }
            });

            function showPreview(file) {
                if (!file.type.startsWith('image/')) return;
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewArea.innerHTML = `
                        <img src="${e.target.result}" style="max-width:100%;max-height:140px;border-radius:8px;margin-bottom:8px;object-fit:contain;">
                        <p style="font-size:12px;color:#10b981;margin:0;font-weight:500;"><i class="fas fa-check-circle"></i> ${escHtml(file.name)}</p>
                        <p style="font-size:11px;color:#9ca3af;margin:2px 0 0;">${(file.size / 1024).toFixed(1)} KB</p>`;
                    dropZone.style.borderColor = '#10b981';
                };
                reader.readAsDataURL(file);
            }
        }

        // Initialize drop zones on load
        document.addEventListener('DOMContentLoaded', () => {
            setupImageDropZone('reportImageDropZone', 'reportItemImage', 'reportImagePreviewArea');
        });

        // ── OLD dead code below kept as stubs so nothing breaks ───────
        function viewClaimDetailLegacy(btn) { /* replaced by viewClaimDetail(id,item,date,status) */ }
    </script>
</body>
</html>