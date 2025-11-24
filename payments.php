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
    <title>Payments - Lending Management System</title>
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
            <li class="active">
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
                <div>
                    <h1>Payment Management</h1>
                    <p>Track and manage loan payments</p>
                </div>
                <button class="btn btn-primary" id="recordPaymentBtn">
                    <i class="fas fa-plus"></i> Payment
                </button>
            </div>

            <!-- Payment Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-money-check"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="todayCollection">₱0.00</h3>
                        <p>Today's Collection</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-calendar-week"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="weekCollection">₱0.00</h3>
                        <p>This Week</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="monthCollection">₱0.00</h3>
                        <p>This Month</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="pendingPayments">₱0.00</h3>
                        <p>Pending Payments</p>
                    </div>
                </div>
            </div>

            <!-- Record Payment Form -->
            <div class="form-container" id="paymentForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Record Payment</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addPaymentForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="paymentID">
                                    <i class="fas fa-hashtag"></i> Payment ID
                                </label>
                                <input type="text" id="paymentID" name="paymentID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="loanSelect">
                                    <i class="fas fa-file-invoice-dollar"></i> Select Loan ID
                                </label>
                                <select id="loanSelect" name="loanSelect" required>
                                    <option value="">Select Loan ID</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="borrowerNameDisplay">
                                    <i class="fas fa-user"></i> Borrower Name
                                </label>
                                <input type="text" id="borrowerNameDisplay" name="borrowerNameDisplay" placeholder="Auto-filled" readonly>
                            </div>

                             

                            <div class="form-group">
                                <label for="paymentPeriod">
                                    <i class="fas fa-calendar-check"></i> Payment Period
                                </label>
                                <select id="paymentPeriod" name="paymentPeriod" required>
                                    <option value="">Select Period</option>
                                </select>
                            </div>


                            <div class="form-group">
                                <label for="paymentTypeDisplay">
                                    <i class="fas fa-tags"></i> Payment Type
                                </label>
                                <input type="text" id="paymentTypeDisplay" name="paymentTypeDisplay" placeholder="Auto-filled" readonly style="background-color: #e9ecef; font-weight: bold;">
                            </div>

                           

                            <div class="form-group">
                                <label for="amountDue">
                                    <i class="fas fa-receipt"></i> Amount Due
                                </label>
                                <input type="text" id="amountDue" name="amountDue" placeholder="Auto-filled" readonly>
                            </div>


                            <div class="form-group">
                                <label for="amountPaid">
                                    <i class="fas fa-money-bill-wave"></i> Amount Paid
                                </label>
                                <input type="text" id="amountPaid" name="amountPaid" placeholder="Enter amount" required>
                            </div>

                            <div class="form-group">
                                <label for="paymentDate">
                                    <i class="fas fa-calendar"></i> Payment Date
                                </label>
                                <input type="date" id="paymentDate" name="paymentDate" required>
                            </div>

                            <div class="form-group">
                                <label for="paymentMethod">
                                    <i class="fas fa-credit-card"></i> Payment Method
                                </label>
                                <select id="paymentMethod" name="paymentMethod" required>
                                    <option value="">Select Method</option>
                                    <option value="Cash">Cash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="GCash">GCash</option>
                                    <option value="PayMaya">PayMaya</option>
                                    <option value="Check">Check</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="referenceNumber">
                                    <i class="fas fa-barcode"></i> Reference Number (Optional)
                                </label>
                                <input type="text" id="referenceNumber" name="referenceNumber" placeholder="Enter reference number">
                            </div>

                            <div class="form-group full-width">
                                <label for="notes">
                                    <i class="fas fa-sticky-note"></i> Notes (Optional)
                                </label>
                                <textarea id="notes" name="notes" rows="3" placeholder="Enter any notes"></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Record Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>


            <!-- Payments Table -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Payment History</h3>
                            <div class="entries-info-header">
                                <label for="entriesPerPage">Show</label>
                                <select id="entriesPerPage" class="entries-select">
                                    <option value="10">10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <span>entries</span>
                            </div>
                        </div>
                        <div class="table-header-controls">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" placeholder="Search payments...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Payment ID</th>
                                    <th>Borrower Name</th>
                                    <th>Loan ID</th>
                                    <th>Payment Type</th>
                                    <th>Period</th>
                                    <th>Amount Paid</th>
                                    <th>Payment Date</th>
                                    <th>Method</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="paymentsTableBody">
                                <tr class="empty-state">
                                    <td colspan="9">
                                        <i class="fas fa-wallet"></i>
                                        <p>No payment records found.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer" id="tableFooter" style="display: none;">
                        <div class="entries-display">
                            <span id="entriesDisplay">Showing 0 to 0 of 0 entries</span>
                        </div>
                        <div class="pagination-controls" id="paginationControls">
                            <button class="pagination-btn" id="prevBtn" disabled>
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <div class="pagination-numbers" id="paginationNumbers">
                            </div>
                            <button class="pagination-btn" id="nextBtn">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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

        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const recordPaymentBtn = document.getElementById('recordPaymentBtn');
        const paymentForm = document.getElementById('paymentForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addPaymentForm = document.getElementById('addPaymentForm');
        const paymentsTableBody = document.getElementById('paymentsTableBody');
        const searchInput = document.getElementById('searchInput');
        
        let paymentCounter = 1;
        let activeLoans = [];
        let selectedLoanSchedule = [];

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allPayments = [];
        let filteredPayments = [];

        // Format number with comma separator
        function formatNumber(num) {
            return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Load all payments
        async function loadPayments() {
            try {
                const response = await fetch('api/payments.php');
                const result = await response.json();
                
                if (result.success) {
                    displayPayments(result.data || []);
                    
                    if (result.data && result.data.length > 0) {
                        paymentCounter = result.data.length + 1;
                    }
                    updateStatistics();
                }
            } catch (error) {
                console.error('Error loading payments:', error);
            }
        }

        // Add payment to table
        function addPaymentToTable(payment) {
            const newRow = document.createElement('tr');
            
            // Get payment type from database (Loan or Cash Advance)
            const paymentType = payment.payment_type || 'Loan';
            
            newRow.innerHTML = `
                <td><strong>${payment.payment_id}</strong></td>
                <td>${payment.borrower_name}</td>
                <td>${payment.loan_id}</td>
                <td>${paymentType}</td>
                <td>Period ${payment.payment_period}</td>
                <td>₱${formatNumber(payment.amount_paid)}</td>
                <td>${payment.payment_date}</td>
                <td><span class="status-badge active">${payment.payment_method}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View Details" data-payment-id="${payment.payment_id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Delete" data-payment-id="${payment.payment_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            
            paymentsTableBody.appendChild(newRow);
        }

        // Load active loans for dropdown
        async function loadActiveLoans() {
            try {
                const response = await fetch('api/loans.php');
                const result = await response.json();
                
                if (result.success) {
                    activeLoans = result.data.filter(loan => loan.status === 'Active');
                    populateLoanDropdown();
                }
            } catch (error) {
                console.error('Error loading loans:', error);
            }
        }

        // Populate loan dropdown (simple, without status)
        function populateLoanDropdown() {
            const loanSelect = document.getElementById('loanSelect');
            loanSelect.innerHTML = '<option value="">Select Loan</option>';
            
            activeLoans.forEach(loan => {
                const option = document.createElement('option');
                option.value = loan.loan_id;
                option.textContent = `${loan.loan_id} - ${loan.borrower_name} (₱${formatNumber(loan.total_amount)})`;
                option.dataset.borrower = loan.borrower_name;
                loanSelect.appendChild(option);
            });
        }

        // Load payment schedule for selected loan
        async function loadPaymentSchedule(loanId) {
            try {
                const response = await fetch(`api/loans.php?id=${loanId}`);
                const result = await response.json();
                
                if (result.success) {
                    selectedLoanSchedule = result.data.payments;
                    
                    // Load cash advance data for this loan
                    await loadCashAdvanceInfo(loanId);
                    
                    // Populate dropdown with both loan payments and cash advances
                    populatePeriodDropdown();
                }
            } catch (error) {
                console.error('Error loading payment schedule:', error);
            }
        }

        // Load cash advance information
        async function loadCashAdvanceInfo(loanId) {
            try {
                // Get borrower name from selected loan
                const selectedLoan = activeLoans.find(loan => loan.loan_id === loanId);
                if (!selectedLoan) return;

                // Get all cash advances and filter by borrower name
                const response = await fetch(`api/cash_advances.php`);
                const result = await response.json();
                
                if (result.success && result.data && result.data.length > 0) {
                    // Filter cash advances by borrower name
                    const borrowerCashAdvances = result.data.filter(ca => 
                        ca.borrower_name && ca.borrower_name.toLowerCase() === selectedLoan.borrower_name.toLowerCase()
                    );
                    
                    // Store cash advance data globally for use in period dropdown
                    window.currentCashAdvances = borrowerCashAdvances;
                } else {
                    // Clear global cash advance data
                    window.currentCashAdvances = [];
                }
            } catch (error) {
                console.error('Error loading cash advance info:', error);
                window.currentCashAdvances = [];
            }
        }

        // Get payment status based on current date and payment data
        function getPaymentStatus(payment) {
            const today = new Date();
            const paymentDate = new Date(payment.payment_date);
            
            // Check if payment has been made
            if (payment.paid_amount && payment.paid_amount > 0) {
                // Check if it's fully paid
                if (parseFloat(payment.paid_amount) >= parseFloat(payment.total_payment)) {
                    return 'paid';
                } else {
                    // Partial payment
                    return 'partial';
                }
            }
            
            // Check if payment is overdue (past due date and not paid)
            if (paymentDate < today) {
                return 'overdue';
            }
            
            // Default to pending
            return 'pending';
        }

        // Populate period dropdown with status indicators and cash advance info
        async function populatePeriodDropdown() {
            const periodSelect = document.getElementById('paymentPeriod');
            periodSelect.innerHTML = '<option value="">Select Period</option>';
            
            // Add regular loan payment periods
            selectedLoanSchedule.forEach(payment => {
                const status = getPaymentStatus(payment);
                
                const option = document.createElement('option');
                option.value = payment.period;
                option.dataset.type = 'loan';
                
                // Use adjusted total (principal + current interest) if overdue, otherwise use original total_payment
                const totalPayment = payment.adjusted_total_payment || payment.total_payment;
                
                let optionText = `Period ${payment.period} - ${payment.payment_date} (₱${formatNumber(totalPayment)})`;
                let statusIndicator = '';
                let remainingAmount = parseFloat(totalPayment) - (parseFloat(payment.paid_amount) || 0);
                
                if (status === 'overdue') {
                    optionText += ' - OVERDUE';
                    statusIndicator = '🔴';
                    option.style.color = '#dc3545';
                    option.style.backgroundColor = '#f8d7da';
                    option.style.fontWeight = 'bold';
                } else if (status === 'partial') {
                    optionText += ` - PARTIAL (₱${formatNumber(remainingAmount)} remaining)`;
                    statusIndicator = '🟡';
                    option.style.color = '#856404';
                    option.style.backgroundColor = '#fff3cd';
                    option.style.fontWeight = 'bold';
                } else if (status === 'paid') {
                    optionText += ' - PAID';
                    statusIndicator = '✅';
                    option.style.color = '#155724';
                    option.style.backgroundColor = '#d4edda';
                } else {
                    // pending
                    optionText += ' - PENDING';
                    statusIndicator = '⏳';
                    option.style.color = '#0c5460';
                    option.style.backgroundColor = '#d1ecf1';
                }
                
                option.dataset.amount = remainingAmount;
                option.dataset.totalAmount = totalPayment;
                option.dataset.paidAmount = payment.paid_amount || 0;
                option.textContent = statusIndicator + ' ' + optionText;
                periodSelect.appendChild(option);
            });
            
            // Add cash advance payments
            if (window.currentCashAdvances && window.currentCashAdvances.length > 0) {
                // Load cash advance payments to calculate paid amount
                let allPaymentsData = [];
                try {
                    const caPaymentsResponse = await fetch('api/payments.php');
                    const caPaymentsResult = await caPaymentsResponse.json();
                    allPaymentsData = caPaymentsResult.success ? caPaymentsResult.data : [];
                } catch (error) {
                    console.error('Error loading cash advance payments:', error);
                }
                
                // Add separator
                const separator = document.createElement('option');
                separator.disabled = true;
                separator.textContent = '━━━━ Cash Advances ━━━━';
                separator.style.color = '#6c757d';
                separator.style.fontWeight = 'bold';
                periodSelect.appendChild(separator);
                
                window.currentCashAdvances.forEach(ca => {
                    // Skip fully paid cash advances - don't show them in dropdown
                    if (ca.status === 'Paid') {
                        return;
                    }
                    
                    const option = document.createElement('option');
                    option.value = `ca_${ca.cash_advance_id}`;
                    option.dataset.type = 'cash_advance';
                    option.dataset.cashAdvanceId = ca.cash_advance_id;
                    
                    const amount = parseFloat(ca.amount || 0);
                    const interestRate = parseFloat(ca.interest_rate || 0);
                    const interest = amount * (interestRate / 100);
                    const total = parseFloat(ca.total_amount || (amount + interest));
                    
                    // Calculate paid amount from payment records
                    const caPayments = allPaymentsData.filter(p => 
                        p.cash_advance_id && p.cash_advance_id == ca.cash_advance_id
                    );
                    const paidAmount = caPayments.reduce((sum, p) => sum + parseFloat(p.amount_paid || 0), 0);
                    const remainingAmount = total - paidAmount;
                    
                    const today = new Date();
                    const dueDate = new Date(ca.due_date);
                    const isOverdue = dueDate < today && ca.status !== 'Paid';
                    
                    let optionText = `CA-${ca.cash_advance_id} - ${ca.due_date} (₱${formatNumber(total)})`;
                    let statusIndicator = '';
                    
                    if (ca.status === 'Partial' || paidAmount > 0) {
                        // Partially paid
                        optionText += ` - PARTIAL (₱${formatNumber(remainingAmount)} remaining)`;
                        statusIndicator = '🟡';
                        option.style.color = '#856404';
                        option.style.backgroundColor = '#fff3cd';
                        option.style.fontWeight = 'bold';
                        option.dataset.amount = remainingAmount;
                    } else if (isOverdue) {
                        optionText += ' - OVERDUE';
                        statusIndicator = '🔴';
                        option.style.color = '#dc3545';
                        option.style.backgroundColor = '#f8d7da';
                        option.style.fontWeight = 'bold';
                        option.dataset.amount = total;
                    } else {
                        optionText += ' - PENDING';
                        statusIndicator = '⏳';
                        option.style.color = '#0c5460';
                        option.style.backgroundColor = '#d1ecf1';
                        option.dataset.amount = total;
                    }
                    
                    option.dataset.totalAmount = total;
                    option.dataset.paidAmount = paidAmount;
                    option.textContent = statusIndicator + ' ' + optionText;
                    periodSelect.appendChild(option);
                });
            }
        }

        // Loan selection handler
        document.getElementById('loanSelect').addEventListener('change', async function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                document.getElementById('borrowerNameDisplay').value = selectedOption.dataset.borrower;
                document.getElementById('paymentTypeDisplay').value = '';
                await loadPaymentSchedule(selectedOption.value);
            } else {
                document.getElementById('borrowerNameDisplay').value = '';
                document.getElementById('paymentTypeDisplay').value = '';
                document.getElementById('paymentPeriod').innerHTML = '<option value="">Select Period</option>';
                document.getElementById('amountDue').value = '';
                window.currentCashAdvances = [];
            }
        });

        // Period selection handler
        document.getElementById('paymentPeriod').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const amount = selectedOption.dataset.amount;
                const paidAmount = selectedOption.dataset.paidAmount || 0;
                const totalAmount = selectedOption.dataset.totalAmount;
                const type = selectedOption.dataset.type;
                
                // Set amount due to remaining amount
                document.getElementById('amountDue').value = '₱' + formatNumber(amount);
                
                // Auto-fill the amount paid with the remaining amount
                document.getElementById('amountPaid').value = formatNumber(amount);
                
                // Display payment type
                const paymentTypeDisplay = document.getElementById('paymentTypeDisplay');
                if (type === 'cash_advance') {
                    paymentTypeDisplay.value = 'Cash Advance Payment';
                    paymentTypeDisplay.style.color = '#856404';
                    paymentTypeDisplay.style.backgroundColor = '#fff3cd';
                } else {
                    paymentTypeDisplay.value = 'Loan Payment';
                    paymentTypeDisplay.style.color = '#155724';
                    paymentTypeDisplay.style.backgroundColor = '#d4edda';
                }
                
                // Show status message
                if (type === 'cash_advance') {
                    if (selectedOption.textContent.includes('OVERDUE')) {
                        console.log('Selected overdue cash advance:', selectedOption.textContent);
                    } else if (selectedOption.textContent.includes('PAID')) {
                        console.log('Selected paid cash advance (additional payment):', selectedOption.textContent);
                    } else {
                        console.log('Selected pending cash advance:', selectedOption.textContent);
                    }
                } else {
                    if (selectedOption.textContent.includes('OVERDUE')) {
                        console.log('Selected overdue period:', selectedOption.textContent);
                    } else if (selectedOption.textContent.includes('PARTIAL')) {
                        console.log('Selected partial payment period:', selectedOption.textContent);
                    } else if (selectedOption.textContent.includes('PAID')) {
                        console.log('Selected paid period (additional payment):', selectedOption.textContent);
                    } else {
                        console.log('Selected pending period:', selectedOption.textContent);
                    }
                }
            } else {
                document.getElementById('amountDue').value = '';
                document.getElementById('amountPaid').value = '';
                document.getElementById('paymentTypeDisplay').value = '';
            }
        });

        // Show payment form
        recordPaymentBtn.addEventListener('click', async function() {
            await loadActiveLoans();
            generatePaymentID();
            
            // Set default date to today
            const today = new Date();
            document.getElementById('paymentDate').value = today.toISOString().split('T')[0];
            
            paymentForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });

        // Generate Payment ID
        function generatePaymentID() {
            const paymentID = 'PAY-' + String(Date.now()).slice(-8);
            document.getElementById('paymentID').value = paymentID;
        }

        // Close form
        function closeForm() {
            paymentForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addPaymentForm.reset();
            document.getElementById('paymentTypeDisplay').value = '';
        }

        // Format number input with commas and auto-add decimal places
        function formatNumberInput(value) {
            // Remove all non-numeric characters except decimal point
            const numericValue = value.replace(/[^\d.]/g, '');
            
            // Split by decimal point
            const parts = numericValue.split('.');
            const integerPart = parts[0];
            let decimalPart = parts[1] || '';
            
            // Limit decimal places to 2
            if (decimalPart.length > 2) {
                decimalPart = decimalPart.substring(0, 2);
            }
            
            // Add commas to integer part
            const formattedInteger = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            
            // Combine parts
            if (decimalPart) {
                return formattedInteger + '.' + decimalPart;
            } else if (numericValue.includes('.')) {
                return formattedInteger + '.';
            } else {
                // Auto-add .00 if no decimal point and has value
                if (integerPart && integerPart !== '0') {
                    return formattedInteger + '.00';
                } else {
                    return formattedInteger;
                }
            }
        }

        // Add auto-formatting to amount paid field
        document.getElementById('amountPaid').addEventListener('input', function(e) {
            const input = e.target;
            const cursorPosition = input.selectionStart;
            const oldValue = input.value;
            const newValue = formatNumberInput(oldValue);
            
            // Only update if value changed
            if (oldValue !== newValue) {
                input.value = newValue;
                
                // Reset cursor position (adjust for added commas)
                const addedCommas = (newValue.match(/,/g) || []).length - (oldValue.match(/,/g) || []).length;
                input.setSelectionRange(cursorPosition + addedCommas, cursorPosition + addedCommas);
            }
        });

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        paymentForm.addEventListener('click', function(e) {
            if (e.target === paymentForm) {
                closeForm();
            }
        });

        // Handle form submission
        addPaymentForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const selectedPeriod = document.getElementById('paymentPeriod');
            const selectedOption = selectedPeriod.options[selectedPeriod.selectedIndex];
            const isCashAdvance = selectedOption.dataset.type === 'cash_advance';

            const paymentData = {
                payment_id: document.getElementById('paymentID').value,
                loan_id: document.getElementById('loanSelect').value,
                borrower_name: document.getElementById('borrowerNameDisplay').value,
                payment_period: document.getElementById('paymentPeriod').value,
                amount_paid: parseFloat(document.getElementById('amountPaid').value.replace(/,/g, '')),
                payment_date: document.getElementById('paymentDate').value,
                payment_method: document.getElementById('paymentMethod').value,
                reference_number: document.getElementById('referenceNumber').value,
                notes: document.getElementById('notes').value,
                is_cash_advance: isCashAdvance,
                cash_advance_id: isCashAdvance ? selectedOption.dataset.cashAdvanceId : null
            };

            try {
                const response = await fetch('api/payments.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(paymentData)
                });

                const result = await response.json();

                if (result.success) {
                    closeForm();
                    
                    loadPayments();
                    updateStatistics();
                    
                    // Show appropriate message based on payment status
                    let message = 'Payment recorded successfully!\n\n';
                    if (result.status === 'Paid') {
                        message += '✅ Period ' + paymentData.payment_period + ' is now FULLY PAID!';
                    } else if (result.status === 'Partial') {
                        message += '⚠️ Partial payment recorded.\n';
                        message += 'Total Paid: ₱' + formatNumber(result.total_paid) + '\n';
                        message += 'Remaining: ₱' + formatNumber(result.remaining);
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Recorded!',
                        text: message,
                        width: 400
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error recording payment: ' + result.error
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error recording payment. Please try again.'
                });
            }
        });

        // Handle action buttons
        paymentsTableBody.addEventListener('click', async function(e) {
            const deleteBtn = e.target.closest('.btn-delete');
            const viewBtn = e.target.closest('.btn-view');
            
            if (deleteBtn) {
                const paymentId = deleteBtn.getAttribute('data-payment-id');
                
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete Payment?',
                    text: 'Are you sure you want to delete this payment?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    try {
                        const response = await fetch(`api/payments.php?id=${paymentId}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            e.target.closest('tr').remove();
                            updateStatistics();
                            
                            if (paymentsTableBody.children.length === 0) {
                                paymentsTableBody.innerHTML = `
                                    <tr class="empty-state">
                                        <td colspan="9">
                                            <i class="fas fa-wallet"></i>
                                            <p>No payment records found.</p>
                                        </td>
                                    </tr>
                                `;
                            }
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Payment deleted successfully!'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting payment: ' + result.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting payment. Please try again.'
                        });
                    }
                }
            }
            
            if (viewBtn) {
                const paymentId = viewBtn.getAttribute('data-payment-id');
                try {
                    const response = await fetch(`api/payments.php?id=${paymentId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const payment = result.data;
                        
                        // Create simple modal
                        const paymentType = payment.payment_type || 'Loan';
                        const modalHTML = `
                            <div class="modal-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 2000;">
                                <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; width: 90%; max-height: 80%; overflow-y: auto;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                        <h2 style="margin: 0; color: #333;">Payment Details</h2>
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                                    </div>
                                    <div style="display: grid; gap: 15px;">
                                        <div><strong>Payment ID:</strong> ${payment.payment_id}</div>
                                        <div><strong>Borrower Name:</strong> ${payment.borrower_name}</div>
                                        <div><strong>Loan ID:</strong> ${payment.loan_id}</div>
                                        <div><strong>Payment Type:</strong> ${paymentType}</div>
                                        <div><strong>Period:</strong> ${payment.payment_period}</div>
                                        <div><strong>Amount Paid:</strong> ₱${formatNumber(payment.amount_paid)}</div>
                                        <div><strong>Payment Date:</strong> ${payment.payment_date}</div>
                                        <div><strong>Payment Method:</strong> ${payment.payment_method}</div>
                                        ${payment.reference_number ? `<div><strong>Reference Number:</strong> ${payment.reference_number}</div>` : ''}
                                        ${payment.notes ? `<div><strong>Notes:</strong> ${payment.notes}</div>` : ''}
                                    </div>
                                    <div style="margin-top: 20px; text-align: right;">
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Close</button>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        const modalDiv = document.createElement('div');
                        modalDiv.innerHTML = modalHTML;
                        document.body.appendChild(modalDiv.firstElementChild);
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading payment details.'
                    });
                }
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayPayments(allPayments);
        });

        // Update statistics
        function updateStatistics() {
            let todayTotal = 0;
            let weekTotal = 0;
            let monthTotal = 0;
            
            const today = new Date().toISOString().split('T')[0];
            const weekAgo = new Date();
            weekAgo.setDate(weekAgo.getDate() - 7);
            const monthAgo = new Date();
            monthAgo.setMonth(monthAgo.getMonth() - 1);
            
            allPayments.forEach(payment => {
                const dateCell = payment.payment_date;
                const amount = parseFloat(payment.amount_paid);
                
                if (dateCell === today) {
                    todayTotal += amount;
                }
                if (new Date(dateCell) >= weekAgo) {
                    weekTotal += amount;
                }
                if (new Date(dateCell) >= monthAgo) {
                    monthTotal += amount;
                }
            });
            
            document.getElementById('todayCollection').textContent = '₱' + formatNumber(todayTotal);
            document.getElementById('weekCollection').textContent = '₱' + formatNumber(weekTotal);
            document.getElementById('monthCollection').textContent = '₱' + formatNumber(monthTotal);
        }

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


        // Initialize pagination
        function initializePagination() {
            document.getElementById('tableFooter').style.display = 'flex';
            
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayPayments(allPayments);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayPayments(allPayments);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredPayments.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayPayments(allPayments);
                }
            });
        }

        // Display payments with pagination
        function displayPayments(payments) {
            allPayments = payments;
            
            const searchTerm = searchInput.value.toLowerCase();
            filteredPayments = payments.filter(payment => {
                return payment.payment_id.toLowerCase().includes(searchTerm) ||
                       payment.borrower_name.toLowerCase().includes(searchTerm) ||
                       payment.loan_id.toLowerCase().includes(searchTerm) ||
                       payment.payment_period.toLowerCase().includes(searchTerm) ||
                       payment.payment_method.toLowerCase().includes(searchTerm);
            });
            
            paymentsTableBody.innerHTML = '';
            
            if (filteredPayments.length === 0) {
                paymentsTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="9">
                            <i class="fas fa-wallet"></i>
                            <p>No payment records found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedPayments = filteredPayments.slice(startIndex, endIndex);
            
            paginatedPayments.forEach(payment => {
                addPaymentToTable(payment);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredPayments.length / entriesPerPage);
            const startEntry = filteredPayments.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredPayments.length);
            
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredPayments.length} entries`;
            
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages || totalPages === 0;
            
            const paginationNumbers = document.getElementById('paginationNumbers');
            paginationNumbers.innerHTML = '';
            
            if (totalPages <= 7) {
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = 'pagination-number';
                    pageBtn.textContent = i;
                    if (i === currentPage) pageBtn.classList.add('active');
                    pageBtn.addEventListener('click', function() {
                        currentPage = i;
                        displayPayments(allPayments);
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
            } else {
                const pageBtn1 = document.createElement('button');
                pageBtn1.className = 'pagination-number' + (currentPage === 1 ? ' active' : '');
                pageBtn1.textContent = '1';
                pageBtn1.addEventListener('click', function() {
                    currentPage = 1;
                    displayPayments(allPayments);
                });
                paginationNumbers.appendChild(pageBtn1);
                
                if (currentPage > 3) {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'pagination-ellipsis';
                    ellipsis.textContent = '...';
                    paginationNumbers.appendChild(ellipsis);
                }
                
                const startPage = Math.max(2, currentPage - 1);
                const endPage = Math.min(totalPages - 1, currentPage + 1);
                
                for (let i = startPage; i <= endPage; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = 'pagination-number';
                    pageBtn.textContent = i;
                    if (i === currentPage) pageBtn.classList.add('active');
                    pageBtn.addEventListener('click', function() {
                        currentPage = i;
                        displayPayments(allPayments);
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
                
                if (currentPage < totalPages - 2) {
                    const ellipsis = document.createElement('span');
                    ellipsis.className = 'pagination-ellipsis';
                    ellipsis.textContent = '...';
                    paginationNumbers.appendChild(ellipsis);
                }
                
                const pageBtnLast = document.createElement('button');
                pageBtnLast.className = 'pagination-number' + (currentPage === totalPages ? ' active' : '');
                pageBtnLast.textContent = totalPages;
                pageBtnLast.addEventListener('click', function() {
                    currentPage = totalPages;
                    displayPayments(allPayments);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Load data on page load
        document.addEventListener('DOMContentLoaded', async function() {
            initializeAuth();
            initializePagination();
            loadPayments();
            
            // Check if loan_id is in URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const loanIdFromUrl = urlParams.get('loan_id');
            
            if (loanIdFromUrl) {
                // Auto-open payment form and select the loan
                await loadActiveLoans();
                generatePaymentID();
                
                // Set default date to today
                const today = new Date();
                document.getElementById('paymentDate').value = today.toISOString().split('T')[0];
                
                // Select the loan from URL parameter
                const loanSelect = document.getElementById('loanSelect');
                loanSelect.value = loanIdFromUrl;
                
                // Trigger change event to load payment schedule
                const changeEvent = new Event('change');
                loanSelect.dispatchEvent(changeEvent);
                
                // Open the form
                paymentForm.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            }
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
