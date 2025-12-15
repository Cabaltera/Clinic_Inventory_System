<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventory Staff Dashboard - Clinic Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            font-size: 18px;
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

        .item-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 15px;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .item-name {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .item-info {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        .item-stock {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
        }

        .stock-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .stock-available {
            background-color: #d4edda;
            color: #155724;
        }

        .stock-warning {
            background-color: #fff3cd;
            color: #856404;
        }

        .stock-critical {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-category {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 600;
            background-color: #e3f2fd;
            color: #1565c0;
            margin-bottom: 8px;
        }

        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .filter-section select,
        .filter-section input {
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            margin-right: 10px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .filter-section button {
            padding: 10px 20px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: background-color 0.3s;
        }

        .filter-section button:hover {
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

        .grid-4 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 1200px) {
            .grid-4 {
                grid-template-columns: 1fr 1fr;
            }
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

            .grid-2, .grid-3, .grid-4 {
                grid-template-columns: 1fr;
            }

            .top-navbar {
                flex-direction: column;
                gap: 15px;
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

        .loader {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(30,136,229,.3);
            border-radius: 50%;
            border-top-color: var(--primary-blue);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .log-item {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid var(--primary-blue);
        }

        .log-item.warning {
            border-left-color: var(--warning-orange);
        }

        .log-item.critical {
            border-left-color: var(--danger-red);
        }

        .log-time {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }

        .log-action {
            font-size: 13px;
            color: #666;
            margin-top: 4px;
        }

        .log-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 4px;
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

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-primary {
            flex: 1;
            padding: 12px;
            background-color: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: var(--dark-blue);
        }

        .btn-secondary {
            flex: 1;
            padding: 12px;
            background-color: #e0e0e0;
            color: #333;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-secondary:hover {
            background-color: #d0d0d0;
        }

        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }

        .progress-bar-container {
            background: #eee;
            border-radius: 10px;
            height: 8px;
            margin-top: 10px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-blue), var(--accent-blue));
            transition: width 0.3s;
        }

        .progress-bar-fill.warning {
            background: linear-gradient(90deg, var(--warning-orange), #ff9800);
        }

        .progress-bar-fill.critical {
            background: linear-gradient(90deg, var(--danger-red), #e74c3c);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-warehouse"></i> Inventory
        </div>
        <button class="nav-link active" onclick="switchTab('overview')">
            <i class="fas fa-chart-pie"></i>
            <span>Overview</span>
        </button>
        <button class="nav-link" onclick="switchTab('stock')">
            <i class="fas fa-boxes"></i>
            <span>Stock Levels</span>
        </button>
        <button class="nav-link" onclick="switchTab('issuance')">
            <i class="fas fa-arrow-right"></i>
            <span>Issuance</span>
        </button>
        <button class="nav-link" onclick="switchTab('reorder')">
            <i class="fas fa-redo"></i>
            <span>Reorder</span>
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
            <div class="dashboard-title">Inventory Staff Dashboard</div>
            <div class="user-profile">
                <div class="user-avatar">{{ auth()->user()->first_name[0] }}{{ auth()->user()->last_name[0] }}</div>
                <div class="user-info">
                    <div class="user-name">{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</div>
                    <div class="user-role">Inventory Staff</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons Bar -->
        <div style="background: white; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; gap: 10px; flex-wrap: wrap;">
            <button onclick="openAddItemModal()" style="background: #1e88e5; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-plus"></i> Add New Item
            </button>
            <button onclick="openLogIssuanceModal()" style="background: #43a047; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-arrow-right"></i> Log Issuance
            </button>
            <button onclick="openAdjustStockModal()" style="background: #fb8c00; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: 600; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-cog"></i> Adjust Stock
            </button>
        </div>

        <!-- Overview Section -->
        <div id="overview" class="dashboard-section active">
            <div class="section-header">
                <div class="section-title">Inventory Overview</div>
                <button class="refresh-btn" onclick="refreshOverview()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Quick Stats -->
            <div class="grid-4">
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-box-open"></i></div>
                    <div class="stat-value" id="totalItems">0</div>
                    <div class="stat-label">Total Items</div>
                </div>
                <div class="stat-card warning">
                    <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-value" id="lowStockItems">0</div>
                    <div class="stat-label">Low Stock</div>
                </div>
                <div class="stat-card danger">
                    <div class="icon"><i class="fas fa-ban"></i></div>
                    <div class="stat-value" id="outOfStockItems">0</div>
                    <div class="stat-label">Out of Stock</div>
                </div>
                <div class="stat-card warning">
                    <div class="icon"><i class="fas fa-calendar-times"></i></div>
                    <div class="stat-value" id="expiringItems">0</div>
                    <div class="stat-label">Soon to Expire</div>
                </div>
            </div>

            <!-- Recently Added Items -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-plus-circle"></i> Recently Added Items</h5>
                <div id="recentlyAddedContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Levels Section -->
        <div id="stock" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">Stock Levels</div>
                <button class="refresh-btn" onclick="refreshStock()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Filters -->
            <div class="filter-section">
                <div>
                    <label style="margin-right: 10px; font-weight: 600; color: #333;">Filters:</label>
                    <select id="categoryFilter" onchange="applyStockFilters()">
                        <option value="">All Categories</option>
                        <option value="Medicine">Medicine</option>
                        <option value="Medical Supplies">Medical Supplies</option>
                        <option value="Equipment">Equipment</option>
                        <option value="Consumables">Consumables</option>
                        <option value="Surgical Items">Surgical Items</option>
                        <option value="Injections">Injections</option>
                    </select>
                    <input type="text" id="searchStock" placeholder="Search items..." onkeyup="applyStockFilters()" style="min-width: 200px;">
                    <button onclick="applyStockFilters()"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>

            <!-- Stock Items List -->
            <div id="stockListContainer">
                <div class="empty-state">
                    <div class="loader"></div>
                    <p>Loading stock levels...</p>
                </div>
            </div>
        </div>

        <!-- Issuance & Adjustment Section -->
        <div id="issuance" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">Issuance & Adjustments</div>
                <button class="refresh-btn" onclick="refreshIssuance()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Summary Cards -->
            <div class="grid-3">
                <div class="stat-card success">
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value" id="todayIssuances">0</div>
                    <div class="stat-label">Issued Today</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-box"></i></div>
                    <div class="stat-value" id="weeklyIssuances">0</div>
                    <div class="stat-label">Issued This Week</div>
                </div>
                <div class="stat-card">
                    <div class="icon"><i class="fas fa-calendar"></i></div>
                    <div class="stat-value" id="monthlyIssuances">0</div>
                    <div class="stat-label">Issued This Month</div>
                </div>
            </div>

            <!-- Top Issued Items -->
            <div class="grid-2">
                <div style="margin-top: 20px;">
                    <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-star"></i> Top Issued Items</h5>
                    <div id="topIssuedContainer">
                        <div class="empty-state">
                            <div class="loader"></div>
                            <p>Loading...</p>
                        </div>
                    </div>
                </div>

                <!-- Recent Adjustments -->
                <div style="margin-top: 20px;">
                    <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-cog"></i> Recent Adjustments</h5>
                    <div id="adjustmentsContainer">
                        <div class="empty-state">
                            <div class="loader"></div>
                            <p>Loading...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Issuance Logs -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-arrow-right"></i> Recent Issuance Logs</h5>
                <div id="issuanceLogsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading issuance logs...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reorder Monitoring Section -->
        <div id="reorder" class="dashboard-section">
            <div class="section-header">
                <div class="section-title">Reorder Monitoring</div>
                <button class="refresh-btn" onclick="refreshReorder()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Items Approaching Reorder -->
            <div>
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-exclamation-circle"></i> Items Approaching Reorder Point</h5>
                <div id="reorderItemsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading reorder items...</p>
                    </div>
                </div>
            </div>

            <!-- High Usage Items -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-arrow-up"></i> High Usage Trend Items</h5>
                <div id="highUsageContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading usage trends...</p>
                    </div>
                </div>
            </div>

            <!-- Reorder Suggestions -->
            <div style="margin-top: 30px;">
                <h5 style="margin-bottom: 20px; color: #333;"><i class="fas fa-list-check"></i> Reorder Suggestions</h5>
                <div id="suggestionsContainer">
                    <div class="empty-state">
                        <div class="loader"></div>
                        <p>Loading suggestions...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Item Details -->
    <div id="itemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title" id="modalTitle">Item Details</div>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <!-- Modal for Adding New Item -->
    <div id="addItemModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Add New Medical Supply / Medicine</div>
                <button class="modal-close" onclick="closeAddItemModal()">&times;</button>
            </div>
            <form id="addItemForm" onsubmit="submitAddItem(event)">
                <table class="details-table" style="width: 100%;">
                    <tr>
                        <td style="font-weight: 600; color: #666; width: 40%;"><label for="itemName">Item Name *</label></td>
                        <td><input type="text" id="itemName" name="itemName" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="itemCode">Item Code *</label></td>
                        <td><input type="text" id="itemCode" name="itemCode" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="itemCategory">Category *</label></td>
                        <td>
                            <select id="itemCategory" name="itemCategory" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Select Category</option>
                                <option value="Medicine">Medicine</option>
                                <option value="Medical Supplies">Medical Supplies</option>
                                <option value="Equipment">Equipment</option>
                                <option value="Consumables">Consumables</option>
                                <option value="Surgical Items">Surgical Items</option>
                                <option value="Injections">Injections</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="itemDescription">Description</label></td>
                        <td><textarea id="itemDescription" name="itemDescription" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></textarea></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="itemQuantity">Initial Quantity *</label></td>
                        <td><input type="number" id="itemQuantity" name="itemQuantity" required min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="unitOfMeasure">Unit of Measure</label></td>
                        <td><input type="text" id="unitOfMeasure" name="unitOfMeasure" placeholder="e.g., pcs, ml, mg" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="unitPrice">Unit Price</label></td>
                        <td><input type="number" id="unitPrice" name="unitPrice" step="0.01" min="0" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="supplierId">Supplier</label></td>
                        <td>
                            <select id="supplierId" name="supplierId" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Select Supplier</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <div class="action-buttons">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Add Item</button>
                    <button type="button" onclick="closeAddItemModal()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Log Issuance -->
    <div id="logIssuanceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Log Item Issuance</div>
                <button class="modal-close" onclick="closeLogIssuanceModal()">&times;</button>
            </div>
            <form id="logIssuanceForm" onsubmit="submitLogIssuance(event)">
                <table class="details-table" style="width: 100%;">
                    <tr>
                        <td style="font-weight: 600; color: #666; width: 40%;"><label for="issuanceItem">Select Item *</label></td>
                        <td>
                            <select id="issuanceItem" name="issuanceItem" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Select Item</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="issuanceQuantity">Quantity to Issue *</label></td>
                        <td><input type="number" id="issuanceQuantity" name="issuanceQuantity" required min="1" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="recipientName">Recipient Name *</label></td>
                        <td><input type="text" id="recipientName" name="recipientName" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="recipientDepartment">Department/Staff</label></td>
                        <td><input type="text" id="recipientDepartment" name="recipientDepartment" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="issuanceReason">Reason for Issuance *</label></td>
                        <td>
                            <textarea id="issuanceReason" name="issuanceReason" required rows="3" placeholder="e.g., Regular use, Emergency, Treatment" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></textarea>
                        </td>
                    </tr>
                </table>
                <div class="action-buttons">
                    <button type="submit" class="btn-primary"><i class="fas fa-check"></i> Log Issuance</button>
                    <button type="button" onclick="closeLogIssuanceModal()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Adjust Stock -->
    <div id="adjustStockModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Adjust Stock Count</div>
                <button class="modal-close" onclick="closeAdjustStockModal()">&times;</button>
            </div>
            <form id="adjustStockForm" onsubmit="submitAdjustStock(event)">
                <table class="details-table" style="width: 100%;">
                    <tr>
                        <td style="font-weight: 600; color: #666; width: 40%;"><label for="adjustItem">Select Item *</label></td>
                        <td>
                            <select id="adjustItem" name="adjustItem" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Select Item</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="currentQuantity">Current Quantity</label></td>
                        <td><input type="number" id="currentQuantity" name="currentQuantity" readonly style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; background: #f5f5f5;"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="adjustmentType">Adjustment Type *</label></td>
                        <td>
                            <select id="adjustmentType" name="adjustmentType" required onchange="updateAdjustmentReason()" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">Select Type</option>
                                <option value="damaged">Damaged</option>
                                <option value="expired">Expired</option>
                                <option value="correction">Inventory Correction</option>
                                <option value="loss">Loss/Missing</option>
                                <option value="other">Other</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="adjustmentQuantity">Quantity Adjustment *</label></td>
                        <td><input type="number" id="adjustmentQuantity" name="adjustmentQuantity" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;" placeholder="Enter negative for reduction, positive for increase"></td>
                    </tr>
                    <tr>
                        <td style="font-weight: 600; color: #666;"><label for="adjustmentReason">Detailed Reason *</label></td>
                        <td>
                            <textarea id="adjustmentReason" name="adjustmentReason" required rows="4" placeholder="Document the complete reason for this adjustment" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"></textarea>
                        </td>
                    </tr>
                </table>
                <div class="action-buttons">
                    <button type="submit" class="btn-primary"><i class="fas fa-check"></i> Adjust Stock</button>
                    <button type="button" onclick="closeAdjustStockModal()" class="btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Tab Switching
        function switchTab(tabName) {
            document.querySelectorAll('.dashboard-section').forEach(section => {
                section.classList.remove('active');
            });

            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });

            document.getElementById(tabName).classList.add('active');
            event.target.closest('.nav-link').classList.add('active');

            if (tabName === 'overview') {
                loadOverview();
            } else if (tabName === 'stock') {
                loadStockLevels();
            } else if (tabName === 'issuance') {
                loadIssuanceData();
            } else if (tabName === 'reorder') {
                loadReorderData();
            }
        }

        // ============= OVERVIEW SECTION =============
        function loadOverview() {
            loadInventoryOverview();
        }

        async function loadInventoryOverview() {
            try {
                const response = await fetch('/api/inventory/overview');
                const data = await response.json();
                
                document.getElementById('totalItems').textContent = data.totalItems;
                document.getElementById('lowStockItems').textContent = data.lowStockItems;
                document.getElementById('outOfStockItems').textContent = data.outOfStockItems;
                document.getElementById('expiringItems').textContent = data.soonToExpireItems;

                if (data.recentlyAdded && data.recentlyAdded.length > 0) {
                    const html = data.recentlyAdded.map(item => `
                        <div class="item-card" onclick="showItemDetails('${item.id}', '${item.name}', '${item.code}', '${item.category}', '${item.quantity}')">
                            <div class="badge-category">${item.category}</div>
                            <div class="item-name">${item.name}</div>
                            <div class="item-info">Code: ${item.code}</div>
                            <div class="item-stock">
                                <span class="item-info">Stock: <strong>${item.quantity}</strong> units</span>
                                <span class="item-info">Added: ${item.created_at}</span>
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('recentlyAddedContainer').innerHTML = html;
                } else {
                    document.getElementById('recentlyAddedContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No recent items</p></div>';
                }
            } catch (error) {
                console.error('Error loading overview:', error);
            }
        }

        // ============= STOCK LEVELS SECTION =============
        function loadStockLevels() {
            let allStockData = [];
            
            fetch('/api/inventory/stock-levels')
                .then(res => res.json())
                .then(data => {
                    allStockData = data.data || [];
                    displayStockItems(allStockData);
                })
                .catch(error => console.error('Error loading stock:', error));
        }

        function displayStockItems(items) {
            if (!items || items.length === 0) {
                document.getElementById('stockListContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No stock items found</p></div>';
                return;
            }

            const html = items.map(item => {
                let stockStatus = 'stock-available';
                let statusText = 'Available';
                
                if (item.quantity === 0) {
                    stockStatus = 'stock-critical';
                    statusText = 'Out of Stock';
                } else if (item.quantity <= item.reorder_level) {
                    stockStatus = 'stock-warning';
                    statusText = 'Low Stock';
                }

                const usagePercent = item.quantity > item.reorder_level * 2 ? 100 : (item.quantity / (item.reorder_level * 2)) * 100;

                return `
                    <div class="item-card" onclick="showItemDetails('${item.id}', '${item.name}', '${item.code}', '${item.category}', '${item.quantity}')">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <div class="badge-category">${item.category}</div>
                                <div class="item-name">${item.name}</div>
                                <div class="item-info">Code: ${item.code}</div>
                                <div class="item-info">Warehouse: ${item.warehouse || 'General'}</div>
                            </div>
                            <span class="stock-badge ${stockStatus}">${statusText}</span>
                        </div>
                        <div style="margin-top: 12px;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                                <span class="item-info">Current: <strong>${item.quantity}</strong> units</span>
                                <span class="item-info">Reorder: ${item.reorder_level}</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill ${usagePercent < 50 ? 'critical' : usagePercent < 80 ? 'warning' : ''}" style="width: ${usagePercent}%"></div>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            document.getElementById('stockListContainer').innerHTML = html;
        }

        function applyStockFilters() {
            const category = document.getElementById('categoryFilter').value;
            const search = document.getElementById('searchStock').value.toLowerCase();

            fetch(`/api/inventory/stock-levels?category=${category}`)
                .then(res => res.json())
                .then(data => {
                    let items = data.data || [];
                    
                    if (search) {
                        items = items.filter(item => 
                            item.name.toLowerCase().includes(search) || 
                            item.code.toLowerCase().includes(search)
                        );
                    }
                    
                    displayStockItems(items);
                })
                .catch(error => console.error('Error filtering stock:', error));
        }

        // ============= ISSUANCE SECTION =============
        function loadIssuanceData() {
            loadIssuanceSummary();
            loadTopIssuedItems();
            loadRecentAdjustments();
            loadIssuanceLogs();
        }

        async function loadIssuanceSummary() {
            try {
                const response = await fetch('/api/inventory/issuance-logs');
                const data = await response.json();
                const logs = data.data || [];

                const today = new Date().toDateString();
                const weekAgo = new Date(Date.now() - 7*24*60*60*1000).toDateString();
                const monthAgo = new Date(Date.now() - 30*24*60*60*1000).toDateString();

                let todayCount = 0, weekCount = 0, monthCount = 0;

                logs.forEach(log => {
                    const logDate = new Date(log.created_at).toDateString();
                    if (logDate === today) todayCount++;
                    if (new Date(log.created_at) >= new Date(weekAgo)) weekCount++;
                    if (new Date(log.created_at) >= new Date(monthAgo)) monthCount++;
                });

                document.getElementById('todayIssuances').textContent = todayCount;
                document.getElementById('weeklyIssuances').textContent = weekCount;
                document.getElementById('monthlyIssuances').textContent = monthCount;
            } catch (error) {
                console.error('Error loading issuance summary:', error);
            }
        }

        async function loadTopIssuedItems() {
            try {
                const response = await fetch('/api/inventory/issuance-logs');
                const data = await response.json();
                const logs = data.data || [];

                const itemCounts = {};
                logs.forEach(log => {
                    itemCounts[log.item_name] = (itemCounts[log.item_name] || 0) + 1;
                });

                const topItems = Object.entries(itemCounts)
                    .sort((a, b) => b[1] - a[1])
                    .slice(0, 5);

                if (topItems.length > 0) {
                    const html = topItems.map(([name, count]) => `
                        <div class="log-item">
                            <div class="log-title">${name}</div>
                            <div class="log-action">Issued ${count} times</div>
                            <div style="margin-top: 8px;">
                                <div class="progress-bar-container" style="height: 6px;">
                                    <div class="progress-bar-fill" style="width: ${(count / topItems[0][1]) * 100}%"></div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('topIssuedContainer').innerHTML = html;
                } else {
                    document.getElementById('topIssuedContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No issuance data</p></div>';
                }
            } catch (error) {
                console.error('Error loading top issued items:', error);
            }
        }

        async function loadRecentAdjustments() {
            try {
                const response = await fetch('/api/inventory/adjustment-logs');
                const data = await response.json();
                const logs = (data.data || []).slice(0, 5);

                if (logs.length > 0) {
                    const html = logs.map(log => `
                        <div class="log-item ${log.quantity_adjustment < 0 ? 'warning' : ''}">
                            <div class="log-title">${log.item_name}</div>
                            <div class="log-action">${log.adjustment_type}: ${log.quantity_adjustment > 0 ? '+' : ''}${log.quantity_adjustment} units</div>
                            <div class="log-action">Reason: ${log.reason || 'N/A'}</div>
                            <div class="log-time">${new Date(log.created_at).toLocaleString()}</div>
                        </div>
                    `).join('');
                    document.getElementById('adjustmentsContainer').innerHTML = html;
                } else {
                    document.getElementById('adjustmentsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No adjustments</p></div>';
                }
            } catch (error) {
                console.error('Error loading adjustments:', error);
            }
        }

        async function loadIssuanceLogs() {
            try {
                const response = await fetch('/api/inventory/issuance-logs');
                const data = await response.json();
                const logs = (data.data || []).slice(0, 10);

                if (logs.length > 0) {
                    const html = logs.map(log => `
                        <div class="log-item">
                            <div class="log-title">${log.item_name}</div>
                            <div class="log-action">Issued: ${log.quantity_issued} units to ${log.recipient_name}</div>
                            <div class="log-action">Reason: ${log.reason || 'N/A'}</div>
                            <div class="log-action">Issued by: ${log.issued_by_name || 'Unknown'}</div>
                            <div class="log-time">${new Date(log.created_at).toLocaleString()}</div>
                        </div>
                    `).join('');
                    document.getElementById('issuanceLogsContainer').innerHTML = html;
                } else {
                    document.getElementById('issuanceLogsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No issuance logs</p></div>';
                }
            } catch (error) {
                console.error('Error loading issuance logs:', error);
            }
        }

        // ============= REORDER SECTION =============
        function loadReorderData() {
            loadReorderItems();
            loadHighUsageItems();
            loadReorderSuggestions();
        }

        async function loadReorderItems() {
            try {
                const response = await fetch('/api/inventory/reorder-monitoring');
                const data = await response.json();
                const items = data.data || [];

                const reorderItems = items.filter(item => item.current_stock <= item.reorder_level);

                if (reorderItems.length > 0) {
                    const html = reorderItems.map(item => `
                        <div class="item-card">
                            <div style="display: flex; justify-content: space-between; align-items: start;">
                                <div>
                                    <div class="badge-category">${item.category}</div>
                                    <div class="item-name">${item.name}</div>
                                    <div class="item-info">Code: ${item.code}</div>
                                </div>
                                <span class="stock-badge stock-warning">REORDER NOW</span>
                            </div>
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between;">
                                    <span class="item-info">Current: <strong>${item.current_stock}</strong></span>
                                    <span class="item-info">Reorder Level: <strong>${item.reorder_level}</strong></span>
                                    <span class="item-info">Suggested: <strong>${item.suggested_quantity || item.reorder_level * 2}</strong></span>
                                </div>
                                ${item.supplier ? `<div class="item-info" style="margin-top: 8px;">Supplier: <strong>${item.supplier}</strong></div>` : ''}
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('reorderItemsContainer').innerHTML = html;
                } else {
                    document.getElementById('reorderItemsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>All items are sufficiently stocked</p></div>';
                }
            } catch (error) {
                console.error('Error loading reorder items:', error);
            }
        }

        async function loadHighUsageItems() {
            try {
                const response = await fetch('/api/inventory/reorder-monitoring');
                const data = await response.json();
                const items = (data.data || []).sort((a, b) => b.usage_trend - a.usage_trend).slice(0, 5);

                if (items.length > 0) {
                    const html = items.map(item => `
                        <div class="item-card">
                            <div class="item-name">${item.name}</div>
                            <div class="item-info">Code: ${item.code}</div>
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                                    <span class="item-info">Usage Trend</span>
                                    <strong style="color: var(--primary-blue);">${item.usage_trend || '0'}% increase</strong>
                                </div>
                                <div class="progress-bar-container">
                                    <div class="progress-bar-fill" style="width: ${Math.min(item.usage_trend || 0, 100)}%"></div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('highUsageContainer').innerHTML = html;
                } else {
                    document.getElementById('highUsageContainer').innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No usage data</p></div>';
                }
            } catch (error) {
                console.error('Error loading high usage items:', error);
            }
        }

        async function loadReorderSuggestions() {
            try {
                const response = await fetch('/api/inventory/reorder-monitoring');
                const data = await response.json();
                const items = (data.data || []).filter(i => i.suggested_quantity).slice(0, 5);

                if (items.length > 0) {
                    const html = items.map(item => `
                        <div class="item-card">
                            <div class="item-name">${item.name}</div>
                            <div class="item-info">Code: ${item.code}</div>
                            <div style="margin-top: 12px;">
                                <table class="details-table" style="margin: 0;">
                                    <tr>
                                        <td>Current Stock</td>
                                        <td><strong>${item.current_stock}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Reorder Level</td>
                                        <td><strong>${item.reorder_level}</strong></td>
                                    </tr>
                                    <tr>
                                        <td>Suggested Qty</td>
                                        <td><strong style="color: var(--primary-blue);">${item.suggested_quantity}</strong></td>
                                    </tr>
                                    ${item.supplier ? `<tr><td>Supplier</td><td><strong>${item.supplier}</strong></td></tr>` : ''}
                                </table>
                            </div>
                        </div>
                    `).join('');
                    document.getElementById('suggestionsContainer').innerHTML = html;
                } else {
                    document.getElementById('suggestionsContainer').innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>No suggestions at this time</p></div>';
                }
            } catch (error) {
                console.error('Error loading suggestions:', error);
            }
        }

        // ============= MODAL & UTILITY FUNCTIONS =============
        function showItemDetails(id, name, code, category, quantity) {
            const html = `
                <table class="details-table">
                    <tr>
                        <td>Item Name</td>
                        <td><strong>${name}</strong></td>
                    </tr>
                    <tr>
                        <td>Code</td>
                        <td>${code}</td>
                    </tr>
                    <tr>
                        <td>Category</td>
                        <td>${category}</td>
                    </tr>
                    <tr>
                        <td>Current Stock</td>
                        <td><strong>${quantity}</strong> units</td>
                    </tr>
                </table>
            `;
            
            document.getElementById('modalTitle').textContent = 'Item Details';
            document.getElementById('modalBody').innerHTML = html;
            document.getElementById('itemModal').classList.add('show');
        }

        function closeModal() {
            document.getElementById('itemModal').classList.remove('show');
        }

        function refreshOverview() {
            loadOverview();
        }

        function refreshStock() {
            loadStockLevels();
        }

        function refreshIssuance() {
            loadIssuanceData();
        }

        function refreshReorder() {
            loadReorderData();
        }

        function logoutUser() {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("logout") }}';
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }

        // ============= ADD ITEM MODAL =============
        function openAddItemModal() {
            loadSuppliersDropdown();
            document.getElementById('addItemModal').classList.add('show');
        }

        function closeAddItemModal() {
            document.getElementById('addItemModal').classList.remove('show');
            document.getElementById('addItemForm').reset();
        }

        async function loadSuppliersDropdown() {
            try {
                const response = await fetch('/api/inventory/suppliers');
                const data = await response.json();
                const suppliers = data.data || [];
                
                const select = document.getElementById('supplierId');
                select.innerHTML = '<option value="">Select Supplier</option>';
                suppliers.forEach(supplier => {
                    const option = document.createElement('option');
                    option.value = supplier.id;
                    option.textContent = supplier.name;
                    select.appendChild(option);
                });
            } catch (error) {
                console.error('Error loading suppliers:', error);
            }
        }

        async function submitAddItem(event) {
            event.preventDefault();
            
            const formData = {
                name: document.getElementById('itemName').value,
                code: document.getElementById('itemCode').value,
                category: document.getElementById('itemCategory').value,
                description: document.getElementById('itemDescription').value,
                unit_of_measure: document.getElementById('unitOfMeasure').value || 'pcs',
                unit_price: parseFloat(document.getElementById('unitPrice').value) || 0,
                supplier_id: document.getElementById('supplierId').value || null,
                is_active: true
            };

            try {
                const response = await fetch('/api/inventory/items', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('✅ Item added successfully!');
                    closeAddItemModal();
                    loadOverview();
                    loadStockLevels();
                } else {
                    alert('❌ Error: ' + (result.message || 'Failed to add item'));
                }
            } catch (error) {
                console.error('Error adding item:', error);
                alert('❌ Error adding item. Please try again.');
            }
        }

        // ============= LOG ISSUANCE MODAL =============
        async function openLogIssuanceModal() {
            await loadIssuanceItemsDropdown();
            document.getElementById('logIssuanceModal').classList.add('show');
        }

        function closeLogIssuanceModal() {
            document.getElementById('logIssuanceModal').classList.remove('show');
            document.getElementById('logIssuanceForm').reset();
        }

        async function loadIssuanceItemsDropdown() {
            try {
                const response = await fetch('/api/inventory/stock-levels');
                const data = await response.json();
                const items = data.data || [];
                
                const select = document.getElementById('issuanceItem');
                select.innerHTML = '<option value="">Select Item</option>';
                items.forEach(item => {
                    if (item.current_stock > 0) {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = `${item.name} (Available: ${item.current_stock} ${item.unit_of_measure || 'units'})`;
                        select.appendChild(option);
                    }
                });
            } catch (error) {
                console.error('Error loading items:', error);
            }
        }

        async function submitLogIssuance(event) {
            event.preventDefault();
            
            const formData = {
                item_id: document.getElementById('issuanceItem').value,
                quantity_issued: parseInt(document.getElementById('issuanceQuantity').value),
                recipient_name: document.getElementById('recipientName').value,
                recipient_department: document.getElementById('recipientDepartment').value || 'General',
                reason: document.getElementById('issuanceReason').value
            };

            try {
                const response = await fetch('/api/inventory/log-issuance', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('✅ Issuance logged successfully!');
                    closeLogIssuanceModal();
                    loadIssuanceData();
                } else {
                    alert('❌ Error: ' + (result.message || 'Failed to log issuance'));
                }
            } catch (error) {
                console.error('Error logging issuance:', error);
                alert('❌ Error logging issuance. Please try again.');
            }
        }

        // ============= ADJUST STOCK MODAL =============
        async function openAdjustStockModal() {
            await loadAdjustStockItemsDropdown();
            document.getElementById('adjustStockModal').classList.add('show');
        }

        function closeAdjustStockModal() {
            document.getElementById('adjustStockModal').classList.remove('show');
            document.getElementById('adjustStockForm').reset();
        }

        async function loadAdjustStockItemsDropdown() {
            try {
                const response = await fetch('/api/inventory/stock-levels');
                const data = await response.json();
                const items = data.data || [];
                
                const select = document.getElementById('adjustItem');
                select.innerHTML = '<option value="">Select Item</option>';
                items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.id;
                    option.dataset.quantity = item.current_stock;
                    option.textContent = `${item.name} (Current: ${item.current_stock})`;
                    select.appendChild(option);
                });

                select.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    document.getElementById('currentQuantity').value = selectedOption.dataset.quantity || 0;
                });
            } catch (error) {
                console.error('Error loading items:', error);
            }
        }

        function updateAdjustmentReason() {
            const type = document.getElementById('adjustmentType').value;
            const reasonField = document.getElementById('adjustmentReason');
            
            const reasons = {
                'damaged': 'Item was found to be damaged and removed from stock.',
                'expired': 'Item has expired and removed from stock.',
                'correction': 'Physical inventory count correction.',
                'loss': 'Item reported as lost or missing.',
                'other': 'Other reason for adjustment.'
            };
            
            if (reasons[type]) {
                reasonField.value = reasons[type] + ' ';
            } else {
                reasonField.value = '';
            }
        }

        async function submitAdjustStock(event) {
            event.preventDefault();
            
            const adjustmentQuantity = parseInt(document.getElementById('adjustmentQuantity').value);
            
            if (adjustmentQuantity === 0) {
                alert('⚠️ Adjustment quantity cannot be zero');
                return;
            }

            const formData = {
                item_id: document.getElementById('adjustItem').value,
                quantity_adjusted: adjustmentQuantity,
                adjustment_type: document.getElementById('adjustmentType').value,
                reason: document.getElementById('adjustmentReason').value
            };

            try {
                const response = await fetch('/api/inventory/adjust-stock', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                
                if (result.success) {
                    alert('✅ Stock adjusted successfully!');
                    closeAdjustStockModal();
                    loadIssuanceData();
                    loadStockLevels();
                } else {
                    alert('❌ Error: ' + (result.message || 'Failed to adjust stock'));
                }
            } catch (error) {
                console.error('Error adjusting stock:', error);
                alert('❌ Error adjusting stock. Please try again.');
            }
        }

        // Initial Load
        window.addEventListener('DOMContentLoaded', function() {
            loadOverview();
        });

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('itemModal');
            if (event.target === modal) {
                closeModal();
            }
            const addItemModal = document.getElementById('addItemModal');
            if (event.target === addItemModal) {
                closeAddItemModal();
            }
            const logIssuanceModal = document.getElementById('logIssuanceModal');
            if (event.target === logIssuanceModal) {
                closeLogIssuanceModal();
            }
            const adjustStockModal = document.getElementById('adjustStockModal');
            if (event.target === adjustStockModal) {
                closeAdjustStockModal();
            }
        }
    </script>
</body>
</html>
