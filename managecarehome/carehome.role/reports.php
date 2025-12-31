<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - CareHome Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Dashboard layout */
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #2c3e50, #3498db);
            color: white;
            height: 100vh;
            position: fixed;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .sidebar-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-header h2 {
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .menu-item a:hover, .menu-item.active a {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 4px solid #e74c3c;
        }

        .menu-item a i {
            width: 25px;
            margin-right: 10px;
        }

        /* Main content styles */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 0;
            width: calc(100% - 250px);
        }

        .main-header {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .main-header h1 {
            font-size: 1.5rem;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #7f8c8d;
        }

        .content-area {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h2 {
            font-size: 1.8rem;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .page-header p {
            color: #7f8c8d;
        }

        /* Report Summary Cards */
        .report-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .summary-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-size: 1.5rem;
            background: rgba(52, 152, 219, 0.2);
            color: #3498db;
        }

        .summary-content h3 {
            font-size: 1rem;
            color: #7f8c8d;
            margin-bottom: 5px;
        }

        .summary-number {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }

        .summary-card small {
            color: #95a5a6;
        }

        /* Sub-content navigation */
        .sub-content-nav {
            display: flex;
            background: white;
            border-radius: 8px;
            padding: 5px;
            margin-bottom: 25px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
        }

        .sub-nav-btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.3s;
            color: #7f8c8d;
            font-weight: 500;
            min-width: 200px;
        }

        .sub-nav-btn.active {
            background: #3498db;
            color: white;
            box-shadow: 0 2px 5px rgba(52, 152, 219, 0.3);
        }

        /* Sub-content sections */
        .sub-content {
            display: none;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .sub-content.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sub-content-header {
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: white;
            padding: 15px 25px;
            font-size: 1.2rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sub-content-body {
            padding: 25px;
        }

        /* Report controls */
        .report-controls {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .control-group {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-width: 200px;
        }

        .control-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-weight: 500;
            color: #2c3e50;
        }

        .control-group select {
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border 0.3s;
        }

        .control-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }

        /* Report preview */
        .report-preview {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 25px;
            background: #f8f9fa;
        }

        .report-preview h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .preview-content {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .report-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .stat-item {
            background: white;
            padding: 15px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .stat-item i {
            color: #3498db;
            font-size: 1.2rem;
        }

        .resident-list-preview, .chart-preview, .operational-metrics {
            background: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .resident-list-preview h4, .chart-preview h4, .operational-metrics h4 {
            color: #2c3e50;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .resident-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .resident-item:last-child {
            border-bottom: none;
        }

        .resident-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 15px;
        }

        .resident-details {
            flex: 1;
        }

        .resident-details h5 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .resident-details p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .resident-status {
            margin-left: 15px;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-badge.active {
            background: rgba(46, 204, 113, 0.2);
            color: #2ecc71;
        }

        .chart-container {
            height: 200px;
            margin: 20px 0;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .metric-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .metric-item i {
            font-size: 1.5rem;
            color: #3498db;
        }

        .metric-item h5 {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .metric-item p {
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        /* Report actions */
        .report-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3);
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-info {
            background: #9b59b6;
            color: white;
        }

        .btn-info:hover {
            background: #8e44ad;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .modal-header h3 {
            color: #2c3e50;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #7f8c8d;
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Responsive styles */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-header h2 span, .menu-item a span {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
            
            .report-controls {
                flex-direction: column;
            }
            
            .control-group {
                min-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .report-summary {
                grid-template-columns: 1fr;
            }
            
            .sub-content-nav {
                flex-direction: column;
            }
            
            .sub-nav-btn {
                min-width: 100%;
            }
            
            .report-stats, .metrics-grid {
                grid-template-columns: 1fr;
            }
            
            .report-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .content-area {
                padding: 15px;
            }
            
            .main-header {
                padding: 15px;
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .resident-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .resident-status {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2><i class="fas fa-home"></i> <span>CareHome Staff</span></h2>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="sdash.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="residents.php">
                        <i class="fas fa-users"></i>
                        <span>Residents</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="accounts.php">
                        <i class="fas fa-calculator"></i>
                        <span>Accounts</span>
                    </a>
                </li>
                <li class="menu-item active">
                    <a href="reports.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <header class="main-header">
                <h1><i class="fas fa-chart-bar"></i> Reports & Analytics</h1>
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span>Admin User</span>
                </div>
            </header>

            <div class="content-area">
                <div class="page-header">
                    <h2>Comprehensive Reporting System</h2>
                    <p>Generate detailed reports and analytics for residents and carehome operations</p>
                </div>

                <!-- Report Summary Cards -->
                <div class="report-summary">
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Total Reports Generated</h3>
                            <p class="summary-number">24</p>
                            <small>This Month</small>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Downloads</h3>
                            <p class="summary-number">156</p>
                            <small>This Month</small>
                        </div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="summary-content">
                            <h3>Last Generated</h3>
                            <p class="summary-number">2 hours ago</p>
                            <small>Resident Report</small>
                        </div>
                    </div>
                </div>

                <!-- Sub-content Navigation -->
                <div class="sub-content-nav">
                    <button class="sub-nav-btn active" data-target="resident-report">
                        <i class="fas fa-user-chart"></i>
                        Resident Report
                    </button>
                    <button class="sub-nav-btn" data-target="carehome-report">
                        <i class="fas fa-building"></i>
                        CareHome Report
                    </button>
                </div>

                <!-- Resident Report Sub-content -->
                <div id="resident-report" class="sub-content active">
                    <div class="sub-content-header">
                        <i class="fas fa-user-chart"></i>
                        Resident Reports
                    </div>
                    <div class="sub-content-body">
                        <div class="report-controls">
                            <div class="control-group">
                                <label for="residentReportType">
                                    <i class="fas fa-filter"></i>
                                    Report Type
                                </label>
                                <select id="residentReportType">
                                    <option value="individual">Individual Resident</option>
                                    <option value="all">All Residents</option>
                                    <option value="room">By Room</option>
                                    <option value="admission">Admission Report</option>
                                    <option value="medical">Medical Records</option>
                                </select>
                            </div>
                            <div class="control-group" id="residentSelectorGroup" style="display:none;">
                                <label for="residentSelector">
                                    <i class="fas fa-user"></i>
                                    Select Resident
                                </label>
                                <select id="residentSelector">
                                    <option value="RES001">John Smith (Room 101)</option>
                                    <option value="RES002">Mary Johnson (Room 102)</option>
                                    <option value="RES003">Robert Wilson (Room 103)</option>
                                    <option value="RES004">Susan Brown (Room 104)</option>
                                    <option value="RES005">William Davis (Room 105)</option>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="residentDateRange">
                                    <i class="fas fa-calendar"></i>
                                    Date Range
                                </label>
                                <select id="residentDateRange">
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="quarter">This Quarter</option>
                                    <option value="year">This Year</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="residentFormat">
                                    <i class="fas fa-file"></i>
                                    Format
                                </label>
                                <select id="residentFormat">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>
                        </div>

                        <div class="report-preview">
                            <h3>Report Preview</h3>
                            <div class="preview-content">
                                <div class="report-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-users"></i>
                                        <span>Total Residents: 45</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-bed"></i>
                                        <span>Occupied Rooms: 38</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-percentage"></i>
                                        <span>Occupancy Rate: 84%</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-calendar-plus"></i>
                                        <span>New Admissions: 3</span>
                                    </div>
                                </div>
                                
                                <div class="resident-list-preview">
                                    <h4>Resident Summary</h4>
                                    <div class="resident-item">
                                        <div class="resident-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="resident-details">
                                            <h5>John Smith</h5>
                                            <p>Room 101 • Age 72 • Admitted: 2024-01-15</p>
                                        </div>
                                        <div class="resident-status">
                                            <span class="status-badge active">Active</span>
                                        </div>
                                    </div>
                                    <div class="resident-item">
                                        <div class="resident-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="resident-details">
                                            <h5>Mary Johnson</h5>
                                            <p>Room 102 • Age 68 • Admitted: 2024-01-20</p>
                                        </div>
                                        <div class="resident-status">
                                            <span class="status-badge active">Active</span>
                                        </div>
                                    </div>
                                    <div class="resident-item">
                                        <div class="resident-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="resident-details">
                                            <h5>Robert Wilson</h5>
                                            <p>Room 103 • Age 75 • Admitted: 2024-02-01</p>
                                        </div>
                                        <div class="resident-status">
                                            <span class="status-badge active">Active</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-actions">
                            <button class="btn btn-primary" id="generateResidentReport">
                                <i class="fas fa-download"></i>
                                Generate Report
                            </button>
                            <button class="btn btn-secondary" id="previewResidentReport">
                                <i class="fas fa-eye"></i>
                                Preview Report
                            </button>
                            <button class="btn btn-info" id="scheduleResidentReport">
                                <i class="fas fa-clock"></i>
                                Schedule Report
                            </button>
                        </div>
                    </div>
                </div>

                <!-- CareHome Report Sub-content -->
                <div id="carehome-report" class="sub-content">
                    <div class="sub-content-header">
                        <i class="fas fa-building"></i>
                        CareHome Reports
                    </div>
                    <div class="sub-content-body">
                        <div class="report-controls">
                            <div class="control-group">
                                <label for="carehomeReportType">
                                    <i class="fas fa-filter"></i>
                                    Report Type
                                </label>
                                <select id="carehomeReportType">
                                    <option value="financial">Financial Report</option>
                                    <option value="operational">Operational Report</option>
                                    <option value="staff">Staff Report</option>
                                    <option value="facility">Facility Report</option>
                                    <option value="compliance">Compliance Report</option>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="carehomeDateRange">
                                    <i class="fas fa-calendar"></i>
                                    Date Range
                                </label>
                                <select id="carehomeDateRange">
                                    <option value="today">Today</option>
                                    <option value="week">This Week</option>
                                    <option value="month">This Month</option>
                                    <option value="quarter">This Quarter</option>
                                    <option value="year">This Year</option>
                                    <option value="custom">Custom Range</option>
                                </select>
                            </div>
                            <div class="control-group">
                                <label for="carehomeFormat">
                                    <i class="fas fa-file"></i>
                                    Format
                                </label>
                                <select id="carehomeFormat">
                                    <option value="pdf">PDF</option>
                                    <option value="excel">Excel</option>
                                    <option value="csv">CSV</option>
                                </select>
                            </div>
                        </div>

                        <div class="report-preview">
                            <h3>Report Preview</h3>
                            <div class="preview-content">
                                <div class="report-stats">
                                    <div class="stat-item">
                                        <i class="fas fa-dollar-sign"></i>
                                        <span>Monthly Revenue: $25,450</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-chart-line"></i>
                                        <span>Growth Rate: +12%</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-users"></i>
                                        <span>Staff Count: 12</span>
                                    </div>
                                    <div class="stat-item">
                                        <i class="fas fa-star"></i>
                                        <span>Rating: 4.8/5</span>
                                    </div>
                                </div>
                                
                                <div class="chart-preview">
                                    <h4>Financial Overview</h4>
                                    <div class="chart-container">
                                        <canvas id="financialChart"></canvas>
                                    </div>
                                </div>
                                
                                <div class="operational-metrics">
                                    <h4>Operational Metrics</h4>
                                    <div class="metrics-grid">
                                        <div class="metric-item">
                                            <i class="fas fa-bed"></i>
                                            <div>
                                                <h5>Room Occupancy</h5>
                                                <p>84% (38/45 rooms)</p>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <i class="fas fa-clock"></i>
                                            <div>
                                                <h5>Average Stay</h5>
                                                <p>2.3 years</p>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <i class="fas fa-heart"></i>
                                            <div>
                                                <h5>Health Score</h5>
                                                <p>92%</p>
                                            </div>
                                        </div>
                                        <div class="metric-item">
                                            <i class="fas fa-smile"></i>
                                            <div>
                                                <h5>Satisfaction</h5>
                                                <p>4.8/5</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="report-actions">
                            <button class="btn btn-primary" id="generateCarehomeReport">
                                <i class="fas fa-download"></i>
                                Generate Report
                            </button>
                            <button class="btn btn-secondary" id="previewCarehomeReport">
                                <i class="fas fa-eye"></i>
                                Preview Report
                            </button>
                            <button class="btn btn-info" id="scheduleCarehomeReport">
                                <i class="fas fa-clock"></i>
                                Schedule Report
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Schedule Report Modal -->
    <div class="modal" id="scheduleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Schedule Report</h3>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="scheduleForm">
                    <div class="control-group">
                        <label for="scheduleFrequency">
                            <i class="fas fa-calendar"></i>
                            Frequency
                        </label>
                        <select id="scheduleFrequency" required>
                            <option value="daily">Daily</option>
                            <option value="weekly">Weekly</option>
                            <option value="monthly">Monthly</option>
                            <option value="quarterly">Quarterly</option>
                        </select>
                    </div>
                    <div class="control-group">
                        <label for="scheduleStartDate">
                            <i class="fas fa-calendar-day"></i>
                            Start Date
                        </label>
                        <input type="date" id="scheduleStartDate" required>
                    </div>
                    <div class="control-group">
                        <label for="scheduleEmail">
                            <i class="fas fa-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" id="scheduleEmail" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="cancelSchedule">Cancel</button>
                <button class="btn btn-primary" id="confirmSchedule">Schedule</button>
            </div>
        </div>
    </div>

    <script>
        // Sample data
        const residents = [
            { id: "RES001", name: "John Smith", room: "101", age: 72, admissionDate: "2024-01-15", status: "active" },
            { id: "RES002", name: "Mary Johnson", room: "102", age: 68, admissionDate: "2024-01-20", status: "active" },
            { id: "RES003", name: "Robert Wilson", room: "103", age: 75, admissionDate: "2024-02-01", status: "active" },
            { id: "RES004", name: "Susan Brown", room: "104", age: 80, admissionDate: "2024-02-15", status: "active" },
            { id: "RES005", name: "William Davis", room: "105", age: 70, admissionDate: "2024-03-01", status: "active" }
        ];

        // DOM elements
        const subNavButtons = document.querySelectorAll('.sub-nav-btn');
        const subContents = document.querySelectorAll('.sub-content');
        const scheduleModal = document.getElementById('scheduleModal');
        const closeModal = document.querySelector('.close-modal');
        const cancelSchedule = document.getElementById('cancelSchedule');
        const confirmSchedule = document.getElementById('confirmSchedule');
        const scheduleForm = document.getElementById('scheduleForm');

        // Chart initialization
        let financialChart;

        // Switch between sub-content sections
        subNavButtons.forEach(button => {
            button.addEventListener('click', () => {
                const targetId = button.getAttribute('data-target');
                
                // Update active button
                subNavButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Show target content
                subContents.forEach(content => {
                    content.classList.remove('active');
                    if (content.id === targetId) {
                        content.classList.add('active');
                    }
                });
                
                // Initialize chart if showing carehome report
                if (targetId === 'carehome-report') {
                    initializeChart();
                }
            });
        });

        // Toggle resident selector for Individual Resident type
        const residentReportType = document.getElementById('residentReportType');
        const residentSelectorGroup = document.getElementById('residentSelectorGroup');
        const toggleResidentSelector = () => {
            if (residentReportType.value === 'individual') {
                residentSelectorGroup.style.display = 'block';
            } else {
                residentSelectorGroup.style.display = 'none';
            }
        };
        residentReportType.addEventListener('change', toggleResidentSelector);
        // Initialize on load
        toggleResidentSelector();

        // Initialize financial chart
        function initializeChart() {
            const ctx = document.getElementById('financialChart').getContext('2d');
            
            if (financialChart) {
                financialChart.destroy();
            }
            
            financialChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                    datasets: [
                        {
                            label: 'Income',
                            data: [22000, 24000, 23000, 25000, 26000, 25450],
                            backgroundColor: 'rgba(46, 204, 113, 0.7)',
                            borderColor: 'rgba(46, 204, 113, 1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Expenses',
                            data: [17000, 17500, 18000, 18500, 19000, 18230],
                            backgroundColor: 'rgba(231, 76, 60, 0.7)',
                            borderColor: 'rgba(231, 76, 60, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value.toLocaleString();
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.dataset.label + ': $' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Report generation functions
        function generateReport(type) {
            const format = document.getElementById(`${type}Format`).value;
            const reportType = document.getElementById(`${type}ReportType`).value;
            const dateRange = document.getElementById(`${type}DateRange`).value;
            
            // Simulate report generation
            showNotification(`Generating ${type} report in ${format.toUpperCase()} format...`, 'info');
            
            setTimeout(() => {
                showNotification(`${type.charAt(0).toUpperCase() + type.slice(1)} report generated successfully!`, 'success');
                
                // Update summary cards
                updateSummaryCards();
            }, 2000);
        }

        function previewReport(type) {
            showNotification(`Opening ${type} report preview...`, 'info');
            
            // In a real application, this would open a detailed preview
            setTimeout(() => {
                alert(`This would show a detailed preview of the ${type} report.`);
            }, 1000);
        }

        function openScheduleModal(type) {
            document.getElementById('scheduleForm').dataset.reportType = type;
            scheduleModal.style.display = 'flex';
        }

        function closeScheduleModal() {
            scheduleModal.style.display = 'none';
            scheduleForm.reset();
        }

        function scheduleReport() {
            const type = scheduleForm.dataset.reportType;
            const frequency = document.getElementById('scheduleFrequency').value;
            const startDate = document.getElementById('scheduleStartDate').value;
            const email = document.getElementById('scheduleEmail').value;
            
            if (!frequency || !startDate || !email) {
                showNotification('Please fill all required fields', 'error');
                return;
            }
            
            showNotification(`${type.charAt(0).toUpperCase() + type.slice(1)} report scheduled for ${frequency} delivery to ${email}`, 'success');
            closeScheduleModal();
            
            // Update summary cards
            updateSummaryCards();
        }

        function updateSummaryCards() {
            // Simulate updating the summary cards with new data
            const reportsGenerated = document.querySelector('.summary-card:nth-child(1) .summary-number');
            const downloads = document.querySelector('.summary-card:nth-child(2) .summary-number');
            const lastGenerated = document.querySelector('.summary-card:nth-child(3) .summary-number');
            
            // Increment the numbers
            reportsGenerated.textContent = parseInt(reportsGenerated.textContent) + 1;
            downloads.textContent = parseInt(downloads.textContent) + 1;
            lastGenerated.textContent = 'Just now';
        }

        function showNotification(message, type) {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <span>${message}</span>
                <button class="close-notification">&times;</button>
            `;
            
            // Add styles for notification
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 15px 20px;
                border-radius: 5px;
                color: white;
                z-index: 1000;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-width: 300px;
                animation: slideIn 0.3s ease;
                background: ${type === 'success' ? '#2ecc71' : type === 'error' ? '#e74c3c' : '#3498db'};
            `;
            
            // Add keyframes for animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
            `;
            document.head.appendChild(style);
            
            document.body.appendChild(notification);
            
            // Close notification on button click
            notification.querySelector('.close-notification').addEventListener('click', () => {
                notification.remove();
            });
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }

        // Event listeners
        document.getElementById('generateResidentReport').addEventListener('click', () => generateReport('resident'));
        document.getElementById('previewResidentReport').addEventListener('click', () => previewReport('resident'));
        document.getElementById('scheduleResidentReport').addEventListener('click', () => openScheduleModal('resident'));
        
        document.getElementById('generateCarehomeReport').addEventListener('click', () => generateReport('carehome'));
        document.getElementById('previewCarehomeReport').addEventListener('click', () => previewReport('carehome'));
        document.getElementById('scheduleCarehomeReport').addEventListener('click', () => openScheduleModal('carehome'));
        
        closeModal.addEventListener('click', closeScheduleModal);
        cancelSchedule.addEventListener('click', closeScheduleModal);
        confirmSchedule.addEventListener('click', scheduleReport);

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === scheduleModal) {
                closeScheduleModal();
            }
        });

        // Initialize the page
        document.addEventListener('DOMContentLoaded', () => {
            // Initialize chart if showing carehome report
            const targetId = document.querySelector('.sub-nav-btn.active').getAttribute('data-target');
            if (targetId === 'carehome-report') {
                initializeChart();
            }
        });
    </script>
</body>
</html>