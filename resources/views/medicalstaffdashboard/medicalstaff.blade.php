<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Medical Staff Dashboard - Clinic Inventory</title>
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
            margin-bottom: 30px;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 8px 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
            color: white;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: var(--accent-blue);
            color: white;
            box-shadow: 0 4px 12px rgba(66, 165, 245, 0.3);
        }

        .sidebar .nav-link i {
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .dashboard-header h1 {
            color: var(--primary-blue);
            font-size: 28px;
            font-weight: bold;
            margin: 0;
        }

        .dashboard-header .user-info {
            text-align: right;
            color: #666;
        }

        .dashboard-section {
            display: none;
        }

        .dashboard-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-blue);
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }

        .stat-card.success { border-left-color: var(--success-green); }
        .stat-card.warning { border-left-color: var(--warning-orange); }
        .stat-card.danger { border-left-color: var(--danger-red); }

        .stat-card-value {
            font-size: 32px;
            font-weight: bold;
            color: var(--primary-blue);
        }

        .stat-card.success .stat-card-value { color: var(--success-green); }
        .stat-card.warning .stat-card-value { color: var(--warning-orange); }
        .stat-card.danger .stat-card-value { color: var(--danger-red); }

        .stat-card-label {
            color: #999;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            margin-top: 8px;
        }

        .stat-card-icon {
            float: right;
            font-size: 32px;
            opacity: 0.2;
            color: var(--primary-blue);
        }

        .stat-card.success .stat-card-icon { color: var(--success-green); }
        .stat-card.warning .stat-card-icon { color: var(--warning-orange); }
        .stat-card.danger .stat-card-icon { color: var(--danger-red); }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 20px;
            font-weight: bold;
            margin: 30px 0 20px 0;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 10px;
        }

        .btn-refresh {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .btn-refresh:hover {
            background-color: var(--dark-blue);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            color: var(--primary-blue);
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.1);
            outline: none;
        }

        .btn-submit {
            background-color: var(--primary-blue);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: var(--dark-blue);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(30, 136, 229, 0.3);
        }

        .btn-secondary {
            background-color: #95989a;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #767879;
        }

        .item-card {
            background: white;
            padding: 16px;
            border-radius: 8px;
            border-left: 3px solid var(--primary-blue);
            margin-bottom: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .item-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .item-name {
            font-weight: 600;
            color: #333;
            margin-bottom: 6px;
        }

        .item-code {
            font-size: 12px;
            color: #999;
            margin-bottom: 6px;
        }

        .stock-status {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 8px;
            border-radius: 4px;
            margin-bottom: 6px;
        }

        .stock-status.available {
            background-color: #e8f5e9;
            color: var(--success-green);
        }

        .stock-status.low {
            background-color: #fff3e0;
            color: var(--warning-orange);
        }

        .stock-status.out {
            background-color: #ffebee;
            color: var(--danger-red);
        }

        .item-quantity {
            font-size: 13px;
            color: #666;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal.show {
            display: flex;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light-blue);
        }

        .modal-title {
            color: var(--primary-blue);
            font-size: 20px;
            font-weight: bold;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: #999;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            color: var(--primary-blue);
            transform: rotate(90deg);
        }

        .request-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .request-table thead {
            background-color: var(--light-blue);
            border-bottom: 2px solid var(--primary-blue);
        }

        .request-table th {
            color: var(--primary-blue);
            font-weight: 600;
            padding: 15px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
        }

        .request-table td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }

        .request-table tr:hover {
            background-color: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fff3e0;
            color: var(--warning-orange);
        }

        .status-approved {
            background-color: #e8f5e9;
            color: var(--success-green);
        }

        .status-rejected {
            background-color: #ffebee;
            color: var(--danger-red);
        }

        .status-ready {
            background-color: #e3f2fd;
            color: var(--primary-blue);
        }

        .status-completed {
            background-color: #c8e6c9;
            color: #2e7d32;
        }

        .btn-action {
            background-color: var(--primary-blue);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background-color: var(--dark-blue);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 20px;
        }

        .empty-state p {
            font-size: 16px;
        }

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: flex-end;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .filter-section .form-group {
            margin-bottom: 0;
            flex: 1;
        }

        .success-message {
            background-color: #c8e6c9;
            color: var(--success-green);
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid var(--success-green);
        }

        .urgency-low { color: var(--success-green); }
        .urgency-medium { color: var(--warning-orange); }
        .urgency-high { color: var(--danger-red); }

        @media (max-width: 1200px) {
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
                padding-top: 15px;
            }

            .sidebar .nav-link {
                padding: 10px 15px;
                font-size: 13px;
            }

            .main-content {
                margin-left: 200px;
                padding: 20px;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .grid-2, .grid-3, .grid-4 {
                grid-template-columns: 1fr;
            }

            .request-table {
                font-size: 12px;
            }

            .request-table th,
            .request-table td {
                padding: 10px;
            }

            .modal-content {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-clinic-medical"></i><br>Medical Staff
        </div>
        <div class="nav-link active" onclick="switchTab('request-item')">
            <i class="fas fa-plus-circle"></i>Request Item
        </div>
        <div class="nav-link" onclick="switchTab('my-requests')">
            <i class="fas fa-tasks"></i>My Requests
        </div>
        <div class="nav-link" onclick="switchTab('request-history')">
            <i class="fas fa-history"></i>Request History
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin-top: auto; padding: 20px;">
            @csrf
            <button type="submit" class="nav-link" style="width: 100%; background-color: rgba(255,255,255,0.15); margin: 0; justify-content: center;">
                <i class="fas fa-sign-out-alt"></i>Logout
            </button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="dashboard-header">
            <h1>Medical Staff Dashboard</h1>
            <div class="user-info">
                <div><strong>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong></div>
                <div style="font-size: 12px;">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <!-- 2.1 Request Item Dashboard -->
        <div id="request-item" class="dashboard-section active">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-plus-circle"></i>Request Item
                </div>
                <button class="btn-refresh" onclick="loadAvailableItems()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Search & Filter -->
            <div class="filter-section">
                <div class="form-group" style="flex: 2;">
                    <label for="searchItems">Search Items</label>
                    <input type="text" id="searchItems" placeholder="Search by name or code..." 
                           onkeyup="applyItemFilters()">
                </div>
                <div class="form-group">
                    <label for="categoryFilterItems">Category</label>
                    <select id="categoryFilterItems" onchange="applyItemFilters()">
                        <option value="">All Categories</option>
                    </select>
                </div>
            </div>

            <!-- Available Items Display -->
            <div id="availableItemsList" style="margin-bottom: 30px;">
                <div class="empty-state">
                    <i class="fas fa-box"></i>
                    <p>Loading available items...</p>
                </div>
            </div>

            <!-- Request Form -->
            <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary-blue); margin-bottom: 20px;">Submit Request</h3>
                
                <div id="requestFormContainer">
                    <div class="form-group">
                        <label for="selectedItem">Selected Item *</label>
                        <input type="text" id="selectedItem" readonly placeholder="Click on item above to select">
                        <input type="hidden" id="selectedItemId">
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="requestQuantity">Quantity Requested *</label>
                            <input type="number" id="requestQuantity" min="1" placeholder="Enter quantity">
                        </div>

                        <div class="form-group">
                            <label for="requestUrgency">Urgency Level *</label>
                            <select id="requestUrgency">
                                <option value="">Select urgency</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="form-group">
                            <label for="requestDepartment">Department *</label>
                            <input type="text" id="requestDepartment" placeholder="Your department" value="{{ Auth::user()->first_name ?? '' }}">
                        </div>

                        <div class="form-group">
                            <label for="requestReason">Reason *</label>
                            <select id="requestReason">
                                <option value="">Select reason</option>
                                <option value="patient_care">Patient Care</option>
                                <option value="procedure">Surgical Procedure</option>
                                <option value="emergency">Emergency</option>
                                <option value="replenishment">Replenishment</option>
                                <option value="stock_check">Stock Check</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="requestNotes">Additional Notes</label>
                        <textarea id="requestNotes" placeholder="Any additional information..." rows="3"></textarea>
                    </div>

                    <button class="btn-submit" onclick="submitRequest()">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>
                </div>
            </div>

            <!-- Estimated Timeline -->
            <div style="background: linear-gradient(135deg, var(--light-blue) 0%, #e0f2f1 100%); padding: 20px; border-radius: 8px; margin-top: 20px;">
                <h4 style="color: var(--primary-blue); margin-bottom: 12px;">
                    <i class="fas fa-clock"></i> Estimated Timeline
                </h4>
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                    <div style="text-align: center;">
                        <div style="font-size: 24px; color: var(--primary-blue); font-weight: bold;">1-2</div>
                        <div style="font-size: 12px; color: #666;">Hours for review</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 24px; color: var(--primary-blue); font-weight: bold;">24-48</div>
                        <div style="font-size: 12px; color: #666;">Hours for approval</div>
                    </div>
                    <div style="text-align: center;">
                        <div style="font-size: 24px; color: var(--primary-blue); font-weight: bold;">1-2</div>
                        <div style="font-size: 12px; color: #666;">Days for fulfillment</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2.2 My Requests Dashboard -->
        <div id="my-requests" class="dashboard-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-tasks"></i>My Requests
                </div>
                <button class="btn-refresh" onclick="loadMyRequests()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Request Status Summary -->
            <div class="grid-4" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div class="stat-card-icon"><i class="fas fa-list"></i></div>
                    <div class="stat-card-value" id="totalRequests">0</div>
                    <div class="stat-card-label">Total Requests</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-card-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="stat-card-value" id="pendingRequests">0</div>
                    <div class="stat-card-label">Pending</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-card-value" id="approvedRequests">0</div>
                    <div class="stat-card-label">Approved</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-check-double"></i></div>
                    <div class="stat-card-value" id="completedRequests">0</div>
                    <div class="stat-card-label">Completed</div>
                </div>
            </div>

            <!-- Filter -->
            <div class="filter-section" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="statusFilter">Filter by Status</label>
                    <select id="statusFilter" onchange="applyRequestFilters()">
                        <option value="">All Statuses</option>
                        <option value="Pending">Pending</option>
                        <option value="Approved">Approved</option>
                        <option value="Rejected">Rejected</option>
                        <option value="Ready for Pickup">Ready for Pickup</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>

            <!-- Requests Table -->
            <div id="requestsTableContainer">
                <div class="empty-state">
                    <i class="fas fa-clipboard"></i>
                    <p>Loading your requests...</p>
                </div>
            </div>
        </div>

        <!-- Request History & Analytics -->
        <div id="request-history" class="dashboard-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-history"></i>Request History & Analytics
                </div>
                <button class="btn-refresh" onclick="loadRequestHistory()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Time Period Selection -->
            <div class="filter-section" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="periodFilter">Select Period</label>
                    <select id="periodFilter" onchange="loadRequestHistory()">
                        <option value="weekly">Weekly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid-4" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div class="stat-card-icon"><i class="fas fa-file-invoice"></i></div>
                    <div class="stat-card-value" id="historyTotalRequests">0</div>
                    <div class="stat-card-label">Total Requests</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-box"></i></div>
                    <div class="stat-card-value" id="historyTotalItems">0</div>
                    <div class="stat-card-label">Total Items</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-percent"></i></div>
                    <div class="stat-card-value" id="completionRate">0%</div>
                    <div class="stat-card-label">Completion Rate</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-card-icon"><i class="fas fa-spinner"></i></div>
                    <div class="stat-card-value" id="historyPendingRequests">0</div>
                    <div class="stat-card-label">Still Pending</div>
                </div>
            </div>

            <!-- Top Requested Items -->
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary-blue); margin-bottom: 15px;">
                    <i class="fas fa-chart-bar"></i> Top Requested Items
                </h3>
                <div id="topItemsList">
                    <div class="empty-state">
                        <p>No request history yet</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Item Detail Modal -->
    <div id="itemModal" class="modal" onclick="closeItemModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2 class="modal-title">Item Details</h2>
                <button class="modal-close" onclick="closeItemModal()">×</button>
            </div>
            <div id="itemModalBody"></div>
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button class="btn-submit" onclick="selectItemFromModal()">
                    <i class="fas fa-check"></i> Select Item
                </button>
                <button class="btn-secondary" onclick="closeItemModal()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Request Detail Modal -->
    <div id="requestModal" class="modal" onclick="closeRequestModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2 class="modal-title">Request Details</h2>
                <button class="modal-close" onclick="closeRequestModal()">×</button>
            </div>
            <div id="requestModalBody"></div>
            <div id="acknowledgeSection" style="margin-top: 20px;"></div>
        </div>
    </div>

    <script>
        let allItems = [];
        let allRequests = [];
        let currentItemFilters = { search: '', category: '' };

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadAvailableItems();
            loadMyRequests();
            loadRequestHistory();
        });

        // Section switching
        function switchTab(tabName) {
            document.querySelectorAll('.dashboard-section').forEach(section => {
                section.classList.remove('active');
            });
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
            event.target.closest('.nav-link').classList.add('active');
        }

        // Load available items for requesting
        async function loadAvailableItems() {
            try {
                const response = await fetch('/api/medical/available-items');
                const data = await response.json();
                allItems = data.items || [];
                
                // Populate categories dropdown
                const categorySelect = document.getElementById('categoryFilterItems');
                const currentValue = categorySelect.value;
                categorySelect.innerHTML = '<option value="">All Categories</option>';
                (data.categories || []).forEach(cat => {
                    const option = document.createElement('option');
                    option.value = cat;
                    option.textContent = cat;
                    categorySelect.appendChild(option);
                });
                categorySelect.value = currentValue;

                displayAvailableItems(allItems);
            } catch (error) {
                console.error('Error loading items:', error);
                document.getElementById('availableItemsList').innerHTML = 
                    '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Error loading items</p></div>';
            }
        }

        // Display available items
        function displayAvailableItems(items) {
            const container = document.getElementById('availableItemsList');
            if (items.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No items available</p></div>';
                return;
            }

            container.innerHTML = items.map(item => `
                <div class="item-card" onclick="selectItem('${item.id}', '${item.name}')">
                    <div class="item-name">${item.name}</div>
                    <div class="item-code">Code: ${item.code}</div>
                    <span class="stock-status ${item.isOutOfStock ? 'out' : (item.isLowStock ? 'low' : 'available')}">
                        ${item.stockStatus}
                    </span>
                    <div class="item-quantity">Available: ${item.totalAvailable} ${item.unitOfMeasure}</div>
                    ${item.isSoonToExpire ? '<div style="color: var(--danger-red); font-size: 12px; margin-top: 5px;"><i class="fas fa-calendar-times"></i> Soon to expire</div>' : ''}
                </div>
            `).join('');
        }

        // Apply item filters
        function applyItemFilters() {
            const search = document.getElementById('searchItems').value.toLowerCase();
            const category = document.getElementById('categoryFilterItems').value;

            const filtered = allItems.filter(item => 
                (item.name.toLowerCase().includes(search) || item.code.toLowerCase().includes(search)) &&
                (category === '' || item.category === category)
            );

            displayAvailableItems(filtered);
        }

        // Select item for request
        function selectItem(itemId, itemName) {
            document.getElementById('selectedItemId').value = itemId;
            document.getElementById('selectedItem').value = itemName;
            document.getElementById('requestQuantity').focus();
        }

        // Submit request
        async function submitRequest() {
            const itemId = document.getElementById('selectedItemId').value;
            const quantity = document.getElementById('requestQuantity').value;
            const urgency = document.getElementById('requestUrgency').value;
            const department = document.getElementById('requestDepartment').value;
            const reason = document.getElementById('requestReason').value;
            const notes = document.getElementById('requestNotes').value;

            if (!itemId || !quantity || !urgency || !reason) {
                alert('Please fill in all required fields');
                return;
            }

            try {
                const response = await fetch('/api/medical/submit-request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: quantity,
                        urgency: urgency,
                        department: department,
                        reason: reason,
                        notes: notes
                    })
                });

                const data = await response.json();
                if (data.success) {
                    alert('Request submitted successfully! Request ID: ' + data.requestId);
                    document.getElementById('selectedItemId').value = '';
                    document.getElementById('selectedItem').value = '';
                    document.getElementById('requestQuantity').value = '';
                    document.getElementById('requestUrgency').value = '';
                    document.getElementById('requestNotes').value = '';
                    loadMyRequests();
                } else {
                    alert('Error submitting request: ' + (data.message || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error submitting request');
            }
        }

        // Load my requests
        async function loadMyRequests() {
            try {
                const response = await fetch('/api/medical/my-requests');
                const data = await response.json();
                allRequests = data.requests || [];

                // Update summary stats
                document.getElementById('totalRequests').textContent = data.summary.total;
                document.getElementById('pendingRequests').textContent = data.summary.pending;
                document.getElementById('approvedRequests').textContent = data.summary.approved;
                document.getElementById('completedRequests').textContent = data.summary.completed;

                displayRequests(allRequests);
            } catch (error) {
                console.error('Error loading requests:', error);
            }
        }

        // Display requests in table
        function displayRequests(requests) {
            const container = document.getElementById('requestsTableContainer');
            if (requests.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No requests yet</p></div>';
                return;
            }

            const statusClasses = {
                'Pending': 'status-pending',
                'Approved': 'status-approved',
                'Rejected': 'status-rejected',
                'Ready for Pickup': 'status-ready',
                'Completed': 'status-completed'
            };

            container.innerHTML = `
                <table class="request-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Status</th>
                            <th>Requested</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${requests.map(req => `
                            <tr>
                                <td><strong>${req.itemName}</strong><br><small>${req.itemCode}</small></td>
                                <td>${req.quantityRequested} ${req.unitOfMeasure}</td>
                                <td><span class="status-badge ${statusClasses[req.status] || ''}">${req.status}</span></td>
                                <td><small>${req.requestedDate}</small></td>
                                <td><button class="btn-action" onclick="viewRequest('${req.id}')">View</button></td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        // View request details
        function viewRequest(requestId) {
            const request = allRequests.find(r => r.id == requestId);
            if (!request) return;

            const statusClasses = {
                'Pending': 'status-pending',
                'Approved': 'status-approved',
                'Rejected': 'status-rejected',
                'Ready for Pickup': 'status-ready',
                'Completed': 'status-completed'
            };

            let modalBody = `
                <div style="margin-bottom: 15px;">
                    <div><strong>Item:</strong> ${request.itemName}</div>
                    <div><strong>Code:</strong> ${request.itemCode}</div>
                    <div><strong>Quantity Requested:</strong> ${request.quantityRequested} ${request.unitOfMeasure}</div>
                    <div><strong>Status:</strong> <span class="status-badge ${statusClasses[request.status] || ''}">${request.status}</span></div>
                    <div><strong>Department:</strong> ${request.department}</div>
                    <div><strong>Reason:</strong> ${request.reason}</div>
                    <div><strong>Requested Date:</strong> ${request.requestedDate}</div>
                    ${request.staffNotes ? `<div><strong>Staff Notes:</strong> ${request.staffNotes}</div>` : ''}
                </div>
            `;

            if (request.status === 'Ready for Pickup' && !request.isReceived) {
                modalBody += `
                    <div style="background: #e3f2fd; padding: 15px; border-radius: 6px; margin-top: 15px;">
                        <h4 style="color: var(--primary-blue); margin-bottom: 10px;">Acknowledge Receipt</h4>
                        <div class="form-group">
                            <label>Acknowledged By</label>
                            <input type="text" id="acknowledgedBy" placeholder="Your name">
                        </div>
                        <button class="btn-submit" onclick="acknowledgeReceipt('${request.id}')">
                            <i class="fas fa-check"></i> Confirm Receipt
                        </button>
                    </div>
                `;
            }

            document.getElementById('requestModalBody').innerHTML = modalBody;
            document.getElementById('requestModal').classList.add('show');
        }

        // Acknowledge receipt
        async function acknowledgeReceipt(requestId) {
            const acknowledgedBy = document.getElementById('acknowledgedBy').value;
            if (!acknowledgedBy) {
                alert('Please enter your name');
                return;
            }

            try {
                const response = await fetch('/api/medical/acknowledge-receipt', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        request_id: requestId,
                        quantityReceived: 0,
                        acknowledgedBy: acknowledgedBy
                    })
                });

                const data = await response.json();
                if (data.success) {
                    alert('Receipt acknowledged successfully!');
                    closeRequestModal();
                    loadMyRequests();
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error acknowledging receipt');
            }
        }

        // Apply request filters
        function applyRequestFilters() {
            const status = document.getElementById('statusFilter').value;
            const filtered = status === '' ? allRequests : allRequests.filter(r => r.status === status);
            displayRequests(filtered);
        }

        // Load request history
        async function loadRequestHistory() {
            try {
                const period = document.getElementById('periodFilter').value;
                const response = await fetch(`/api/medical/request-history?period=${period}`);
                const data = await response.json();

                document.getElementById('historyTotalRequests').textContent = data.statistics.totalRequests;
                document.getElementById('historyTotalItems').textContent = data.statistics.totalItemsRequested;
                document.getElementById('completionRate').textContent = data.statistics.completionRate + '%';
                document.getElementById('historyPendingRequests').textContent = data.statistics.pendingRequests;

                const topItemsList = document.getElementById('topItemsList');
                if (data.topItems.length === 0) {
                    topItemsList.innerHTML = '<div class="empty-state"><p>No data yet</p></div>';
                } else {
                    topItemsList.innerHTML = data.topItems.map((item, index) => `
                        <div style="padding: 12px; border-bottom: 1px solid #e0e0e0; display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong>${index + 1}. ${item.itemName}</strong>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 18px; font-weight: bold; color: var(--primary-blue);">${item.totalRequested}</div>
                                <div style="font-size: 12px; color: #999;">times requested</div>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (error) {
                console.error('Error loading history:', error);
            }
        }

        // Modal handlers
        function closeItemModal(event) {
            if (event && event.target.id !== 'itemModal') return;
            document.getElementById('itemModal').classList.remove('show');
        }

        function selectItemFromModal() {
            const itemId = document.getElementById('itemModal').getAttribute('data-item-id');
            const itemName = document.getElementById('itemModal').getAttribute('data-item-name');
            if (itemId && itemName) {
                selectItem(itemId, itemName);
            }
            closeItemModal();
        }

        function closeRequestModal(event) {
            if (event && event.target.id !== 'requestModal') return;
            document.getElementById('requestModal').classList.remove('show');
        }
    </script>
</body>
</html>
