<?php
// ── Session guard ─────────────────────────────────────────────
session_name('gnhs_admin');
session_start();
if (empty($_SESSION['loggedIn']) || $_SESSION['userType'] !== 'admin') {
    header('Location: admin_login.php'); exit;
}
// Logout handler
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin_login.php'); exit;
}
$sessionAdminId  = htmlspecialchars($_SESSION['adminId']  ?? 'admin');
$sessionFullname = htmlspecialchars($_SESSION['fullname'] ?? 'Administrator');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GNHS Lost & Found - Admin Dashboard</title>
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

        .item-card-img .item-id {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(0,0,0,0.5);
            color: white;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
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
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="user-info">
                <div class="user-name" id="admin-name"><?= $sessionFullname ?></div>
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
            <a href="#" class="nav-item" data-section="listed-items">
                <i class="fas fa-list"></i>
                <span>Listed Found Items</span>
            </a>
            <a href="#" class="nav-item" data-section="claims">
                <i class="fas fa-file-alt"></i>
                <span>Claims Management</span>
            </a>
            <a href="#" class="nav-item" data-section="pages">
                <i class="fas fa-folder"></i>
                <span>Pages</span>
            </a>
            <a href="#" class="nav-item" data-section="reports">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
            <a href="#" class="nav-item" data-section="manage-students">
                <i class="fas fa-users"></i>
                <span>Manage Students</span>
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
                <h1 class="page-title">Admin Dashboard</h1>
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
                    <div class="user-menu" id="admin-initial">A</div>
                </div>
            </div>
        </header>

        <div class="content">
            <!-- Dashboard Section -->
            <div id="dashboard" class="section active">
                <div class="dashboard-grid">
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon blue"><i class="fas fa-box-open"></i></div>
                            <div class="stat-trend trend-up"><i class="fas fa-arrow-up"></i> 12%</div>
                        </div>
                        <div class="stat-label">Total Found Items</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">0 this week</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                            <div class="stat-trend trend-up"><i class="fas fa-minus"></i> 0%</div>
                        </div>
                        <div class="stat-label">Items Claimed</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">0% claim rate</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                            <div class="stat-trend trend-down"><i class="fas fa-minus"></i> 0%</div>
                        </div>
                        <div class="stat-label">Pending Claims</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">Needs review</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-header">
                            <div class="stat-icon red"><i class="fas fa-users"></i></div>
                            <div class="stat-trend trend-up"><i class="fas fa-minus"></i> 0%</div>
                        </div>
                        <div class="stat-label">Registered Students</div>
                        <div class="stat-value">0</div>
                        <div class="stat-subtext">0 new this month</div>
                    </div>
                </div>

                <div style="background:white;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.05);border:1px solid #f3f4f6;">
                    <div class="section-header">
                        <h2 class="section-title">Recent Activity</h2>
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
                                    <th>Item</th>
                                    <th>Reported By</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-history"></i></div>
                                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No recent activity</div>
                                        <div style="font-size:13px;">Activity will show up here once users interact.</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Listed Found Items Section -->
            <div id="listed-items" class="section">
                <div class="section-header">
                    <h2 class="section-title">Listed Found Items</h2>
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
                        <button class="btn btn-primary"><i class="fas fa-plus"></i> Add Item</button>
                    </div>
                </div>
                <div class="items-grid">
                </div>
            </div>

            <!-- Claims Management Section -->
            <div id="claims" class="section">
                <div class="section-header">
                    <h2 class="section-title">Claims Management</h2>
                    <div class="section-actions">
                        <select class="filter-status btn btn-secondary" style="border: 1px solid #e5e7eb; background: white; outline: none; padding: 8px 12px; border-radius: 8px; font-size: 14px; cursor: pointer; color: #374151;">
                            <option value="All">All Statuses</option>
                            <option value="Pending">Pending Review</option>
                            <option value="Approved">Approved</option>
                            <option value="Denied">Denied</option>
                        </select>
                        <button class="btn btn-secondary"><i class="fas fa-download"></i> Export</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Claim ID</th>
                                <th>Student</th>
                                <th>Item Claimed</th>
                                <th>Date Filed</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                    <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-inbox"></i></div>
                                    <div style="font-weight:600;color:#374151;margin-bottom:4px;">No claims yet</div>
                                    <div style="font-size:13px;">Students haven't submitted any claims.</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pages Section -->
            <div id="pages" class="section">
                <div class="section-header">
                    <h2 class="section-title">Pages Management</h2>
                    <div class="section-actions">
                        <button class="btn btn-primary"><i class="fas fa-plus"></i> New Page</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Page Title</th>
                                <th>Slug</th>
                                <th>Last Modified</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="5" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                    <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-file-alt"></i></div>
                                    <div style="font-weight:600;color:#374151;margin-bottom:4px;">No pages found</div>
                                    <div style="font-size:13px;">Click "New Page" to create content.</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Reports Section -->
            <div id="reports" class="section">
                <div class="section-header">
                    <h2 class="section-title">Student Reports</h2>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(450px, 1fr));gap:24px;">
                    <div style="background:white;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.05);border:1px solid #f3f4f6;display:flex;flex-direction:column;">
                        <h3 class="section-title" style="margin-bottom:16px;font-size:18px;">Pending Reports</h3>
                        <div class="table-responsive" style="flex:1;">
                            <table class="data-table" id="pending-reports-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Location</th>
                                        <th>Reporter</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                            <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-clipboard-check"></i></div>
                                            <div style="font-weight:600;color:#374151;margin-bottom:4px;">No pending reports</div>
                                            <div style="font-size:13px;">Student reports needing approval will appear here.</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div style="background:white;border-radius:16px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.05);border:1px solid #f3f4f6;display:flex;flex-direction:column;">
                        <h3 class="section-title" style="margin-bottom:16px;font-size:18px;">Manage Reported Students</h3>
                        <div class="table-responsive" style="flex:1;">
                            <table class="data-table" id="reported-students-table">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>ID</th>
                                        <th style="text-align:center;">Total</th>
                                        <th style="text-align:center;">Appr.</th>
                                        <th style="text-align:center;">Rej.</th>
                                        <th style="text-align:center;">Pend.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                            <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-users-cog"></i></div>
                                            <div style="font-weight:600;color:#374151;margin-bottom:4px;">No student reports yet</div>
                                            <div style="font-size:13px;">Students who submit reports will be tracked here.</div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manage Students Section -->
            <div id="manage-students" class="section">
                <div class="section-header">
                    <h2 class="section-title">Manage Students</h2>
                    <div class="section-actions">
                        <button class="btn btn-secondary"><i class="fas fa-search"></i> Search</button>
                        <button class="btn btn-primary"><i class="fas fa-user-plus"></i> Add Student</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Grade & Section</th>
                                <th>Email</th>
                                <th>Claims</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                                    <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-users-slash"></i></div>
                                    <div style="font-weight:600;color:#374151;margin-bottom:4px;">No students registered</div>
                                    <div style="font-size:13px;">Click "Add Student" to register users.</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <button class="btn btn-secondary" style="margin:0 auto;"><i class="fas fa-camera"></i> Change Photo</button>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Full Name</label>
                            <input type="text" id="profile-name" value="Administrator" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Admin ID</label>
                            <input type="text" id="profile-id" value="ADM-001" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;background:#f9fafb;font-family:inherit;" readonly>
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Email</label>
                            <input type="email" value="admin@gnhs.edu.ph" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;">Role</label>
                            <input type="text" value="System Administrator" style="width:100%;padding:10px 14px;border:1px solid #e5e7eb;border-radius:8px;font-size:14px;outline:none;background:#f9fafb;font-family:inherit;" readonly>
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
        const SESSION_ADMIN_ID  = '<?= $sessionAdminId ?>';
        const SESSION_FULLNAME  = '<?= $sessionFullname ?>';

        // ── Init ──────────────────────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('admin-name').textContent    = SESSION_FULLNAME;
            document.getElementById('admin-initial').textContent = SESSION_FULLNAME.charAt(0).toUpperCase();
            document.getElementById('profile-name').value = SESSION_FULLNAME;
            document.getElementById('profile-id').value   = SESSION_ADMIN_ID;
            loadDashboardStats();
            loadItems();
            loadClaims();
            loadStudents();
            loadAdminProfile();
        });

        // ── Sidebar & Navigation ──────────────────────────────────────
        const menuToggle = document.querySelector('.menu-toggle');
        const sidebar = document.querySelector('.sidebar');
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
            window.location.href = 'admin.php?logout=1';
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

        // ── Icon map ──────────────────────────────────────────────────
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

        // ════════════════════════════════════════════════════════
        //  DASHBOARD STATS
        // ════════════════════════════════════════════════════════
        async function loadDashboardStats() {
            try {
                const [itemsRes, claimsRes, studentsRes] = await Promise.all([
                    fetch('api_items.php?portal=admin', { cache: 'no-store' }),
                    fetch('api_claims.php?portal=admin', { cache: 'no-store' }),
                    fetch('api_students.php', { cache: 'no-store' })
                ]);
                const items    = (await itemsRes.json()).data    || [];
                const claims   = (await claimsRes.json()).data   || [];
                const students = (await studentsRes.json()).data || [];

                const available = items.filter(i => i.status === 'available').length;
                const pending   = claims.filter(c => c.status === 'pending').length;
                const claimed   = items.filter(i => i.status === 'claimed').length;

                const statVals = document.querySelectorAll('#dashboard .stat-value');
                if (statVals[0]) statVals[0].textContent = items.length;
                if (statVals[1]) statVals[1].textContent = pending;
                if (statVals[2]) statVals[2].textContent = claimed;
                if (statVals[3]) statVals[3].textContent = students.length;

                // Recent activity table
                const tbody = document.querySelector('#dashboard .data-table tbody');
                if (!tbody) return;
                if (claims.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-history"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No recent activity</div>
                        <div style="font-size:13px;">Activities will appear here.</div></td></tr>`;
                } else {
                    tbody.innerHTML = claims.slice(0, 10).map(c => `
                        <tr>
                            <td>Claim Submitted</td>
                            <td>${escHtml(c.item_name)}</td>
                            <td>${formatDate(c.created_at)}</td>
                            <td>${statusBadge(c.status)}</td>
                        </tr>`).join('');
                }

                // --- Reports Section Update ---
                const pendingReportsTbody = document.querySelector('#pending-reports-table tbody');
                if (pendingReportsTbody) {
                    const reportedItems = items.filter(i => i.status === 'reported');
                    if (reportedItems.length === 0) {
                        pendingReportsTbody.innerHTML = `<tr><td colspan="4" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                            <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-clipboard-check"></i></div>
                            <div style="font-weight:600;color:#374151;margin-bottom:4px;">No pending reports</div>
                            <div style="font-size:13px;">Student reports needing approval will appear here.</div></td></tr>`;
                    } else {
                        pendingReportsTbody.innerHTML = reportedItems.map(i => `
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        ${i.image_path ? `<img src="${escHtml(i.image_path)}" style="width:32px;height:32px;border-radius:6px;object-fit:cover;">` : `<div style="width:32px;height:32px;border-radius:6px;background:#f3f4f6;display:flex;align-items:center;justify-content:center;color:#9ca3af;"><i class="fas fa-box"></i></div>`}
                                        <div style="font-weight:500;color:#111827;">${escHtml(i.name)}</div>
                                    </div>
                                </td>
                                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:100px;">${escHtml(i.location)}</td>
                                <td style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:100px;">${escHtml(i.reporter || 'Unknown')}</td>
                                <td style="white-space:nowrap;">
                                    <div style="display:flex;align-items:center;gap:6px;">
                                        <button class="btn btn-secondary" title="View Details" onclick="viewReport(${i.id})" style="padding:6px 8px;font-size:12px;"><i class="fas fa-eye"></i></button>
                                        <button class="btn btn-primary" title="Approve Report" onclick="approveReport(${i.id})" style="padding:6px 8px;font-size:12px;"><i class="fas fa-check"></i></button>
                                        <button class="btn btn-secondary" title="Reject Report" onclick="rejectReport(${i.id})" style="padding:6px 8px;font-size:12px;color:#ef4444;border-color:#fca5a5;background:#fef2f2;"><i class="fas fa-times"></i></button>
                                    </div>
                                </td>
                            </tr>`).join('');
                    }
                }

                const reportedStudentsTbody = document.querySelector('#reported-students-table tbody');
                if (reportedStudentsTbody) {
                    const studentStats = {};
                    items.forEach(i => {
                        if (i.reporter) {
                            if (!studentStats[i.reporter]) studentStats[i.reporter] = { total: 0, approved: 0, rejected: 0, pending: 0 };
                            studentStats[i.reporter].total++;
                            if (i.status === 'reported') studentStats[i.reporter].pending++;
                            else if (i.status === 'rejected') studentStats[i.reporter].rejected++;
                            else studentStats[i.reporter].approved++;
                        }
                    });
                    const studentArray = Object.keys(studentStats).map(name => ({ name, ...studentStats[name] })).sort((a, b) => b.total - a.total);
                    if (studentArray.length === 0) {
                        reportedStudentsTbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                            <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-users-cog"></i></div>
                            <div style="font-weight:600;color:#374151;margin-bottom:4px;">No student reports yet</div>
                            <div style="font-size:13px;">Students who submit reports will be tracked here.</div></td></tr>`;
                    } else {
                        reportedStudentsTbody.innerHTML = studentArray.map(s => `
                            <tr>
                                <td style="font-weight:500; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:120px;" title="${escHtml(s.name)}">${escHtml(s.name)}</td>
                                <td style="color:#6b7280;">Student</td>
                                <td style="text-align:center;">${s.total}</td>
                                <td style="text-align:center;"><span style="color:#10b981;font-weight:500;">${s.approved}</span></td>
                                <td style="text-align:center;"><span style="color:#ef4444;font-weight:500;">${s.rejected}</span></td>
                                <td style="text-align:center;"><span style="color:#f59e0b;font-weight:500;">${s.pending}</span></td>
                            </tr>`).join('');
                    }
                }
            } catch(err) { console.error('Stats error:', err); }
        }

        // ════════════════════════════════════════════════════════
        //  ITEMS
        // ════════════════════════════════════════════════════════
        async function loadItems() {
            try {
                const res  = await fetch('api_items.php?portal=admin', { cache: 'no-store' });
                const data = await res.json();
                const items = data.data || [];
                const grid  = document.querySelector('#listed-items .items-grid');
                if (!grid) return;

                const publicItems = items.filter(i => i.status !== 'reported' && i.status !== 'rejected');

                if (publicItems.length === 0) {
                    grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:60px 20px;color:#9ca3af;">
                        <div style="font-size:48px;margin-bottom:16px;color:#d1d5db;"><i class="fas fa-box-open"></i></div>
                        <div style="font-weight:600;color:#374151;font-size:16px;margin-bottom:4px;">No items listed yet</div>
                        <div style="font-size:13px;">Click "Add Item" to list a found item.</div></div>`;
                    return;
                }
                grid.innerHTML = publicItems.map(item => renderItemCard(item)).join('');
            } catch(err) { console.error('Items error:', err); }
        }

        // ── REPORT ACTIONS ─────────────────────────────────────────────
        async function approveReport(id) {
            if (!confirm('Approve this reported item to be listed publicly?')) return;
            try {
                const fd = new FormData();
                fd.append('action', 'update_status');
                fd.append('id', id);
                fd.append('status', 'available');
                fd.append('portal', 'admin');
                const res = await fetch('api_items.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showToast('Report approved successfully!');
                    loadDashboardStats();
                    loadItems();
                } else {
                    showToast(data.message || 'Failed to approve report.', true);
                }
            } catch(err) { showToast('Connection error', true); }
        }

        async function rejectReport(id) {
            if (!confirm('Reject this reported item? It will not be listed.')) return;
            try {
                const fd = new FormData();
                fd.append('action', 'update_status');
                fd.append('id', id);
                fd.append('status', 'rejected');
                fd.append('portal', 'admin');
                const res = await fetch('api_items.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showToast('Report rejected.');
                    loadDashboardStats();
                } else {
                    showToast(data.message || 'Failed to reject report.', true);
                }
            } catch(err) { showToast('Connection error', true); }
        }

        async function viewReport(id) {
            try {
                const res = await fetch('api_items.php?portal=admin', { cache: 'no-store' });
                const data = await res.json();
                const item = (data.data || []).find(i => i.id == id);
                if (!item) return;

                const imgDisplayHtml = item.image_path ? 
                    `<div style="width:120px;height:120px;margin:0 auto 16px;border-radius:16px;background:url('${escHtml(item.image_path)}') center/cover no-repeat;"></div>` : 
                    `<div style="width:80px;height:80px;background:linear-gradient(135deg,#f0f4ff,#e8ecf4);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;color:#94a3b8;"><i class="fas fa-box"></i></div>`;
                
                openModal('Report Details', `
                    <div style="text-align:center;padding:20px 0;">
                        ${imgDisplayHtml}
                        <h3 style="font-size:20px;font-weight:600;color:#111827;">${escHtml(item.name)}</h3>
                        <span style="font-size:12px;color:#6b7280;">#${String(item.id).padStart(3,'0')}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px;">
                        <div style="background:#f9fafb;padding:12px;border-radius:8px;">
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Category</div>
                            <div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(item.category)}</div>
                        </div>
                        <div style="background:#f9fafb;padding:12px;border-radius:8px;">
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Reporter</div>
                            <div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(item.reporter || 'Unknown')}</div>
                        </div>
                        <div style="background:#f9fafb;padding:12px;border-radius:8px;">
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Location Found</div>
                            <div style="font-size:14px;color:#111827;margin-top:4px;">${escHtml(item.location)}</div>
                        </div>
                        <div style="background:#f9fafb;padding:12px;border-radius:8px;">
                            <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Date Found</div>
                            <div style="font-size:14px;color:#111827;margin-top:4px;">${formatDate(item.found_date)}</div>
                        </div>
                    </div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;margin-top:12px;">
                        <div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Description</div>
                        <div style="font-size:14px;color:#111827;margin-top:4px;white-space:pre-wrap;">${escHtml(item.description || 'No description provided.')}</div>
                    </div>
                    <div class="modal-actions" style="margin-top:20px;">
                        <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                        <button class="btn btn-primary" onclick="approveReport(${item.id}); closeModal();"><i class="fas fa-check"></i> Approve</button>
                    </div>
                `);
            } catch (err) {}
        }

        function renderItemCard(item) {
            const icon = iconMap[item.category] || 'fa-box';
            const statusClass = item.status === 'available' ? 'status-available' :
                                item.status === 'claimed'   ? 'status-claimed'   : 'status-pending';
            const statusLabel = item.status === 'available' ? 'Available' :
                                item.status === 'claimed'   ? 'Claimed'   : 'Pending';
            const dateFormatted = formatDate(item.found_date);
            const hasImage = item.image_path && item.image_path.length > 0;
            const imgHtml = hasImage
                ? `<img class="item-photo" src="${escHtml(item.image_path)}" alt="${escHtml(item.name)}">`
                : `<i class="fas ${icon}"></i>`;
            return `
                <div class="item-card" data-id="${item.id}" data-image="${escHtml(item.image_path || '')}">
                    <div class="item-card-img">
                        <span class="item-id">#${String(item.id).padStart(3,'0')}</span>
                        ${imgHtml}
                        <span class="item-status"><span class="status-badge ${statusClass}">
                            <i class="fas ${item.status === 'available' ? 'fa-check' : item.status === 'claimed' ? 'fa-box' : 'fa-clock'}"></i>
                            ${statusLabel}
                        </span></span>
                    </div>
                    <div class="item-card-body">
                        <div class="item-card-category">${escHtml(item.category)}</div>
                        <div class="item-card-title">${escHtml(item.name)}</div>
                        <div class="item-card-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${escHtml(item.location)}</span>
                            <span><i class="fas fa-calendar"></i> ${dateFormatted}</span>
                        </div>
                        <div class="item-card-actions">
                            <button class="btn btn-secondary" onclick="viewItem(this)"><i class="fas fa-eye"></i> View</button>
                            <button class="btn btn-primary" onclick="editItem(this)"><i class="fas fa-edit"></i> Edit</button>
                        </div>
                    </div>
                </div>`;
        }

        // Add Item button
        document.addEventListener('click', (e) => {
            const addBtn = e.target.closest('.section-actions .btn-primary');
            if (addBtn && addBtn.closest('#listed-items')) openAddItemModal();
        });

        function openAddItemModal() {
            openModal('Add Found Item', `
                <div class="modal-field"><label>Item Name *</label>
                    <input type="text" id="newItemName" placeholder="e.g. Blue Water Bottle"></div>
                <div class="modal-field"><label>Category *</label>
                    <select id="newItemCategory">
                        <option value="">Select a category</option>
                        <option>Personal Items</option><option>School Supplies</option>
                        <option>Electronics</option><option>Clothing</option>
                        <option>Accessories</option><option>Books</option>
                        <option>ID/Cards</option><option>Others</option>
                    </select></div>
                <div class="modal-field"><label>Found Location *</label>
                    <input type="text" id="newItemLocation" placeholder="e.g. Canteen, Room 204"></div>
                <div class="modal-field"><label>Date Found *</label>
                    <input type="date" id="newItemDate"></div>
                <div class="modal-field"><label>Description</label>
                    <textarea id="newItemDesc" rows="3" placeholder="Additional details..."></textarea></div>
                <div class="modal-field"><label>Upload Image (Optional)</label>
                    <div id="imageDropZone" style="border:2px dashed #d1d5db;border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:all 0.3s;background:#f9fafb;">
                        <div id="imagePreviewArea">
                            <i class="fas fa-cloud-upload-alt" style="font-size:28px;color:#9ca3af;margin-bottom:8px;display:block;"></i>
                            <p style="font-size:13px;color:#6b7280;margin:0;">Click or drag & drop an image here</p>
                            <p style="font-size:11px;color:#9ca3af;margin:4px 0 0;">JPG, PNG, GIF, WebP (max 5MB)</p>
                        </div>
                    </div>
                    <input type="file" id="newItemImage" accept="image/*" style="display:none;">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="saveNewItem()"><i class="fas fa-plus"></i> Add Item</button>
                </div>`);
            document.getElementById('newItemDate').valueAsDate = new Date();
            setupImageDropZone('imageDropZone', 'newItemImage', 'imagePreviewArea');
        }

        async function saveNewItem() {
            const name     = document.getElementById('newItemName').value.trim();
            const category = document.getElementById('newItemCategory').value;
            const location = document.getElementById('newItemLocation').value.trim();
            const date     = document.getElementById('newItemDate').value;
            const desc     = document.getElementById('newItemDesc').value.trim();
            const imageInput = document.getElementById('newItemImage');
            if (!name || !category || !location || !date) {
                showToast('Please fill in all required fields.', true); return;
            }
            const fd = new FormData();
            fd.append('action', 'add'); fd.append('name', name);
            fd.append('category', category); fd.append('location', location);
            fd.append('found_date', date); fd.append('description', desc);
            fd.append('portal', 'admin');
            if (imageInput && imageInput.files && imageInput.files[0]) {
                fd.append('image', imageInput.files[0]);
            }
            try {
                const res  = await fetch('api_items.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    closeModal();
                    showToast(`"${name}" added successfully!`);
                    loadItems();
                    loadDashboardStats();
                } else { showToast(data.message || 'Failed to add item.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        function viewItem(btn) {
            const card = btn.closest('.item-card');
            const id       = card.dataset.id;
            const title    = card.querySelector('.item-card-title').textContent;
            const category = card.querySelector('.item-card-category').textContent;
            const meta     = card.querySelectorAll('.item-card-meta span');
            const location = meta[0]?.textContent.trim() || '';
            const date     = meta[1]?.textContent.trim() || '';
            const status   = card.querySelector('.status-badge')?.textContent.trim() || '';
            const imagePath = card.dataset.image || '';
            const icon     = card.querySelector('.item-card-img > i')?.className || '';
            let imgDisplayHtml;
            if (imagePath) {
                imgDisplayHtml = `<div style="width:160px;height:160px;margin:0 auto 16px;border-radius:16px;background:url('${escHtml(imagePath)}') center/contain no-repeat;box-shadow:0 4px 12px rgba(0,0,0,0.1);"></div>`;
            } else {
                imgDisplayHtml = `<div style="width:80px;height:80px;background:linear-gradient(135deg,#f0f4ff,#e8ecf4);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;color:#94a3b8;"><i class="${icon}"></i></div>`;
            }
            openModal('Item Details', `
                <div style="text-align:center;padding:20px 0;">
                    ${imgDisplayHtml}
                    <h3 style="font-size:20px;font-weight:600;color:#111827;">${title}</h3>
                    <span style="font-size:12px;color:#6b7280;">#${String(id).padStart(3,'0')}</span>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px;">
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Category</div><div style="font-size:14px;color:#111827;margin-top:4px;">${category}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Status</div><div style="font-size:14px;color:#111827;margin-top:4px;">${status}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Location</div><div style="font-size:14px;color:#111827;margin-top:4px;">${location}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Date Found</div><div style="font-size:14px;color:#111827;margin-top:4px;">${date}</div></div>
                </div>
                <div class="modal-actions" style="margin-top:20px;">
                    <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                    <button class="btn btn-danger" style="padding:10px 20px;background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.2);border-radius:8px;cursor:pointer;font-size:14px;font-weight:500;" onclick="deleteItem(${id}, '${escHtml(title)}')"><i class="fas fa-trash"></i> Delete</button>
                </div>`);
        }

        function editItem(btn) {
            const card     = btn.closest('.item-card');
            const id       = card.dataset.id;
            const title    = card.querySelector('.item-card-title').textContent;
            const category = card.querySelector('.item-card-category').textContent;
            const meta     = card.querySelectorAll('.item-card-meta span');
            const location = meta[0]?.textContent.replace(/.*\s/, '').trim() || '';
            const imagePath = card.dataset.image || '';
            const statusBadgeEl = card.querySelector('.status-badge');
            const currentStatus = statusBadgeEl?.textContent.trim().toLowerCase().includes('available') ? 'available' :
                                  statusBadgeEl?.textContent.trim().toLowerCase().includes('claimed')   ? 'claimed'   : 'pending';
            const currentImgPreview = imagePath
                ? `<img src="${escHtml(imagePath)}" style="max-width:100%;max-height:120px;border-radius:8px;margin-bottom:8px;object-fit:contain;">
                   <p style="font-size:11px;color:#9ca3af;margin:0;">Choose a new file to replace</p>`
                : `<i class="fas fa-cloud-upload-alt" style="font-size:28px;color:#9ca3af;margin-bottom:8px;display:block;"></i>
                   <p style="font-size:13px;color:#6b7280;margin:0;">Click or drag & drop an image here</p>
                   <p style="font-size:11px;color:#9ca3af;margin:4px 0 0;">JPG, PNG, GIF, WebP (max 5MB)</p>`;
            openModal('Edit Item', `
                <div class="modal-field"><label>Item Name</label>
                    <input type="text" id="editItemName" value="${escHtml(title)}"></div>
                <div class="modal-field"><label>Category</label>
                    <select id="editItemCategory">
                        ${['Personal Items','School Supplies','Electronics','Clothing','Accessories','Books','ID/Cards','Others']
                            .map(c => `<option ${c===category?'selected':''}>${c}</option>`).join('')}
                    </select></div>
                <div class="modal-field"><label>Found Location</label>
                    <input type="text" id="editItemLocation" value="${escHtml(location)}"></div>
                <div class="modal-field"><label>Status</label>
                    <select id="editItemStatus">
                        <option value="available" ${currentStatus==='available'?'selected':''}>Available</option>
                        <option value="pending"   ${currentStatus==='pending'  ?'selected':''}>Pending</option>
                        <option value="claimed"   ${currentStatus==='claimed'  ?'selected':''}>Claimed</option>
                    </select></div>
                <div class="modal-field"><label>Image (Optional)</label>
                    <div id="editImageDropZone" style="border:2px dashed #d1d5db;border-radius:10px;padding:24px;text-align:center;cursor:pointer;transition:all 0.3s;background:#f9fafb;">
                        <div id="editImagePreviewArea">${currentImgPreview}</div>
                    </div>
                    <input type="file" id="editItemImage" accept="image/*" style="display:none;">
                </div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" data-item-id="${id}" onclick="saveEditItem(this)"><i class="fas fa-save"></i> Save</button>
                </div>`);
            setupImageDropZone('editImageDropZone', 'editItemImage', 'editImagePreviewArea');
        }

        async function saveEditItem(btn) {
            const id       = btn.getAttribute('data-item-id');
            const name     = document.getElementById('editItemName').value.trim();
            const category = document.getElementById('editItemCategory').value;
            const location = document.getElementById('editItemLocation').value.trim();
            const status   = document.getElementById('editItemStatus').value;
            const imageInput = document.getElementById('editItemImage');
            if (!name) { showToast('Item name is required.', true); return; }
            const fd = new FormData();
            fd.append('action','edit'); fd.append('id', id); fd.append('name', name);
            fd.append('category', category); fd.append('location', location); fd.append('status', status);
            fd.append('portal', 'admin');
            if (imageInput && imageInput.files && imageInput.files[0]) {
                fd.append('image', imageInput.files[0]);
            }
            try {
                const res  = await fetch('api_items.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) { closeModal(); showToast(`"${name}" updated!`); loadItems(); loadDashboardStats(); }
                else { showToast(data.message || 'Update failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        async function deleteItem(id, name) {
            if (!confirm(`Delete "${name}"? This cannot be undone.`)) return;
            const fd = new FormData();
            fd.append('action','delete'); fd.append('id', id);
            fd.append('portal', 'admin');
            try {
                const res  = await fetch('api_items.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) { closeModal(); showToast(`"${name}" deleted.`); loadItems(); loadDashboardStats(); }
                else { showToast(data.message || 'Delete failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        // ════════════════════════════════════════════════════════
        //  CLAIMS
        // ════════════════════════════════════════════════════════
        async function loadClaims() {
            try {
                const res   = await fetch('api_claims.php?portal=admin', { cache: 'no-store' });
                const data  = await res.json();
                const claims = data.data || [];
                const tbody  = document.querySelector('#claims .data-table tbody');
                if (!tbody) return;
                if (claims.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-inbox"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No claims yet</div>
                        <div style="font-size:13px;">Students haven't submitted any claims.</div></td></tr>`;
                    return;
                }
                tbody.innerHTML = claims.map(c => `
                    <tr>
                        <td>#C-${String(c.id).padStart(3,'0')}</td>
                        <td>${escHtml(c.student_name)}</td>
                        <td>${escHtml(c.item_name)}</td>
                        <td>${formatDate(c.created_at)}</td>
                        <td>${statusBadge(c.status)}</td>
                        <td>
                            ${c.status === 'pending' ? `
                                <button class="btn btn-primary"   style="padding:4px 10px;font-size:12px;" onclick="approveClaim(${c.id}, this)"><i class="fas fa-check"></i> Approve</button>
                                <button class="btn btn-secondary" style="padding:4px 10px;font-size:12px;margin-left:4px;" onclick="denyClaim(${c.id}, this)"><i class="fas fa-times"></i> Deny</button>
                            ` : `<button class="btn btn-secondary" style="padding:4px 10px;font-size:12px;" onclick="viewClaimDetail(${c.id},'${escHtml(c.student_name)}','${escHtml(c.item_name)}','${formatDate(c.created_at)}','${c.status}')"><i class="fas fa-eye"></i> View</button>`}
                        </td>
                    </tr>`).join('');
            } catch(err) { console.error('Claims error:', err); }
        }

        async function approveClaim(id, btn) {
            const fd = new FormData(); fd.append('action','approve'); fd.append('claim_id', id); fd.append('portal', 'admin');
            try {
                const res  = await fetch('api_claims.php', { method:'POST', body: fd });
                const data = await res.json();
                if (data.success) { showToast(`Claim #C-${String(id).padStart(3,'0')} approved!`); loadClaims(); loadItems(); loadDashboardStats(); }
                else { showToast(data.message||'Failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        async function denyClaim(id, btn) {
            const fd = new FormData(); fd.append('action','deny'); fd.append('claim_id', id); fd.append('portal', 'admin');
            try {
                const res  = await fetch('api_claims.php', { method:'POST', body: fd });
                const data = await res.json();
                if (data.success) { showToast(`Claim #C-${String(id).padStart(3,'0')} denied.`); loadClaims(); loadItems(); loadDashboardStats(); }
                else { showToast(data.message||'Failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        function viewClaimDetail(id, student, item, date, status) {
            openModal('Claim Details', `
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Claim ID</div><div style="font-size:14px;color:#111827;margin-top:4px;">#C-${String(id).padStart(3,'0')}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Student</div><div style="font-size:14px;color:#111827;margin-top:4px;">${student}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Item</div><div style="font-size:14px;color:#111827;margin-top:4px;">${item}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Date Filed</div><div style="font-size:14px;color:#111827;margin-top:4px;">${date}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;grid-column:span 2;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Status</div><div style="margin-top:6px;">${statusBadge(status)}</div></div>
                </div>
                <div class="modal-actions" style="margin-top:16px;"><button class="btn btn-secondary" onclick="closeModal()">Close</button></div>`);
        }

        // ════════════════════════════════════════════════════════
        //  STUDENTS
        // ════════════════════════════════════════════════════════
        async function loadStudents() {
            try {
                const res   = await fetch('api_students.php', { cache: 'no-store' });
                const data  = await res.json();
                const students = data.data || [];
                const tbody = document.querySelector('#manage-students .data-table tbody');
                if (!tbody) return;
                if (students.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px 20px;color:#9ca3af;">
                        <div style="font-size:32px;margin-bottom:12px;color:#d1d5db;"><i class="fas fa-users-slash"></i></div>
                        <div style="font-weight:600;color:#374151;margin-bottom:4px;">No students registered</div>
                        <div style="font-size:13px;">Students appear here once they sign up.</div></td></tr>`;
                    return;
                }
                tbody.innerHTML = students.map(s => `
                    <tr>
                        <td>${escHtml(s.username)}</td>
                        <td>${escHtml(s.fullname)}</td>
                        <td>${escHtml(s.grade || '—')}</td>
                        <td>${escHtml(s.email)}</td>
                        <td>${s.claims_count}</td>
                        <td>
                            <button class="btn btn-secondary" style="padding:4px 10px;font-size:12px;" onclick="viewStudent(${s.id},'${escHtml(s.username)}','${escHtml(s.fullname)}','${escHtml(s.grade||'')}','${escHtml(s.email)}','${s.claims_count}')"><i class="fas fa-eye"></i> View</button>
                            <button class="btn btn-secondary" style="padding:4px 10px;font-size:12px;margin-left:4px;" onclick="editStudent(${s.id},'${escHtml(s.fullname)}','${escHtml(s.grade||'')}','${escHtml(s.email)}')"><i class="fas fa-edit"></i> Edit</button>
                        </td>
                    </tr>`).join('');
            } catch(err) { console.error('Students error:', err); }
        }

        function viewStudent(id, username, fullname, grade, email, claims) {
            openModal('Student Details', `
                <div style="text-align:center;padding:16px 0;">
                    <div style="width:64px;height:64px;background:linear-gradient(135deg,#3b82f6,#2563eb);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:24px;color:white;"><i class="fas fa-user"></i></div>
                    <h3 style="font-size:18px;font-weight:600;color:#111827;">${fullname}</h3>
                    <p style="font-size:13px;color:#6b7280;">@${username}</p>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Grade</div><div style="font-size:14px;color:#111827;margin-top:4px;">${grade||'—'}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Email</div><div style="font-size:14px;color:#111827;margin-top:4px;">${email}</div></div>
                    <div style="background:#f9fafb;padding:12px;border-radius:8px;"><div style="font-size:11px;color:#9ca3af;text-transform:uppercase;font-weight:600;">Claims</div><div style="font-size:14px;color:#111827;margin-top:4px;">${claims}</div></div>
                </div>
                <div class="modal-actions" style="margin-top:16px;">
                    <button class="btn btn-secondary" onclick="closeModal()">Close</button>
                    <button class="btn btn-danger" style="padding:10px 20px;background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.2);border-radius:8px;cursor:pointer;font-size:14px;font-weight:500;" onclick="deleteStudent(${id},'${fullname}')"><i class="fas fa-trash"></i> Delete</button>
                </div>`);
        }

        function editStudent(id, fullname, grade, email) {
            openModal('Edit Student', `
                <div class="modal-field"><label>Full Name</label><input type="text" id="editStudentName" value="${fullname}"></div>
                <div class="modal-field"><label>Grade & Section</label><input type="text" id="editStudentGrade" value="${grade}" placeholder="e.g. Grade 10 - Einstein"></div>
                <div class="modal-field"><label>Email</label><input type="email" id="editStudentEmail" value="${email}"></div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" data-student-id="${id}" onclick="saveEditStudent(this)"><i class="fas fa-save"></i> Save</button>
                </div>`);
        }

        async function saveEditStudent(btn) {
            const id      = btn.getAttribute('data-student-id');
            const name    = document.getElementById('editStudentName').value.trim();
            const grade   = document.getElementById('editStudentGrade').value.trim();
            const email   = document.getElementById('editStudentEmail').value.trim();
            if (!name || !email) { showToast('Name and email are required.', true); return; }
            const fd = new FormData();
            fd.append('action','edit'); fd.append('id', id); fd.append('fullname', name);
            fd.append('grade', grade); fd.append('email', email);
            try {
                const res  = await fetch('api_students.php', { method:'POST', body: fd });
                const data = await res.json();
                if (data.success) { closeModal(); showToast('Student updated!'); loadStudents(); }
                else { showToast(data.message||'Update failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        async function deleteStudent(id, name) {
            if (!confirm(`Delete student "${name}"? This cannot be undone.`)) return;
            const fd = new FormData(); fd.append('action','delete'); fd.append('id', id);
            try {
                const res  = await fetch('api_students.php', { method:'POST', body: fd });
                const data = await res.json();
                if (data.success) { closeModal(); showToast(`"${name}" deleted.`); loadStudents(); loadDashboardStats(); }
                else { showToast(data.message||'Delete failed.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        // Add Student button
        document.querySelector('#manage-students .section-actions .btn-primary')?.addEventListener('click', () => {
            openModal('Add Student', `
                <div class="modal-field"><label>Full Name *</label><input type="text" id="newStudentName" placeholder="e.g. Juan Dela Cruz"></div>
                <div class="modal-field"><label>Username *</label><input type="text" id="newStudentUsername" placeholder="e.g. juandc2026"></div>
                <div class="modal-field"><label>Grade & Section *</label><input type="text" id="newStudentGrade" placeholder="e.g. Grade 10 - Einstein"></div>
                <div class="modal-field"><label>Email *</label><input type="email" id="newStudentEmail" placeholder="e.g. student@gnhs.edu.ph"></div>
                <div class="modal-actions">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" onclick="saveNewStudent()"><i class="fas fa-user-plus"></i> Add</button>
                </div>`);
        });

        async function saveNewStudent() {
            const name     = document.getElementById('newStudentName').value.trim();
            const username = document.getElementById('newStudentUsername').value.trim();
            const grade    = document.getElementById('newStudentGrade').value.trim();
            const email    = document.getElementById('newStudentEmail').value.trim();
            if (!name || !username || !grade || !email) { showToast('Please fill in all fields.', true); return; }
            const fd = new FormData();
            fd.append('action','add'); fd.append('fullname', name); fd.append('username', username);
            fd.append('grade', grade); fd.append('email', email);
            try {
                const res  = await fetch('api_students.php', { method:'POST', body: fd });
                const data = await res.json();
                if (data.success) { closeModal(); showToast(data.message || `Student "${name}" added!`); loadStudents(); loadDashboardStats(); }
                else { showToast(data.message||'Failed to add student.', true); }
            } catch(err) { showToast('Connection error.', true); }
        }

        // ── Notifications: Mark All Read ──────────────────────────────
        document.querySelector('#notifications .btn-secondary')?.addEventListener('click', function() {
            document.querySelectorAll('#notifications [style*="border-left"]').forEach(n => {
                n.style.opacity = '0.5'; n.style.borderLeftColor = '#d1d5db';
            });
            showToast('All notifications marked as read.');
        });

        // ── Profile: Load & Save ──────────────────────────────────────
        async function loadAdminProfile() {
            try {
                const res  = await fetch('api_profile.php?portal=admin', { cache: 'no-store' });
                const data = await res.json();
                if (!data.success) return;
                const u = data.user;
                const nameEl  = document.getElementById('profile-name');
                const emailEl = document.querySelector('#my-profile input[type="email"]');
                if (nameEl  && u.fullname)  nameEl.value  = u.fullname;
                if (emailEl && u.email)     emailEl.value = u.email;
            } catch(err) { /* silent */ }
        }

        document.querySelector('#my-profile .btn-primary')?.addEventListener('click', async () => {
            const fullname = document.getElementById('profile-name')?.value.trim();
            const email    = document.querySelector('#my-profile input[type="email"]')?.value.trim();
            const password = document.querySelector('#my-profile input[type="password"]')?.value;
            const fd = new FormData();
            fd.append('action', 'update');
            fd.append('portal', 'admin');
            if (fullname) fd.append('fullname', fullname);
            if (email)    fd.append('email',    email);
            if (password) fd.append('password', password);
            try {
                const res  = await fetch('api_profile.php', { method:'POST', body:fd });
                const data = await res.json();
                showToast(data.message || (data.success ? 'Profile saved!' : 'Save failed.'), !data.success);
                if (data.success && fullname) {
                    document.getElementById('admin-name').textContent    = fullname;
                    document.getElementById('admin-initial').textContent = fullname.charAt(0).toUpperCase();
                }
            } catch(err) { showToast('Connection error.', true); }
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

        // ── Filter/Export buttons ────────────────────────────────────
        document.querySelectorAll('.section-actions .btn-secondary, .section-header .btn-secondary').forEach(btn => {
            if (btn.textContent.includes('Export')) btn.addEventListener('click', () => showToast('Export coming soon.'));
        });

        // ── Utility helpers ───────────────────────────────────────────
        function escHtml(str) {
            return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');
        }
        function formatDate(dateStr) {
            if (!dateStr) return '—';
            const d = new Date(dateStr);
            return isNaN(d) ? dateStr : d.toLocaleDateString('en-US', { year:'numeric', month:'short', day:'numeric' });
        }
        function statusBadge(status) {
            const map = {
                available: ['status-available','fa-check',  'Available'],
                pending:   ['status-pending',  'fa-clock',  'Pending Review'],
                claimed:   ['status-claimed',  'fa-box',    'Claimed'],
                approved:  ['status-claimed',  'fa-check',  'Approved'],
                denied:    ['status-lost',     'fa-times',  'Denied'],
            };
            const [cls, icon, label] = map[status] || ['status-pending','fa-question','Unknown'];
            return `<span class="status-badge ${cls}"><i class="fas ${icon}"></i> ${label}</span>`;
        }
        // ── Image drop zone helper ────────────────────────────────────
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
                dropZone.style.borderColor = '#d1d5db';
                dropZone.style.background = '#f9fafb';
            });
            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#d1d5db';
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
    </script>

    </script>
</body>
</html>