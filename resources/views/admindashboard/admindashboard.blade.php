<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Administrator Dashboard - Clinic Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/chart.js/dist/chart.min.css">
    <style>
        :root {
            --primary-blue: #1e88e5;
            --dark-blue: #1565c0;
            --light-blue: #e3f2fd;
            --accent-blue: #42a5f5;
            --success-green: #43a047;
            --warning-orange: #fb8c00;
            --danger-red: #e53935;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            color: white;
            padding-top: 20px;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            overflow-y: auto;
        }

        .sidebar .logo {
            text-align: center;
            padding: 20px;
            font-size: 20px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 15px 25px;
            margin: 5px 15px;
            border-radius: 8px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            border: none;
            width: calc(100% - 30px);
            background: none;
            text-align: left;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }

        .sidebar .nav-link i {
            width: 20px;
        }

        .main-content {
            margin-left: 250px;
            padding: 20px;
        }

        .top-navbar {
            background-color: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-title {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        .dashboard-section {
            display: none;
        }

        .dashboard-section.active {
            display: block;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            border-left: 4px solid var(--primary-blue);
            margin-bottom: 20px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-card.warning {
            border-left-color: var(--warning-orange);
        }

        .stat-card.danger {
            border-left-color: var(--danger-red);
        }

        .stat-card.success {
            border-left-color: var(--success-green);
        }

        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
        }

        .stat-card.warning .icon {
            background: linear-gradient(135deg, var(--warning-orange), #ff9800);
        }

        .stat-card.danger .icon {
            background: linear-gradient(135deg, var(--danger-red), #e74c3c);
        }

        .stat-card.success .icon {
            background: linear-gradient(135deg, var(--success-green), #66bb6a);
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin-top: 10px;
        }

        .stat-label {
            font-size: 14px;
            color: #999;
            margin-top: 5px;
        }

        .activity-log {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .activity-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
            align-items: flex-start;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
        }

        .activity-icon.issuance {
            background-color: var(--primary-blue);
        }

        .activity-icon.adjustment {
            background-color: var(--success-green);
        }

        .activity-icon.alert {
            background-color: var(--danger-red);
        }

        .activity-content {
            flex: 1;
        }

        .activity-user {
            font-weight: 600;
            color: #333;
        }

        .activity-action {
            color: #666;
            font-size: 13px;
            margin-top: 3px;
        }

        .activity-time {
            color: #999;
            font-size: 12px;
            margin-top: 3px;
        }

        .alert-banner {
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .alert-banner.warning {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }

        .alert-banner.critical {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }

        .alert-banner.info {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
        }

        .supplier-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .supplier-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .supplier-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .supplier-info {
            color: #666;
            font-size: 13px;
            margin-top: 8px;
        }

        .supplier-metrics {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 15px;
        }

        .metric {
            background: #f5f7fa;
            padding: 10px;
            border-radius: 6px;
            font-size: 12px;
        }

        .metric-label {
            color: #999;
            margin-bottom: 3px;
        }

        .metric-value {
            color: #333;
            font-weight: 600;
        }

        .category-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
            cursor: pointer;
            margin-bottom: 20px;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .category-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .category-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .category-count {
            font-size: 20px;
            font-weight: bold;
            color: var(--primary-blue);
        }

        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-verified {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .search-bar {
            display: flex;
            gap: 10px;
        }

        .search-bar input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            width: 300px;
            font-size: 13px;
        }

        .search-bar button {
            padding: 10px 20px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.3s;
        }

        .search-bar button:hover {
            background-color: var(--dark-blue);
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 1200px) {
            .grid-3 {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
                padding: 10px;
            }

            .grid-2, .grid-3 {
                grid-template-columns: 1fr;
            }

            .top-navbar {
                flex-direction: column;
                gap: 15px;
            }

            .search-bar input {
                width: 100%;
            }
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e0e0e0;
        }

        .section-title {
            font-size: 22px;
            font-weight: bold;
            color: #333;
        }

        .refresh-btn {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .refresh-btn:hover {
            background-color: var(--dark-blue);
        }

        .refresh-btn.loading {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #333;
            font-size: 13px;
        }

        .user-role {
            color: #999;
            font-size: 11px;
        }

        .logout-btn {
            background-color: var(--danger-red);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .logout-btn:hover {
            background-color: #c62828;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .modal-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .details-table td:first-child {
            font-weight: 600;
            color: #666;
            width: 40%;
        }

        .details-table td:last-child {
            color: #333;
        }

        .details-table tr:last-child td {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> Admin Panel
        </div>
        <button class="nav-link active" onclick="switchTab('overview')">
            <i class="fas fa-chart-pie"></i>
            <span>Dashboard Overview</span>
        </button>
        <button class="nav-link" onclick="switchTab('activity')">
            <i class="fas fa-history"></i>
            <span>Activity & Logs</span>
        </button>
        <button class="nav-link" onclick="switchTab('suppliers')">
            <i class="fas fa-truck"></i>
            <span>Supplier Management</span>
        </button>
        <button class="nav-link" onclick="switchTab('system')">
            <i class="fas fa-server"></i>
            <span>System Health</span>
        </button>
        <hr style="border-color: rgba(255,255,255,0.2); margin: 20px 15px;">
        <button class="nav-link" onclick="logoutUser()">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </button>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="dashboard-title">System Administrator Dashboard</div>
            <div class="user-profile">
                <div class="user-avatar">{{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}</div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <div class="user-role">System Administrator</div>
                </div>
            </div>
        </div>

        <!-- Dashboard Overview Section -->
        <div id="overview" class="dashboard-section active">
            <div class="section-header">
                <div class="section-title">Dashboard Overview</div>
                <button class="refresh-btn" onclick="refreshOverview()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Quick Stats -->
            <div class="grid-3">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-users"></i></div>
                    <div class="stat-value" id="totalUsers">0</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-bell"></i></div>
                    <div class="stat-value" id="systemAlerts">0</div>
                    <div class="stat-label">System Alerts</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-truck"></i></div>
                    <div class="stat-value" id="activeSuppliersCount">0</div>
                    <div class="stat-label">Active Suppliers</div>
                </div>
            </div>

            <!-- Overview by Role -->
            <div class="stat-card" style="margin-top: 20px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-users-cog"></i> Users by Role</h5>
                <div id="usersRoleContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity & Logs Section -->
        <div id="activity" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">Activity & Logs</div>
                <button class="refresh-btn" onclick="refreshActivity()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <div class="grid-2">
                <!-- Recent Activity -->
                <div>
                    <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-history"></i> Recent Activity</h5>
                    <div id="activityLogsContainer">
                        <div class="empty-state">
                            <div class="loader"></div>
                            <p>Loading activity logs...</p>
                        </div>
                    </div>
                </div>

                <!-- Activity Alerts -->
                <div>
                    <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-exclamation-circle"></i> Activity Alerts</h5>
                    <div id="activityAlertsContainer">
                        <div class="empty-state">
                            <div class="loader"></div>
                            <p>Loading alerts...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Transaction History -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-box"></i> Stock Transaction History</h5>
                <div id="transactionHistoryContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading transaction history...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Supplier Management Section -->
        <div id="suppliers" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">Supplier & Category Management</div>
                <button class="refresh-btn" onclick="refreshSuppliers()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Supplier Performance -->
            <div style="margin-bottom: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-chart-line"></i> Supplier Performance</h5>
                <div id="supplierPerformanceContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading supplier performance...</p>
                    </div>
                </div>
            </div>

            <!-- Categories -->
            <div style="margin-bottom: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-list"></i> Item Categories</h5>
                <div id="categoriesContainer" class="grid-3">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading categories...</p>
                    </div>
                </div>
            </div>

            <!-- Active Suppliers -->
            <div>
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-check-circle"></i> Active Suppliers List</h5>
                <div id="suppliersListContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading suppliers...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Health Section -->
        <div id="system" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">System Health & Data Overview</div>
                <button class="refresh-btn" onclick="refreshSystem()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Database & Performance Stats -->
            <div class="grid-2">
                <div id="databaseStatsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading database stats...</p>
                    </div>
                </div>
                <div id="performanceStatsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading performance stats...</p>
                    </div>
                </div>
            </div>

            <!-- System Alerts -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-alert-triangle"></i> System Alerts & Logs</h5>
                <div id="systemAlertsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading system alerts...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Details -->
    <div id="detailsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Details</div>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        const API_BASE = '/api';

        // Tab Switching
        function switchTab(tabName) {
            // Hide all sections
            document.querySelectorAll('.dashboard-section').forEach(section => {
                section.classList.remove('active');
            });

            // Remove active class from all nav links
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            // Show selected section
            document.getElementById(tabName).classList.add('active');

            // Add active class to clicked link
            event.target.closest('.nav-link').classList.add('active');

            // Load data for the section
            if (tabName === 'overview') {
                loadOverview();
            } else if (tabName === 'activity') {
                loadActivityData();
            } else if (tabName === 'suppliers') {
                loadSuppliersData();
            } else if (tabName === 'system') {
                loadSystemData();
            }
        }

        // Load Overview Data
        function loadOverview() {
            loadDashboardOverview();
            loadUsersPerRole();
        }

        async function loadDashboardOverview() {
            try {
                const response = await fetch('/api/admin/dashboard-overview');
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('totalUsers').textContent = result.data.total_users;
                    document.getElementById('systemAlerts').textContent = result.data.system_alerts;
                    document.getElementById('activeSuppliersCount').textContent = result.data.active_suppliers;
                }
            } catch (error) {
                console.error('Error loading dashboard overview:', error);
            }
        }

        async function loadUsersPerRole() {
            try {
                const response = await fetch('/api/admin/users-per-role');
                const result = await response.json();
                
                if (result.success) {
                    const html = `
                        <table class="details-table" style="width: 100%;">
                            ${Object.entries(result.data.by_role).map(([role, count]) => `
                                <tr>
                                    <td>${role}</td>
                                    <td><strong>${count}</strong></td>
                                </tr>
                            `).join('')}
                        </table>
                        <div style="margin-top: 20px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div style="background: #f5f7fa; padding: 15px; border-radius: 8px;">
                                <div style="color: #999; font-size: 12px;">Total Active Users</div>
                                <div style="font-size: 20px; font-weight: bold; color: #333; margin-top: 5px;">${result.data.total_active}</div>
                            </div>
                            <div style="background: #f5f7fa; padding: 15px; border-radius: 8px;">
                                <div style="color: #999; font-size: 12px;">New This Month</div>
                                <div style="font-size: 20px; font-weight: bold; color: #333; margin-top: 5px;">${result.data.new_this_month}</div>
                            </div>
                            <div style="background: #f5f7fa; padding: 15px; border-radius: 8px;">
                                <div style="color: #999; font-size: 12px;">Logins Last 24h</div>
                                <div style="font-size: 20px; font-weight: bold; color: #333; margin-top: 5px;">${result.data.logins_last_24h}</div>
                            </div>
                            <div style="background: #f5f7fa; padding: 15px; border-radius: 8px;">
                                <div style="color: #999; font-size: 12px;">Inactive Users</div>
                                <div style="font-size: 20px; font-weight: bold; color: #e53935; margin-top: 5px;">${result.data.inactive_users}</div>
                            </div>
                        </div>
                    `;
                    document.getElementById('usersRoleContainer').innerHTML = html;
                }
            } catch (error) {
                console.error('Error loading users per role:', error);
                document.getElementById('usersRoleContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        // Load Activity Data
        async function loadActivityData() {
            loadActivityLogs();
            loadActivityAlerts();
            loadTransactionHistory();
        }

        async function loadActivityLogs() {
            try {
                const response = await fetch('/api/admin/activity-logs');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.slice(0, 20).map(log => `
                        <div class="activity-item">
                            <div class="activity-icon ${log.type}">
                                ${log.type === 'issuance' ? '<i class="fas fa-arrow-right"></i>' : '<i class="fas fa-cog"></i>'}
                            </div>
                            <div class="activity-content">
                                <div class="activity-user">${log.user}</div>
                                <div class="activity-action">${log.action}: ${log.item_name}</div>
                                <div class="activity-time">${new Date(log.timestamp).toLocaleString()}</div>
                            </div>
                        </div>
                    `).join('');
                    
                    document.getElementById('activityLogsContainer').innerHTML = `<div class="activity-log">${html}</div>`;
                } else {
                    document.getElementById('activityLogsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No activity logs found</p></div>';
                }
            } catch (error) {
                console.error('Error loading activity logs:', error);
                document.getElementById('activityLogsContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        async function loadActivityAlerts() {
            try {
                const response = await fetch('/api/admin/activity-alerts');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.slice(0, 10).map(alert => `
                        <div class="alert-banner ${alert.type}">
                            <div>
                                <strong>${alert.title}</strong><br>
                                <small>${alert.action}</small><br>
                                <small style="color: #999;">${alert.time}</small>
                            </div>
                            <span class="badge-status">${alert.status}</span>
                        </div>
                    `).join('');
                    
                    document.getElementById('activityAlertsContainer').innerHTML = html;
                } else {
                    document.getElementById('activityAlertsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>No alerts</p></div>';
                }
            } catch (error) {
                console.error('Error loading activity alerts:', error);
                document.getElementById('activityAlertsContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        async function loadTransactionHistory() {
            try {
                const response = await fetch('/api/admin/stock-transaction-history');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.map(item => `
                        <div class="activity-log" style="margin-bottom: 20px;">
                            <div style="font-weight: 600; margin-bottom: 15px; color: #333;">
                                ${item.item_name} (Current Stock: ${item.current_stock})
                            </div>
                            ${item.transactions.map(trans => `
                                <div class="activity-item">
                                    <div class="activity-icon ${trans.type}">
                                        ${trans.type === 'issuance' ? '<i class="fas fa-minus"></i>' : '<i class="fas fa-plus"></i>'}
                                    </div>
                                    <div class="activity-content">
                                        <div class="activity-user">${trans.action}</div>
                                        <div class="activity-action">Quantity: ${trans.quantity} units</div>
                                        <div class="activity-time">${new Date(trans.timestamp).toLocaleString()}</div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>
                    `).join('');
                    
                    document.getElementById('transactionHistoryContainer').innerHTML = html;
                } else {
                    document.getElementById('transactionHistoryContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No transactions found</p></div>';
                }
            } catch (error) {
                console.error('Error loading transaction history:', error);
                document.getElementById('transactionHistoryContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        // Load Suppliers Data
        async function loadSuppliersData() {
            loadSupplierPerformance();
            loadCategories();
            loadSuppliers();
        }

        async function loadSupplierPerformance() {
            try {
                const response = await fetch('/api/admin/supplier-performance');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    const html = `
                        <div class="grid-3">
                            <div class="stat-card success">
                                <div class="icon"><i class="fas fa-star"></i></div>
                                <div class="stat-value">${data.best_performer.name}</div>
                                <div class="stat-label">${data.best_performer.metric}</div>
                                <div style="margin-top: 10px; font-size: 14px; color: #666;">
                                    Rating: ${data.best_performer.rating}
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                                <div class="stat-value">${data.most_orders.value}</div>
                                <div class="stat-label">${data.most_orders.name}</div>
                                <div style="margin-top: 10px; font-size: 14px; color: #666;">
                                    ${data.most_orders.total_value}
                                </div>
                            </div>
                            <div class="stat-card warning">
                                <div class="icon"><i class="fas fa-tachometer-alt"></i></div>
                                <div class="stat-value">${data.average_metrics.avg_on_time_rate}</div>
                                <div class="stat-label">Avg On-Time Rate</div>
                                <div style="margin-top: 10px; font-size: 14px; color: #666;">
                                    ${data.average_metrics.avg_lead_time}
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('supplierPerformanceContainer').innerHTML = html;
                }
            } catch (error) {
                console.error('Error loading supplier performance:', error);
                document.getElementById('supplierPerformanceContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        async function loadCategories() {
            try {
                const response = await fetch('/api/admin/categories');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.map(cat => `
                        <div class="category-card">
                            <div class="category-icon"><i class="fas ${cat.icon}"></i></div>
                            <div class="category-name">${cat.name}</div>
                            <div class="category-count">${cat.item_count}</div>
                            <div style="font-size: 12px; color: #999; margin-top: 8px;">Items</div>
                        </div>
                    `).join('');
                    
                    document.getElementById('categoriesContainer').innerHTML = html;
                } else {
                    document.getElementById('categoriesContainer').innerHTML = '<div class="empty-state"><p>No categories found</p></div>';
                }
            } catch (error) {
                console.error('Error loading categories:', error);
                document.getElementById('categoriesContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        async function loadSuppliers() {
            try {
                const response = await fetch('/api/admin/suppliers');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.map(supplier => `
                        <div class="supplier-card" onclick="showSupplierDetails('${supplier.id}', '${supplier.name}', '${supplier.email}', '${supplier.phone}', '${supplier.address}', '${supplier.city}')">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <div class="supplier-name">${supplier.name}</div>
                                    <div class="supplier-info">Code: ${supplier.code}</div>
                                    <div class="supplier-info">Contact: ${supplier.contact_person}</div>
                                </div>
                                <span class="badge-status badge-verified">${supplier.status}</span>
                            </div>
                            <div class="supplier-metrics">
                                <div class="metric">
                                    <div class="metric-label">Total Orders</div>
                                    <div class="metric-value">${supplier.total_orders}</div>
                                </div>
                                <div class="metric">
                                    <div class="metric-label">On-Time Rate</div>
                                    <div class="metric-value">${supplier.on_time_rate}</div>
                                </div>
                                <div class="metric">
                                    <div class="metric-label">Rating</div>
                                    <div class="metric-value">${supplier.rating}</div>
                                </div>
                                <div class="metric">
                                    <div class="metric-label">Lead Time</div>
                                    <div class="metric-value">${supplier.avg_lead_time}</div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                    
                    document.getElementById('suppliersListContainer').innerHTML = html;
                } else {
                    document.getElementById('suppliersListContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No suppliers found</p></div>';
                }
            } catch (error) {
                console.error('Error loading suppliers:', error);
                document.getElementById('suppliersListContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        // Load System Data
        async function loadSystemData() {
            loadSystemStats();
            loadSystemAlerts();
        }

        async function loadSystemStats() {
            try {
                const response = await fetch('/api/admin/system-stats');
                const result = await response.json();
                
                if (result.success) {
                    const db = result.data.database;
                    const rec = result.data.records;
                    const perf = result.data.performance;

                    const databaseHtml = `
                        <div class="stat-card">
                            <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-database"></i> Database Status</h5>
                            <table class="details-table">
                                <tr>
                                    <td>Size Used</td>
                                    <td><strong>${db.size_gb} GB / ${db.limit_gb} GB</strong></td>
                                </tr>
                                <tr>
                                    <td>Usage</td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="flex: 1; background: #eee; border-radius: 10px; height: 8px; overflow: hidden;">
                                                <div style="width: ${db.usage_percent}%; height: 100%; background: ${db.usage_percent > 80 ? (db.usage_percent > 95 ? '#e53935' : '#fb8c00') : '#43a047'};"></div>
                                            </div>
                                            <strong>${db.usage_percent}%</strong>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td><span class="badge-status ${db.status === 'Healthy' ? 'badge-active' : 'badge-verified'}">${db.status}</span></td>
                                </tr>
                            </table>
                        </div>
                    `;

                    const recordsHtml = `
                        <div class="stat-card">
                            <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-file-alt"></i> Database Records</h5>
                            <table class="details-table">
                                <tr>
                                    <td>Inventory Items</td>
                                    <td><strong>${rec.inventory_items}</strong></td>
                                </tr>
                                <tr>
                                    <td>Transactions</td>
                                    <td><strong>${rec.transactions}</strong></td>
                                </tr>
                                <tr>
                                    <td>Users</td>
                                    <td><strong>${rec.users}</strong></td>
                                </tr>
                                <tr>
                                    <td>Activity Logs</td>
                                    <td><strong>${rec.activity_logs}</strong></td>
                                </tr>
                                <tr style="font-weight: bold;">
                                    <td>Total Records</td>
                                    <td><strong>${rec.total}</strong></td>
                                </tr>
                            </table>
                        </div>
                    `;

                    const performanceHtml = `
                        <div class="stat-card">
                            <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-tachometer-alt"></i> Performance Metrics</h5>
                            <table class="details-table">
                                <tr>
                                    <td>Uptime</td>
                                    <td><strong>${perf.uptime_percent}%</strong></td>
                                </tr>
                                <tr>
                                    <td>Avg Response Time</td>
                                    <td><strong>${perf.avg_response_time_ms}ms</strong></td>
                                </tr>
                                <tr>
                                    <td>Network Status</td>
                                    <td><strong>${perf.network_status}</strong></td>
                                </tr>
                                <tr>
                                    <td>Last Backup</td>
                                    <td><strong>${perf.backup_status}</strong></td>
                                </tr>
                            </table>
                        </div>
                    `;

                    document.getElementById('databaseStatsContainer').innerHTML = databaseHtml + recordsHtml;
                    document.getElementById('performanceStatsContainer').innerHTML = performanceHtml;
                }
            } catch (error) {
                console.error('Error loading system stats:', error);
                document.getElementById('databaseStatsContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        async function loadSystemAlerts() {
            try {
                const response = await fetch('/api/admin/system-alerts');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    const html = result.data.map(alert => `
                        <div class="alert-banner ${alert.severity}">
                            <div>
                                <strong><i class="fas fa-${getSeverityIcon(alert.severity)}"></i> ${alert.title}</strong><br>
                                <p style="margin: 8px 0; color: inherit;">${alert.message}</p>
                                <small>${alert.time}</small>
                            </div>
                        </div>
                    `).join('');
                    
                    document.getElementById('systemAlertsContainer').innerHTML = html;
                } else {
                    document.getElementById('systemAlertsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>No system alerts</p></div>';
                }
            } catch (error) {
                console.error('Error loading system alerts:', error);
                document.getElementById('systemAlertsContainer').innerHTML = '<div class="empty-state"><p>Error loading data</p></div>';
            }
        }

        function getSeverityIcon(severity) {
            switch(severity) {
                case 'critical': return 'times-circle';
                case 'warning': return 'exclamation-triangle';
                case 'info': return 'info-circle';
                default: return 'check-circle';
            }
        }

        // Modal Functions
        function showSupplierDetails(id, name, email, phone, address, city) {
            const html = `
                <table class="details-table">
                    <tr>
                        <td>Supplier Name</td>
                        <td><strong>${name}</strong></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>${email}</td>
                    </tr>
                    <tr>
                        <td>Phone</td>
                        <td>${phone}</td>
                    </tr>
                    <tr>
                        <td>Address</td>
                        <td>${address}</td>
                    </tr>
                    <tr>
                        <td>City</td>
                        <td>${city}</td>
                    </tr>
                </table>
            `;
            
            document.getElementById('modalTitle').textContent = 'Supplier Details';
            document.getElementById('modalBody').innerHTML = html;
            document.getElementById('detailsModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('detailsModal').classList.remove('show');
        }

        // Refresh Functions
        function refreshOverview() {
            loadOverview();
        }

        function refreshActivity() {
            loadActivityData();
        }

        function refreshSuppliers() {
            loadSuppliersData();
        }

        function refreshSystem() {
            loadSystemData();
        }

        // Logout Function
        async function logoutUser() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }

        // Initial Load
        window.addEventListener('DOMContentLoaded', function() {
            loadOverview();
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailsModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
