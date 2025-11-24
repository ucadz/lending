<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unpaid Accounts - Lending Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/fontawesome/all.min.css">
    <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.min.css">
    <style>
        /* Custom Filter Section Styles */
        .filter-section {
            margin: 30px 0;
        }

        .filter-card {
            background: var(--white);
            border-radius: 12px;
            padding: 25px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .filter-card h3 {
            color: var(--text-dark);
            margin-bottom: 20px;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-card h3::before {
            content: '\f0b0';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--primary-color);
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-weight: 500;
            color: var(--text-dark);
            font-size: 14px;
        }

        .filter-group select {
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            background: var(--white);
            color: var(--text-dark);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 12px center;
            background-size: 16px;
            padding-right: 40px;
        }

        .filter-group select:hover {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-group select option {
            padding: 8px 12px;
            background: var(--white);
            color: var(--text-dark);
        }

        .filter-group .btn {
            margin-top: 8px;
        }

        /* Header Actions Styling */
        .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        /* Account Type Badge Styling */
        .account-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .account-type-badge.loan {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
        }

        .account-type-badge.cash_advance {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
        }

        /* Days Overdue Styling */
        .days-overdue {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .days-overdue.normal {
            background: #dcfce7;
            color: #166534;
        }

        .days-overdue.warning {
            background: #fef3c7;
            color: #92400e;
        }

        .days-overdue.critical {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Status Badge Additional Styles */
        .status-badge.overdue {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-badge.partial {
            background: #fef3c7;
            color: #92400e;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .filter-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .header-actions {
                flex-direction: column;
                gap: 8px;
                width: 100%;
            }
            
            .header-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <i class="fas fa-hand-holding-usd"></i>
            <h2>Lending System</h2>
        </div>
        <ul class="nav-menu">
            <li>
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
            <li class="active">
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
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>
            <div class="user-info">
                <span>Admin User</span>
                <i class="fas fa-user-circle"></i>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content">
            <div class="page-header">
                <div>
                    <h1>Unpaid Accounts Management</h1>
                    <p>Track and manage overdue loan payments and cash advances</p>
                </div>
                <div class="header-actions">
                    <button class="btn btn-warning" id="sendReminderBtn">
                        <i class="fas fa-bell"></i> Send Reminders
                    </button>
                    <button class="btn btn-primary" id="generateReportBtn">
                        <i class="fas fa-file-pdf"></i> Generate Report
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="overdueLoans">0</h3>
                        <p>Overdue Loans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="partialPayments">0</h3>
                        <p>Partial Payments</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="unpaidCashAdvances">0</h3>
                        <p>Unpaid Cash Advances</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-peso-sign"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="totalOutstanding">₱0.00</h3>
                        <p>Total Outstanding</p>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-card">
                    <h3>Filter Accounts</h3>
                    <div class="filter-grid">
                        <div class="filter-group">
                            <label for="loanIdFilter">Select Loan ID</label>
                            <select id="loanIdFilter">
                                <option value="">All Loans</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <button class="btn btn-secondary" id="applyFiltersBtn">
                                <i class="fas fa-filter"></i> Apply Filters
                            </button>
                            <button class="btn btn-outline" id="clearFiltersBtn">
                                <i class="fas fa-times"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Unpaid Accounts Table -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <h3>Unpaid Accounts</h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search accounts...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Account Type</th>
                                    <th>Borrower Name</th>
                                    <th>Loan/CA ID</th>
                                    <th>Amount Due</th>
                                    <th>Days Overdue</th>
                                    <th>Last Payment</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="unpaidAccountsTableBody">
                                <tr class="empty-state">
                                    <td colspan="8">
                                        <i class="fas fa-check-circle"></i>
                                        <p>No unpaid accounts found.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const unpaidAccountsTableBody = document.getElementById('unpaidAccountsTableBody');
        const searchInput = document.getElementById('searchInput');
        const applyFiltersBtn = document.getElementById('applyFiltersBtn');
        const clearFiltersBtn = document.getElementById('clearFiltersBtn');
        const sendReminderBtn = document.getElementById('sendReminderBtn');
        const generateReportBtn = document.getElementById('generateReportBtn');
        const loanIdFilter = document.getElementById('loanIdFilter');
        
        let allUnpaidAccounts = [];

        // Format number with comma separator
        function formatNumber(num) {
            return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Load unpaid accounts
        async function loadUnpaidAccounts() {
            try {
                // First test the simple API
                console.log('Testing database connection...');
                const testResponse = await fetch('api/test_unpaid.php');
                const testResult = await testResponse.json();
                console.log('Test API Response:', testResult);
                
                if (!testResult.success) {
                    console.error('Database connection failed:', testResult.error);
                    return;
                }
                
                // Test data creation removed to avoid duplicates
                
                // Now try the main API
                const response = await fetch('api/unpaid_accounts.php');
                const result = await response.json();
                
                console.log('API Response:', result); // Debug logging
                
                if (result.success) {
                    allUnpaidAccounts = result.data || [];
                    console.log('Unpaid Accounts Data:', allUnpaidAccounts); // Debug logging
                    
                    // Clear existing table rows
                    unpaidAccountsTableBody.innerHTML = '';
                    
                    if (allUnpaidAccounts.length > 0) {
                        allUnpaidAccounts.forEach(account => {
                            addAccountToTable(account);
                        });
                        
                        updateStatistics(allUnpaidAccounts);
                        populateLoanFilter();
                    } else {
                        // Show empty state
                        unpaidAccountsTableBody.innerHTML = `
                            <tr class="empty-state">
                                <td colspan="8">
                                    <i class="fas fa-check-circle"></i>
                                    <p>No unpaid accounts found.</p>
                                </td>
                            </tr>
                        `;
                    }
                } else {
                    console.error('API Error:', result.error);
                }
            } catch (error) {
                console.error('Error loading unpaid accounts:', error);
            }
        }

        // Populate loan filter dropdown
        function populateLoanFilter() {
            console.log('Populating loan filter with accounts:', allUnpaidAccounts); // Debug logging
            
            // Get unique Loan IDs that have partial payments or cash advances
            const loanIdsWithOutstanding = new Set();
            
            allUnpaidAccounts.forEach(account => {
                console.log('Processing account:', account); // Debug logging
                
                if (account.account_type === 'loan') {
                    // Add all loan accounts (now grouped, so no duplicates)
                    loanIdsWithOutstanding.add(account.account_id);
                    console.log('Added loan account:', account.account_id);
                } else if (account.account_type === 'cash_advance') {
                    // For cash advances, get the associated loan_id
                    if (account.loan_id) {
                        loanIdsWithOutstanding.add(account.loan_id);
                        console.log('Added loan with cash advance:', account.loan_id);
                    }
                }
            });
            
            console.log('Loan IDs with outstanding:', Array.from(loanIdsWithOutstanding)); // Debug logging
            
            loanIdFilter.innerHTML = '<option value="">All Loans</option>';
            
            loanIdsWithOutstanding.forEach(loanId => {
                const option = document.createElement('option');
                option.value = loanId;
                
                // Find a loan account to get borrower name
                const loanAccount = allUnpaidAccounts.find(acc => 
                    acc.account_type === 'loan' && acc.account_id === loanId
                );
                
                if (loanAccount) {
                    option.textContent = `${loanId} - ${loanAccount.borrower_name}`;
                } else {
                    option.textContent = loanId;
                }
                
                loanIdFilter.appendChild(option);
            });
        }

        // Add account to table
        function addAccountToTable(account) {
            const newRow = document.createElement('tr');
            
            // Calculate days overdue
            const today = new Date();
            const dueDate = new Date(account.due_date);
            const daysOverdue = Math.max(0, Math.floor((today - dueDate) / (1000 * 60 * 60 * 24)));
            
            // Determine status badge class
            let statusClass = 'pending';
            let statusText = account.status;
            
            if (account.account_type === 'loan') {
                if (daysOverdue > 90) statusClass = 'overdue';
                else if (daysOverdue > 30) statusClass = 'warning';
                else if (account.status === 'Partial') statusClass = 'partial';
            } else if (account.account_type === 'cash_advance') {
                if (daysOverdue > 30) statusClass = 'overdue';
                else if (daysOverdue > 7) statusClass = 'warning';
            }
            
            newRow.innerHTML = `
                <td>
                    <span class="account-type-badge ${account.account_type}">
                        <i class="fas fa-${account.account_type === 'loan' ? 'file-invoice-dollar' : 'hand-holding-usd'}"></i>
                        ${account.account_type === 'loan' ? 'Loan' : 'Cash Advance'}
                    </span>
                </td>
                <td><strong>${account.borrower_name}</strong></td>
                <td><strong>${account.account_id}</strong></td>
                <td>₱${formatNumber(account.amount_due)}</td>
                <td>
                    <span class="days-overdue ${daysOverdue > 30 ? 'critical' : daysOverdue > 7 ? 'warning' : 'normal'}">
                        ${daysOverdue} days
                    </span>
                </td>
                <td>${account.last_payment_date || 'N/A'}</td>
                <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View Details" data-account-id="${account.account_id}" data-account-type="${account.account_type}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-pay" title="Record Payment" data-account-id="${account.account_id}" data-account-type="${account.account_type}">
                            <i class="fas fa-money-bill-wave"></i>
                        </button>
                        <button class="btn-icon btn-remind" title="Send Reminder" data-account-id="${account.account_id}" data-borrower="${account.borrower_name}">
                            <i class="fas fa-bell"></i>
                        </button>
                    </div>
                </td>
            `;
            
            unpaidAccountsTableBody.appendChild(newRow);
        }

        // Update statistics
        function updateStatistics(accounts) {
            let overdueLoans = 0;
            let partialPayments = 0;
            let unpaidCashAdvances = 0;
            let totalOutstanding = 0;
            
            const today = new Date();
            
            accounts.forEach(account => {
                const dueDate = new Date(account.due_date);
                const daysOverdue = Math.max(0, Math.floor((today - dueDate) / (1000 * 60 * 60 * 24)));
                
                if (account.account_type === 'loan') {
                    if (daysOverdue > 0) overdueLoans++;
                    if (account.status === 'Partial') partialPayments++;
                } else if (account.account_type === 'cash_advance') {
                    unpaidCashAdvances++;
                }
                
                totalOutstanding += parseFloat(account.amount_due);
            });
            
            document.getElementById('overdueLoans').textContent = overdueLoans;
            document.getElementById('partialPayments').textContent = partialPayments;
            document.getElementById('unpaidCashAdvances').textContent = unpaidCashAdvances;
            document.getElementById('totalOutstanding').textContent = '₱' + formatNumber(totalOutstanding);
        }

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = unpaidAccountsTableBody.querySelectorAll('tr:not(.empty-state)');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Apply filters
        applyFiltersBtn.addEventListener('click', function() {
            const selectedLoanId = loanIdFilter.value;
            
            // Clear existing table rows
            unpaidAccountsTableBody.innerHTML = '';
            
            let filteredAccounts = allUnpaidAccounts;
            
            // Apply loan ID filter
            if (selectedLoanId) {
                filteredAccounts = allUnpaidAccounts.filter(account => {
                    // For loan accounts, match by account_id
                    if (account.account_type === 'loan') {
                        return account.account_id === selectedLoanId;
                    }
                    // For cash advance accounts, match by loan_id
                    else if (account.account_type === 'cash_advance') {
                        return account.loan_id === selectedLoanId;
                    }
                    return false;
                });
            }
            
            if (filteredAccounts.length > 0) {
                filteredAccounts.forEach(account => {
                    addAccountToTable(account);
                });
                updateStatistics(filteredAccounts);
            } else {
                // Show empty state
                unpaidAccountsTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="8">
                            <i class="fas fa-search"></i>
                            <p>No accounts found matching the selected filter.</p>
                        </td>
                    </tr>
                `;
            }
        });

        // Clear filters
        clearFiltersBtn.addEventListener('click', function() {
            loanIdFilter.value = '';
            loadUnpaidAccounts();
        });

        // Send reminders
        sendReminderBtn.addEventListener('click', async function() {
            const remindResult = await Swal.fire({
                icon: 'question',
                title: 'Send Reminders?',
                text: 'Send reminder messages to all borrowers with unpaid accounts?',
                showCancelButton: true,
                confirmButtonText: 'Yes, send them!',
                cancelButtonText: 'Cancel'
            });
            
            if (remindResult.isConfirmed) {
                // TODO: Implement send reminders functionality
                Swal.fire({
                    icon: 'success',
                    title: 'Sent!',
                    text: 'Reminder messages sent successfully!'
                });
            }
        });

        // Generate report
        generateReportBtn.addEventListener('click', function() {
            // TODO: Implement report generation
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon!',
                text: 'Report generation feature coming soon!'
            });
        });

        // Handle action buttons
        unpaidAccountsTableBody.addEventListener('click', async function(e) {
            const viewBtn = e.target.closest('.btn-view');
            const payBtn = e.target.closest('.btn-pay');
            const remindBtn = e.target.closest('.btn-remind');
            
            if (viewBtn) {
                const accountId = viewBtn.getAttribute('data-account-id');
                const accountType = viewBtn.getAttribute('data-account-type');
                
                // TODO: Show account details modal
                Swal.fire({
                    icon: 'info',
                    title: 'Account Details',
                    text: `View details for ${accountType}: ${accountId}`,
                    footer: 'Detailed modal coming soon!'
                });
            }
            
            if (payBtn) {
                const accountId = payBtn.getAttribute('data-account-id');
                const accountType = payBtn.getAttribute('data-account-type');
                
                // Redirect to payments page with pre-filled data
                window.location.href = `payments.php?${accountType}_id=${accountId}`;
            }
            
            if (remindBtn) {
                const accountId = remindBtn.getAttribute('data-account-id');
                const borrower = remindBtn.getAttribute('data-borrower');
                
                const remindResult = await Swal.fire({
                    icon: 'question',
                    title: 'Send Reminder?',
                    text: `Send reminder to ${borrower}?`,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, send it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (remindResult.isConfirmed) {
                    // TODO: Implement send individual reminder
                    Swal.fire({
                        icon: 'success',
                        title: 'Sent!',
                        text: `Reminder sent to ${borrower}!`
                    });
                }
            }
        });

        // Toggle sidebar
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });

        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });


        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadUnpaidAccounts();
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
