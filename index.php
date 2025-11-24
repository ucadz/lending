<?php
require_once 'config/auth.php';

// Check if user is authenticated
if (!isAuthenticated()) {
    header('Location: login.php');
    exit;
}

$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lending Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/fontawesome/all.min.css">
    <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-hand-holding-usd"></i>
            <h2>Lending System</h2>
        </div>
        <ul class="nav-menu">
            <li class="active">
                <a href="index.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="clients.php">
                    <i class="fas fa-users"></i>
                    <span>Clients</span>
                </a>
            </li>
            <li>
                <a href="borrower.php">
                    <i class="fas fa-user-tie"></i>
                    <span>Borrowers</span>
                </a>
            </li>
            <li>
                <a href="loans.php">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Loans</span>
                </a>
            </li>
            <li>
                <a href="LoanPlan.php">
                    <i class="fas fa-clipboard-list"></i>
                    <span>Loan Plans</span>
                </a>
            </li>
            <li>
                <a href="LoanType.php">
                    <i class="fas fa-tags"></i>
                    <span>Loan Types</span>
                </a>
            </li>
            <li>
                <a href="payments.php">
                    <i class="fas fa-wallet"></i>
                    <span>Payments</span>
                </a>
            </li>
            <li>
                <a href="CashAdvance.php">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Cash Advance</span>
                </a>
            </li>
            <li>
                <a href="UnpaidAcc.php">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Unpaid Accounts</span>
                </a>
            </li>
            <li>
                <a href="records.php">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <span>Loan Records</span>
                </a>
            </li>
            <li>
                <a href="reports.php">
                    <i class="fas fa-chart-line"></i>
                    <span>Reports</span>
                </a>
            </li>
        </ul>
        
        <!-- User Info Section -->
        <div class="sidebar-user-info">
            <div class="user-profile">
                <div class="user-avatar">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div class="user-details">
                    <h4><?php echo htmlspecialchars($currentUser['full_name']); ?></h4>
                    <p><?php echo htmlspecialchars($currentUser['role']); ?></p>
                </div>
            </div>
            <div class="user-actions">
                <a href="change_password.php" class="logout-btn">
                    <i class="fas fa-key"></i>
                    <span>Change Password</span>
                </a>
                <a href="#" id="logoutBtn" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content">
            <div class="page-header">
                <h1>Dashboard</h1>
                <p>Welcome to Lending Management System</p>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="totalClients">0</h3>
                        <p>Total Clients</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="activeLoans">₱0.00</h3>
                        <p>Active Loans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="paymentsToday">₱0.00</h3>
                        <p>Payments Today</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="overdueLoans">0</h3>
                        <p>Overdue Loans</p>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Charts Section -->
            <div class="dashboard-sections">
                <div class="dashboard-section">
                    <h2>Recent Activities</h2>
                    <div class="activity-container" id="recentActivities">
                        <p class="no-data">No data</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle Sidebar for Mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
        
        // Initialize authentication
        function initializeAuth() {
            const token = localStorage.getItem('admin_token');
            if (token) {
                // Set token for API requests
                window.authToken = token;
            }
        }

        // Logout functionality
        document.getElementById('logoutBtn').addEventListener('click', async function(e) {
            e.preventDefault();
            
            const result = await Swal.fire({
                icon: 'question',
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                showCancelButton: true,
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            });
            
            if (result.isConfirmed) {
                try {
                    const token = localStorage.getItem('admin_token');
                    
                    if (token) {
                        await fetch('api/auth.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Authorization': 'Bearer ' + token
                            },
                            body: JSON.stringify({ action: 'logout' })
                        });
                    }
                    
                    // Clear localStorage
                    localStorage.removeItem('admin_token');
                    localStorage.removeItem('admin_user');
                    
                    // Redirect to login
                    window.location.href = 'login.php';
                } catch (error) {
                    console.error('Logout error:', error);
                    // Still redirect even if API call fails
                    localStorage.removeItem('admin_token');
                    localStorage.removeItem('admin_user');
                    window.location.href = 'login.php';
                }
            }
        });

        // Load Dashboard Statistics
        async function loadDashboardStats() {
            try {
                const response = await fetch('api/dashboard_stats.php');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    // Update stats cards
                    document.getElementById('totalClients').textContent = data.total_clients.toLocaleString();
                    document.getElementById('activeLoans').textContent = '₱' + data.active_loans.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('paymentsToday').textContent = '₱' + data.payments_today.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('overdueLoans').textContent = data.overdue_loans.toLocaleString();
                }
            } catch (error) {
                console.error('Error loading dashboard stats:', error);
            }
        }
        
        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            loadDashboardStats();
        });

        // Refresh stats every 30 seconds
        setInterval(loadDashboardStats, 30000);
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

