<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pharmacist Dashboard - Clinic Inventory</title>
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

        .prescription-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid var(--primary-blue);
            margin-bottom: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .prescription-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .prescription-card.cannot-dispense {
            border-left-color: var(--warning-orange);
            opacity: 0.7;
        }

        .prescription-number {
            font-weight: bold;
            color: var(--primary-blue);
            font-size: 16px;
            margin-bottom: 8px;
        }

        .prescription-detail {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            font-size: 13px;
            color: #666;
            margin-top: 10px;
        }

        .prescription-detail div {
            display: flex;
            align-items: center;
        }

        .prescription-detail i {
            margin-right: 6px;
            color: var(--primary-blue);
            min-width: 16px;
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
            max-width: 600px;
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

        .medicine-item {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .medicine-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .medicine-name {
            font-weight: 600;
            color: #333;
        }

        .medicine-status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }

        .medicine-status.available {
            background-color: #e8f5e9;
            color: var(--success-green);
        }

        .medicine-status.unavailable {
            background-color: #ffebee;
            color: var(--danger-red);
        }

        .medicine-details {
            font-size: 12px;
            color: #666;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }

        .table-responsive {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        thead {
            background-color: var(--light-blue);
            border-bottom: 2px solid var(--primary-blue);
        }

        th {
            color: var(--primary-blue);
            font-weight: 600;
            padding: 15px;
            text-align: left;
            font-size: 13px;
            text-transform: uppercase;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }

        tr:hover {
            background-color: #f9f9f9;
        }

        .alert-banner {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-critical {
            background-color: #ffebee;
            border-left-color: var(--danger-red);
            color: var(--danger-red);
        }

        .alert-warning {
            background-color: #fff3e0;
            border-left-color: var(--warning-orange);
            color: var(--warning-orange);
        }

        .batch-card {
            background: white;
            padding: 16px;
            border-radius: 8px;
            border-left: 3px solid var(--primary-blue);
            margin-bottom: 12px;
        }

        .batch-card.expired {
            border-left-color: var(--danger-red);
            background-color: #ffebee;
        }

        .batch-card.expiring-soon {
            border-left-color: var(--warning-orange);
            background-color: #fff3e0;
        }

        .batch-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .batch-number {
            font-weight: 600;
            color: #333;
        }

        .expiry-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
        }

        .expiry-critical {
            background-color: #ffcdd2;
            color: var(--danger-red);
        }

        .expiry-warning {
            background-color: #ffe0b2;
            color: var(--warning-orange);
        }

        .expiry-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            font-size: 12px;
            color: #666;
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

            .prescription-detail {
                grid-template-columns: 1fr;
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
            <i class="fas fa-pills"></i><br>Pharmacist
        </div>
        <div class="nav-link active" onclick="switchTab('dispensing')">
            <i class="fas fa-prescription-bottle-medical"></i>Dispensing
        </div>
        <div class="nav-link" onclick="switchTab('expiry-batch')">
            <i class="fas fa-calendar-times"></i>Expiry & Batch
        </div>
        <div class="nav-link" onclick="switchTab('returns')">
            <i class="fas fa-undo"></i>Returns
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
            <h1>Pharmacist Dashboard</h1>
            <div class="user-info">
                <div><strong>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong></div>
                <div style="font-size: 12px;">{{ Auth::user()->email }}</div>
            </div>
        </div>

        <!-- 3.1 Prescription Dispensing Dashboard -->
        <div id="dispensing" class="dashboard-section active">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-prescription-bottle-medical"></i>Prescription Dispensing
                </div>
                <button class="btn-refresh" onclick="loadApprovedPrescriptions()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Dispensing Overview Stats -->
            <div class="grid-4" style="margin-bottom: 30px;">
                <div class="stat-card warning">
                    <div class="stat-card-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="stat-card-value" id="pendingPrescriptions">0</div>
                    <div class="stat-card-label">Pending Prescriptions</div>
                </div>
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-card-value" id="totalDispensed">0</div>
                    <div class="stat-card-label">Total Dispensed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon"><i class="fas fa-pills"></i></div>
                    <div class="stat-card-value" id="todaysDispensed">0</div>
                    <div class="stat-card-label">Today's Count</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon"><i class="fas fa-undo"></i></div>
                    <div class="stat-card-value" id="totalReturns">0</div>
                    <div class="stat-card-label">Total Returns</div>
                </div>
            </div>

            <!-- Search -->
            <div class="filter-section" style="margin-bottom: 20px;">
                <div class="form-group">
                    <label for="prescriptionSearch">Search Prescription</label>
                    <input type="text" id="prescriptionSearch" placeholder="Search by number or patient name..." 
                           onkeyup="applyPrescriptionFilters()">
                </div>
            </div>

            <!-- Approved Prescriptions List -->
            <div id="prescriptionsList">
                <div class="empty-state">
                    <i class="fas fa-prescription-bottle-medical"></i>
                    <p>Loading prescriptions...</p>
                </div>
            </div>
        </div>

        <!-- 3.2 Medicine Expiry & Batch Dashboard -->
        <div id="expiry-batch" class="dashboard-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-calendar-times"></i>Medicine Expiry & Batch Tracking
                </div>
                <button class="btn-refresh" onclick="loadBatchInfo()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Expiry Alerts Summary -->
            <div class="grid-3" style="margin-bottom: 30px;">
                <div class="stat-card danger">
                    <div class="stat-card-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-card-value" id="expiredCount">0</div>
                    <div class="stat-card-label">Already Expired</div>
                </div>
                <div class="stat-card danger">
                    <div class="stat-card-icon"><i class="fas fa-clock"></i></div>
                    <div class="stat-card-value" id="criticalCount">0</div>
                    <div class="stat-card-label">Critical (≤7 days)</div>
                </div>
                <div class="stat-card warning">
                    <div class="stat-card-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="stat-card-value" id="warningCount">0</div>
                    <div class="stat-card-label">Warning (≤30 days)</div>
                </div>
            </div>

            <!-- Tabs for different batch views -->
            <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                <button class="btn-secondary" style="background-color: var(--danger-red);" onclick="showBatchTab('expired')">
                    <i class="fas fa-times-circle"></i> Expired
                </button>
                <button class="btn-secondary" style="background-color: var(--warning-orange);" onclick="showBatchTab('expiring')">
                    <i class="fas fa-exclamation-circle"></i> Expiring Soon
                </button>
                <button class="btn-secondary" style="background-color: var(--success-green);" onclick="showBatchTab('valid')">
                    <i class="fas fa-check-circle"></i> Valid Stock
                </button>
            </div>

            <!-- Expired Batches -->
            <div id="expiredBatchesContainer" style="margin-bottom: 30px;">
                <div class="empty-state">
                    <p>Loading expired batches...</p>
                </div>
            </div>

            <!-- Expiring Soon Batches -->
            <div id="expiringBatchesContainer" style="display: none; margin-bottom: 30px;">
                <div class="empty-state">
                    <p>Loading expiring batches...</p>
                </div>
            </div>

            <!-- Valid Batches -->
            <div id="validBatchesContainer" style="display: none; margin-bottom: 30px;">
                <div class="empty-state">
                    <p>Loading valid batches...</p>
                </div>
            </div>
        </div>

        <!-- Returns & Restocking Dashboard -->
        <div id="returns" class="dashboard-section">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <div class="section-title">
                    <i class="fas fa-undo"></i>Medicine Returns & Restocking
                </div>
                <button class="btn-refresh" onclick="loadReturnsData()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>

            <!-- Returns Summary -->
            <div class="grid-2" style="margin-bottom: 30px;">
                <div class="stat-card success">
                    <div class="stat-card-icon"><i class="fas fa-undo"></i></div>
                    <div class="stat-card-value" id="totalReturnsCount">0</div>
                    <div class="stat-card-label">Total Returns</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon"><i class="fas fa-retweet"></i></div>
                    <div class="stat-card-value" id="medicinesRestocked">0</div>
                    <div class="stat-card-label">Medicines Restocked</div>
                </div>
            </div>

            <!-- Restock Summary Table -->
            <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary-blue); margin-bottom: 15px;">
                    <i class="fas fa-retweet"></i> Restock Summary
                </h3>
                <div id="restockSummaryTable">
                    <div class="empty-state">
                        <p>No returns yet</p>
                    </div>
                </div>
            </div>

            <!-- Recent Returns Table -->
            <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary-blue); margin-bottom: 15px;">
                    <i class="fas fa-list"></i> Recent Returns
                </h3>
                <div id="returnsTable">
                    <div class="empty-state">
                        <p>No returns recorded</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prescription Detail Modal -->
    <div id="prescriptionModal" class="modal" onclick="closePrescriptionModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2 class="modal-title">Prescription Details</h2>
                <button class="modal-close" onclick="closePrescriptionModal()">×</button>
            </div>
            <div id="prescriptionModalBody"></div>
            <div id="dispensingFormSection" style="margin-top: 20px;"></div>
        </div>
    </div>

    <!-- Return Medicine Modal -->
    <div id="returnModal" class="modal" onclick="closeReturnModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h2 class="modal-title">Record Return</h2>
                <button class="modal-close" onclick="closeReturnModal()">×</button>
            </div>
            <div id="returnModalBody"></div>
        </div>
    </div>

    <script>
        let allPrescriptions = [];
        let allBatches = { expired: [], expiringSoon: [], valid: [] };
        let allReturns = [];

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', function() {
            loadApprovedPrescriptions();
            loadDispensingOverview();
            loadBatchInfo();
            loadReturnsData();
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

        // Load approved prescriptions
        async function loadApprovedPrescriptions() {
            try {
                const response = await fetch('/api/pharmacist/approved-prescriptions');
                const data = await response.json();
                allPrescriptions = data.prescriptions || [];
                displayPrescriptions(allPrescriptions);
            } catch (error) {
                console.error('Error loading prescriptions:', error);
                document.getElementById('prescriptionsList').innerHTML = 
                    '<div class="empty-state"><i class="fas fa-exclamation-triangle"></i><p>Error loading prescriptions</p></div>';
            }
        }

        // Display prescriptions
        function displayPrescriptions(prescriptions) {
            const container = document.getElementById('prescriptionsList');
            if (prescriptions.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>No pending prescriptions</p></div>';
                return;
            }

            container.innerHTML = prescriptions.map(pres => `
                <div class="prescription-card ${!pres.canDispenseAll ? 'cannot-dispense' : ''}" onclick="viewPrescription('${pres.id}')">
                    <div class="prescription-number">
                        <i class="fas fa-prescription"></i> ${pres.prescriptionNumber}
                        ${!pres.canDispenseAll ? '<span style="color: var(--warning-orange); margin-left: 10px;"><i class="fas fa-exclamation-circle"></i> Insufficient Stock</span>' : ''}
                    </div>
                    <div class="prescription-detail">
                        <div><i class="fas fa-user"></i>Patient: ${pres.patientName}</div>
                        <div><i class="fas fa-calendar"></i>Date: ${pres.prescriptionDate}</div>
                        <div><i class="fas fa-pills"></i>Medicines: ${pres.medicineCount}</div>
                        <div><i class="fas fa-doctor"></i>Doctor: ${pres.issuedBy}</div>
                        <div><i class="fas fa-badge-check"></i>Status: ${pres.status}</div>
                        <div><i class="fas fa-check-circle" style="color: ${pres.canDispenseAll ? 'var(--success-green)' : 'var(--warning-orange)'}"></i>${pres.canDispenseAll ? 'Can Dispense' : 'Stock Issues'}</div>
                    </div>
                </div>
            `).join('');
        }

        // Apply prescription filters
        function applyPrescriptionFilters() {
            const search = document.getElementById('prescriptionSearch').value.toLowerCase();
            const filtered = allPrescriptions.filter(p =>
                p.prescriptionNumber.toLowerCase().includes(search) ||
                p.patientName.toLowerCase().includes(search)
            );
            displayPrescriptions(filtered);
        }

        // View prescription detail
        async function viewPrescription(prescriptionId) {
            try {
                const response = await fetch(`/api/pharmacist/prescription-detail/${prescriptionId}`);
                const data = await response.json();
                const pres = data.prescription;

                let modalBody = `
                    <div style="margin-bottom: 20px;">
                        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 15px;">
                            <div><strong>Prescription:</strong> ${pres.prescription_number}</div>
                            <div><strong>Patient:</strong> ${pres.patient_name}</div>
                            <div><strong>Date:</strong> ${new Date(pres.prescription_date).toLocaleDateString()}</div>
                            <div><strong>Doctor:</strong> ${pres.issued_by}</div>
                            <div><strong>Status:</strong> ${pres.status}</div>
                            <div><strong>Notes:</strong> ${pres.notes || 'N/A'}</div>
                        </div>
                        <h4 style="color: var(--primary-blue); margin: 20px 0 15px 0;">Medicines:</h4>
                        <div id="medicinesInModal">
                            ${pres.medicines.map((med, idx) => {
                                const available = med.item ? med.item.getTotalQuantity() : 0;
                                const canDispense = available >= med.quantity_prescribed;
                                return `
                                <div class="medicine-item">
                                    <div class="medicine-item-header">
                                        <div class="medicine-name">${med.medicine_name}</div>
                                        <span class="medicine-status ${canDispense ? 'available' : 'unavailable'}">
                                            ${canDispense ? 'Available' : 'Insufficient Stock'}
                                        </span>
                                    </div>
                                    <div class="medicine-details">
                                        <div><strong>Prescribed:</strong> ${med.quantity_prescribed} ${med.unit_of_measure}</div>
                                        <div><strong>Dosage:</strong> ${med.dosage}</div>
                                        <div><strong>Frequency:</strong> ${med.frequency}</div>
                                        <div><strong>Duration:</strong> ${med.duration}</div>
                                    </div>
                                    <div style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #e0e0e0; font-size: 12px; color: #666;">
                                        <strong>Notes:</strong> ${med.notes || 'No additional notes'}
                                    </div>
                                </div>
                                `;
                            }).join('')}
                        </div>
                    </div>
                `;

                // Add dispensing form if status is approved
                if (pres.status === 'approved') {
                    modalBody += `
                        <h4 style="color: var(--primary-blue); margin: 20px 0 15px 0;">Dispense Medicines:</h4>
                        <form id="dispensingForm">
                            ${pres.medicines.map((med, idx) => `
                                <div style="background: #f9f9f9; padding: 12px; border-radius: 6px; margin-bottom: 12px;">
                                    <div style="font-weight: 600; margin-bottom: 8px;">${med.medicine_name}</div>
                                    <div class="form-group">
                                        <label>Batch Number</label>
                                        <input type="text" name="medicines[${idx}][batch_number]" required placeholder="Enter batch number">
                                    </div>
                                    <div class="form-group">
                                        <label>Expiry Date</label>
                                        <input type="date" name="medicines[${idx}][expiry_date]" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Quantity to Dispense (Max: ${med.quantity_prescribed})</label>
                                        <input type="number" name="medicines[${idx}][quantity_dispensed]" value="${med.quantity_prescribed}" max="${med.quantity_prescribed}" required min="1">
                                    </div>
                                    <div class="form-group">
                                        <label>Unit Price (Optional)</label>
                                        <input type="number" name="medicines[${idx}][unit_price]" step="0.01" placeholder="0.00">
                                    </div>
                                    <div class="form-group">
                                        <label>Notes</label>
                                        <input type="text" name="medicines[${idx}][notes]" placeholder="Any special notes">
                                    </div>
                                    <input type="hidden" name="medicines[${idx}][prescription_medicine_id]" value="${med.id}">
                                </div>
                            `).join('')}
                            <button type="button" class="btn-submit" onclick="dispensePrescription('${prescriptionId}')">
                                <i class="fas fa-check"></i> Confirm Dispensing
                            </button>
                        </form>
                    `;
                }

                document.getElementById('prescriptionModalBody').innerHTML = modalBody;
                document.getElementById('prescriptionModal').classList.add('show');
            } catch (error) {
                console.error('Error loading prescription detail:', error);
                alert('Error loading prescription details');
            }
        }

        // Dispense prescription
        async function dispensePrescription(prescriptionId) {
            const form = document.getElementById('dispensingForm');
            const formData = new FormData(form);
            const medicines = [];

            // Parse form data
            for (let [key, value] of formData.entries()) {
                if (key.includes('batch_number')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].batch_number = value;
                } else if (key.includes('expiry_date')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].expiry_date = value;
                } else if (key.includes('quantity_dispensed')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].quantity_dispensed = parseInt(value);
                } else if (key.includes('unit_price')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].unit_price = parseFloat(value) || 0;
                } else if (key.includes('notes')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].notes = value;
                } else if (key.includes('prescription_medicine_id')) {
                    const idx = key.match(/\[(\d+)\]/)[1];
                    if (!medicines[idx]) medicines[idx] = {};
                    medicines[idx].prescription_medicine_id = value;
                }
            }

            try {
                const response = await fetch('/api/pharmacist/dispense-medicines', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        prescription_id: prescriptionId,
                        medicines: medicines.filter(m => m)
                    })
                });

                const data = await response.json();
                if (data.success) {
                    alert('Medicines dispensed successfully!');
                    closePrescriptionModal();
                    loadApprovedPrescriptions();
                    loadDispensingOverview();
                } else {
                    alert('Error: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Error dispensing medicines');
            }
        }

        // Load dispensing overview
        async function loadDispensingOverview() {
            try {
                const response = await fetch('/api/pharmacist/dispensing-overview');
                const data = await response.json();
                document.getElementById('pendingPrescriptions').textContent = data.totalPending;
                document.getElementById('totalDispensed').textContent = data.totalDispensed;
                document.getElementById('todaysDispensed').textContent = data.todaysDispensed;
                document.getElementById('totalReturns').textContent = data.totalReturns;
            } catch (error) {
                console.error('Error loading overview:', error);
            }
        }

        // Load batch information
        async function loadBatchInfo() {
            try {
                const response = await fetch('/api/pharmacist/medicine-batches');
                const batchData = await response.json();
                allBatches = batchData;

                // Load expiry alerts
                const alertResponse = await fetch('/api/pharmacist/expiry-alerts');
                const alertData = await alertResponse.json();

                document.getElementById('expiredCount').textContent = alertData.expired.length;
                document.getElementById('criticalCount').textContent = alertData.totalCritical;
                document.getElementById('warningCount').textContent = alertData.totalWarning;

                displayBatches('expired');
            } catch (error) {
                console.error('Error loading batch info:', error);
            }
        }

        // Display batches
        function displayBatches(type) {
            const batches = allBatches[type + 'Batches'] || [];
            let containerId = type + 'BatchesContainer';
            let container = document.getElementById(containerId);

            if (batches.length === 0) {
                container.innerHTML = '<div class="empty-state"><p>No ' + type + ' batches</p></div>';
                return;
            }

            container.innerHTML = batches.map(batch => {
                let badgeClass = type === 'expired' ? 'expiry-critical' : 'expiry-warning';
                return `
                    <div class="batch-card ${type === 'expired' ? 'expired' : (type === 'expiring-soon' ? 'expiring-soon' : '')}">
                        <div class="batch-header">
                            <div>
                                <div class="batch-number">${batch.medicineName}</div>
                                <div style="font-size: 12px; color: #666;">Batch: ${batch.batchNumber}</div>
                            </div>
                            <span class="expiry-badge ${badgeClass}">
                                ${type === 'expired' ? 'EXPIRED ' + batch.daysUntilExpiry + ' days ago' : (batch.daysUntilExpiry <= 7 ? 'CRITICAL: ' : 'WARNING: ') + batch.daysUntilExpiry + ' days left'}
                            </span>
                        </div>
                        <div class="expiry-info">
                            <div><strong>Expiry Date:</strong> ${batch.expiryDate}</div>
                            <div><strong>Quantity:</strong> ${batch.totalQuantity}</div>
                            <div><strong>Records:</strong> ${batch.recordCount}</div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Show batch tab
        function showBatchTab(type) {
            document.getElementById('expiredBatchesContainer').style.display = type === 'expired' ? 'block' : 'none';
            document.getElementById('expiringBatchesContainer').style.display = type === 'expiring' ? 'block' : 'none';
            document.getElementById('validBatchesContainer').style.display = type === 'valid' ? 'block' : 'none';

            if (type === 'expired') {
                displayBatches('expired');
            } else if (type === 'expiring') {
                displayBatches('expiringSoon');
            } else {
                displayBatches('valid');
            }
        }

        // Load returns data
        async function loadReturnsData() {
            try {
                const response = await fetch('/api/pharmacist/returned-restocked');
                const data = await response.json();
                allReturns = data.returns || [];

                document.getElementById('totalReturnsCount').textContent = data.totalReturns;
                document.getElementById('medicinesRestocked').textContent = data.restockSummary.length;

                // Display restock summary
                const restockTable = document.getElementById('restockSummaryTable');
                if (data.restockSummary.length === 0) {
                    restockTable.innerHTML = '<div class="empty-state"><p>No restocking data</p></div>';
                } else {
                    restockTable.innerHTML = `
                        <table style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Medicine Name</th>
                                    <th>Total Returned</th>
                                    <th>Return Count</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.restockSummary.map(item => `
                                    <tr>
                                        <td>${item.medicineName}</td>
                                        <td>${item.totalReturned}</td>
                                        <td>${item.returnCount}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    `;
                }

                // Display recent returns
                const returnsTable = document.getElementById('returnsTable');
                if (allReturns.length === 0) {
                    returnsTable.innerHTML = '<div class="empty-state"><p>No returns recorded</p></div>';
                } else {
                    returnsTable.innerHTML = `
                        <table style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Medicine</th>
                                    <th>Batch Number</th>
                                    <th>Quantity</th>
                                    <th>Date</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${allReturns.map(ret => `
                                    <tr>
                                        <td>${ret.medicineName}</td>
                                        <td>${ret.batchNumber}</td>
                                        <td>${ret.quantityReturned}</td>
                                        <td>${ret.returnDate}</td>
                                        <td>${ret.returnReason}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    `;
                }
            } catch (error) {
                console.error('Error loading returns:', error);
            }
        }

        // Modal handlers
        function closePrescriptionModal(event) {
            if (event && event.target.id !== 'prescriptionModal') return;
            document.getElementById('prescriptionModal').classList.remove('show');
        }

        function closeReturnModal(event) {
            if (event && event.target.id !== 'returnModal') return;
            document.getElementById('returnModal').classList.remove('show');
        }
    </script>
</body>
</html>
