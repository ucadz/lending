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
    <title>Loan Records - Lending Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/fontawesome/all.min.css">
    <link rel="stylesheet" href="assets/sweetalert2/sweetalert2.min.css">
    <style>
        .status-badge.overdue {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        
        .btn-warning:hover {
            background: #e0a800;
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
            <li>
                <a href="UnpaidAcc.php">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Unpaid Accounts</span>
                </a>
            </li>
            <li class="active">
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
                    <h1>Loan Records</h1>
                    <p>View all loan records with payment details and remaining balances</p>
                </div>
            </div>

            <!-- Records List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Loan Records</h3>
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
                                <input type="text" id="searchInput" placeholder="Search records...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Loan ID</th>
                                    <th>Borrower Name</th>
                                    <th>Loan Amount</th>
                                    <th>Total Payable</th>
                                    <th>Paid Amount</th>
                                    <th>Remaining Balance</th>
                                    <th>Payment Progress</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="recordsTableBody">
                                <tr class="empty-state">
                                    <td colspan="9">
                                        <i class="fas fa-file-invoice-dollar"></i>
                                        <p>No loan records found.</p>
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

    <!-- Payment Details Modal -->
    <div class="form-container" id="paymentDetailsModal" style="display: none;">
        <div class="form-card" style="max-width: 1200px; width: 95%;">
            <div class="form-header">
                <h2>Payment Details</h2>
                <button class="close-btn" id="closeDetailsModal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div style="padding: 20px;">
                <!-- Loan Summary -->
                <div id="loanSummary" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                </div>

                <!-- Payment Schedule -->
                <h3 style="margin-bottom: 15px;"><i class="fas fa-calendar-alt"></i> Payment Schedule</h3>
                <div style="max-height: 500px; overflow-y: auto;">
                    <table class="schedule-table" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>Due Date</th>
                                <th>Principal</th>
                                <th>Interest</th>
                                <th>Total Amount</th>
                                <th>Balance After</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="paymentScheduleBody">
                        </tbody>
                    </table>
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

        // Toggle Sidebar for Mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const recordsTableBody = document.getElementById('recordsTableBody');
        const searchInput = document.getElementById('searchInput');
        const paymentDetailsModal = document.getElementById('paymentDetailsModal');
        const closeDetailsModal = document.getElementById('closeDetailsModal');

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allRecords = [];
        let filteredRecords = [];

        // Format number with comma separator
        function formatNumber(num) {
            return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Format date as YYYY-MM-DD using LOCAL time (avoid UTC shift)
        function formatLocalDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        // Update overdue interest in database
        async function updateOverdueInterestInDB(loanId) {
            try {
                const response = await fetch('api/update_overdue_interest_db.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        loan_id: loanId
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    console.log(`Updated ${result.affected_payments} overdue payments in database for loan ${loanId}`);
                    return result;
                } else {
                    console.error('Error updating overdue interest in database:', result.error);
                    return null;
                }
            } catch (error) {
                console.error('Error calling overdue interest database API:', error);
                return null;
            }
        }

        // Get payment status based on current date and payment data
        function getPaymentStatus(payment) {
            // If payment_status already exists from database, use it
            if (payment.payment_status) {
                return payment.payment_status;
            }
            
            const today = new Date();
            const paymentDate = new Date(payment.payment_date);
            
            // Check if payment has been made
            if (payment.paid_amount && payment.paid_amount > 0) {
                // Check if it's fully paid (allowing 0.01 variance for rounding)
                const paidAmount = parseFloat(payment.paid_amount);
                const totalPayment = parseFloat(payment.total_payment || 0);
                
                if (paidAmount >= totalPayment - 0.01) {
                    return 'Paid';
                } else {
                    // Partial payment
                    return 'Partial';
                }
            }
            
            // Check if payment is overdue (past due date and not paid)
            if (paymentDate < today) {
                return 'Overdue';
            }
            
            // Default to pending
            return 'Pending';
        }


        // Load all loan records
        async function loadRecords() {
            try {
                // Add cache-busting parameter
                const timestamp = new Date().getTime();
                const response = await fetch(`api/loans.php?t=${timestamp}`);
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    // Process each loan to get payment details
                    allRecords = [];
                    for (const loan of result.data) {
                        const record = await buildRecordData(loan);
                        if (record) {
                            allRecords.push(record);
                        }
                    }
                    displayRecords(allRecords);
                } else {
                    allRecords = [];
                    displayRecords([]);
                }
            } catch (error) {
                console.error('Error loading records:', error);
            }
        }

        // Build record data
        async function buildRecordData(loan) {
            try {
                // Get payment schedule for this loan
                const response = await fetch(`api/loans.php?id=${loan.loan_id}`);
                const result = await response.json();
                
                if (result.success) {
                    const payments = result.data.payments;
                    
                    // Calculate totals from actual paid amounts (no separate penalties)
                    const totalPayable = parseFloat(loan.total_amount);
                    let paidAmount = 0;
                    let totalWithPenalties = 0;
                    
                    // Sum up all paid amounts and calculate total from principal + interest
                    payments.forEach(payment => {
                        if ((payment.payment_status === 'Paid' || payment.payment_status === 'Partial') && payment.paid_amount) {
                            paidAmount += parseFloat(payment.paid_amount);
                        }
                        // Add principal + interest (interest already doubled if overdue)
                        totalWithPenalties += parseFloat(payment.principal_amount) + parseFloat(payment.interest_amount);
                    });
                    const remainingBalance = totalWithPenalties - paidAmount;
                    const paymentProgress = totalPayable > 0 ? ((paidAmount / totalPayable) * 100).toFixed(1) : 0;
                    
                    return {
                        loan_id: loan.loan_id,
                        borrower_name: loan.borrower_name,
                        loan_amount: loan.loan_amount,
                        total_payable: totalWithPenalties,
                        paid_amount: paidAmount,
                        remaining_balance: remainingBalance,
                        payment_progress: paymentProgress,
                        status: loan.status
                    };
                }
            } catch (error) {
                console.error('Error building record data:', error);
                return null;
            }
        }

        // Display records with pagination
        function displayRecords(records) {
            const searchTerm = searchInput.value.toLowerCase();
            filteredRecords = records.filter(record => {
                return record.loan_id.toLowerCase().includes(searchTerm) ||
                       record.borrower_name.toLowerCase().includes(searchTerm) ||
                       record.loan_amount.toString().includes(searchTerm) ||
                       record.status.toLowerCase().includes(searchTerm);
            });
            
            recordsTableBody.innerHTML = '';
            
            if (filteredRecords.length === 0) {
                recordsTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="9">
                            <i class="fas fa-file-invoice-dollar"></i>
                            <p>No loan records found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedRecords = filteredRecords.slice(startIndex, endIndex);
            
            paginatedRecords.forEach(record => {
                const statusClass = record.status.toLowerCase();
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td><strong>${record.loan_id}</strong></td>
                    <td>${record.borrower_name}</td>
                    <td>₱${formatNumber(record.loan_amount)}</td>
                    <td>₱${formatNumber(record.total_payable)}</td>
                    <td>₱${formatNumber(record.paid_amount)}</td>
                    <td><strong style="color: #dc3545;">₱${formatNumber(record.remaining_balance)}</strong></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <div style="flex: 1; background: #e9ecef; border-radius: 10px; height: 20px; overflow: hidden;">
                                <div style="width: ${record.payment_progress}%; background: ${record.payment_progress >= 100 ? '#28a745' : '#007bff'}; height: 100%;"></div>
                            </div>
                            <span style="min-width: 45px;">${record.payment_progress}%</span>
                        </div>
                    </td>
                    <td><span class="status-badge ${statusClass}">${record.status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon btn-view-details" title="View Payment Details" data-loan-id="${record.loan_id}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-pay-now" title="Record Payment" data-loan-id="${record.loan_id}" style="background: #28a745; color: white; margin-left: 5px;">
                                <i class="fas fa-wallet"></i>
                            </button>
                        </div>
                    </td>
                `;
                
                recordsTableBody.appendChild(newRow);
            });
            
            updatePaginationInfo();
        }

        // Initialize pagination
        function initializePagination() {
            document.getElementById('tableFooter').style.display = 'flex';
            
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayRecords(allRecords);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayRecords(allRecords);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredRecords.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayRecords(allRecords);
                }
            });
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredRecords.length / entriesPerPage);
            const startEntry = filteredRecords.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredRecords.length);
            
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredRecords.length} entries`;
            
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
                        displayRecords(allRecords);
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
            } else {
                const pageBtn1 = document.createElement('button');
                pageBtn1.className = 'pagination-number' + (currentPage === 1 ? ' active' : '');
                pageBtn1.textContent = '1';
                pageBtn1.addEventListener('click', function() {
                    currentPage = 1;
                    displayRecords(allRecords);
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
                        displayRecords(allRecords);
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
                    displayRecords(allRecords);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // View payment details
        recordsTableBody.addEventListener('click', async function(e) {
            const viewBtn = e.target.closest('.btn-view-details');
            const payNowBtn = e.target.closest('.btn-pay-now');
            
            // Redirect to payments page with loan ID
            if (payNowBtn) {
                const loanId = payNowBtn.getAttribute('data-loan-id');
                window.location.href = `payments.php?loan_id=${loanId}`;
                return;
            }
            
            if (viewBtn) {
                const loanId = viewBtn.getAttribute('data-loan-id');
                
                try {
                    // First, update overdue interest in database (to trigger immediate doubling)
                    await updateOverdueInterestInDB(loanId);
                    
                    // Then load loan details
                    const timestamp = new Date().getTime();
                    const response = await fetch(`api/loans.php?id=${loanId}&t=${timestamp}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const loan = result.data.loan;
                        const payments = result.data.payments;
                        
                        await showPaymentDetails(loan, payments);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading payment details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading payment details. Please try again.'
                    });
                }
            }
        });

        // Show payment details modal
        async function showPaymentDetails(loan, payments) {
            // Load all payments for this borrower to get cash advance payments
            let allPaymentsData = [];
            try {
                const allPaymentsResponse = await fetch('api/payments.php');
                const allPaymentsResult = await allPaymentsResponse.json();
                if (allPaymentsResult.success) {
                    allPaymentsData = allPaymentsResult.data || [];
                }
            } catch (error) {
                console.error('Error loading all payments:', error);
            }
            
            // Load cash advance data for this loan
            let cashAdvances = [];
            try {
                const cashAdvanceResponse = await fetch(`api/cash_advances.php`);
                const cashAdvanceResult = await cashAdvanceResponse.json();
                if (cashAdvanceResult.success) {
                    // Filter by borrower name
                    cashAdvances = (cashAdvanceResult.data || []).filter(ca => 
                        ca.borrower_name && ca.borrower_name.toLowerCase() === loan.borrower_name.toLowerCase()
                    );
                }
            } catch (error) {
                console.error('Error loading cash advances:', error);
            }
            
            // Calculate cash advance totals and remaining balance
            let totalCashAdvance = 0;
            let isCashAdvancePaid = false;
            let cashAdvanceLabel = 'Cash Advance';
            
            if (cashAdvances.length > 0) {
                // Filter out fully paid cash advances
                const unpaidCashAdvances = cashAdvances.filter(ca => ca.status !== 'Paid');
                
                if (unpaidCashAdvances.length > 0) {
                    unpaidCashAdvances.forEach(ca => {
                        const total = parseFloat(ca.total_amount || 0);
                        
                        // Get payments made for this cash advance from all payments data
                        const cashAdvancePayments = allPaymentsData.filter(p => 
                            p.cash_advance_id && p.cash_advance_id == ca.cash_advance_id
                        );
                        const paidAmount = cashAdvancePayments.reduce((sum, p) => sum + parseFloat(p.amount_paid || 0), 0);
                        const remaining = total - paidAmount;
                        
                        totalCashAdvance += remaining;
                        
                        // If partially paid, show "CA balance" instead of "Cash Advance"
                        if (paidAmount > 0 && remaining > 0) {
                            cashAdvanceLabel = 'CA balance';
                        }
                    });
                } else {
                    // All paid, set flag to hide the box
                    isCashAdvancePaid = true;
                }
            } else {
                isCashAdvancePaid = true;
            }
            
            // Loan Summary
            const totalPayable = parseFloat(loan.total_amount);
            
            // Calculate paid amount and total from actual payments
            let paidAmount = 0;
            let totalWithPenalties = 0;
            let unpaidAdditionalInterest = 0;
            
            payments.forEach(payment => {
                if ((payment.payment_status === 'Paid' || payment.payment_status === 'Partial') && payment.paid_amount) {
                    paidAmount += parseFloat(payment.paid_amount);
                }
                
                // Check if payment is actually overdue (even if database status is outdated)
                // Compare dates as strings for accuracy
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                const todayStr = formatLocalDate(today);
                const paymentDateStr = payment.payment_date.split(' ')[0]; // Get date part only
                const isActuallyOverdue = todayStr > paymentDateStr; // Today > due date = overdue
                const isPaid = (payment.payment_status === 'Paid' || payment.payment_status === 'Partial') && payment.paid_amount;
                
                // Calculate current interest and total
                // If overdue, use doubled interest (original × 2), otherwise use current
                let interestToUse = parseFloat(payment.interest_amount);
                
                // If overdue and not paid, use doubled interest
                if (isActuallyOverdue && !isPaid) {
                    const originalInterest = parseFloat(payment.original_interest_amount || 0);
                    if (originalInterest > 0) {
                        // If not already doubled, use original × 2
                        if (interestToUse < originalInterest * 1.9) {
                            interestToUse = originalInterest * 2;
                        }
                    } else {
                        // Fallback: double current interest
                        interestToUse = interestToUse * 2;
                    }
                }
                
                totalWithPenalties += parseFloat(payment.principal_amount) + interestToUse;
                
                // Calculate additional interest ONLY for unpaid overdue periods
                // If actually overdue and not paid, calculate additional interest
                if ((payment.payment_status === 'Overdue' || isActuallyOverdue) && !isPaid) {
                    const currentInterestAmount = parseFloat(payment.interest_amount);
                    const originalInterest = parseFloat(payment.original_interest_amount || 0);
                    
                    // Calculate additional interest (the penalty portion)
                    // If original_interest_amount is not available, fallback to current/2
                    if (originalInterest > 0) {
                        // If interest hasn't been doubled yet, it will be doubled = original × 2
                        // So additional = (original × 2) - original = original
                        // But if already doubled, additional = current - original
                        if (currentInterestAmount >= originalInterest * 1.9) {
                            // Already doubled
                            const additionalInterest = currentInterestAmount - originalInterest;
                            unpaidAdditionalInterest += additionalInterest;
                        } else {
                            // Not doubled yet, but will be doubled = original amount
                            unpaidAdditionalInterest += originalInterest;
                        }
                    } else {
                        // Fallback: assume current interest will be doubled = current amount
                        unpaidAdditionalInterest += currentInterestAmount;
                    }
                }
            });
            
            const remainingBalance = totalWithPenalties - paidAmount;
            const numberOfPayments = payments.length;
            
            // Get the actual last payment date from payment schedule
            const actualDueDate = payments.length > 0 ? payments[payments.length - 1].payment_date : loan.due_date;
            
            // Determine grid columns based on whether cash advance is shown
            const showCashAdvance = !isCashAdvancePaid && totalCashAdvance > 0;
            const gridColumns = showCashAdvance ? '6' : '5';
            
            document.getElementById('loanSummary').innerHTML = `
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px;">
                    <div>
                        <strong>Loan ID:</strong> ${loan.loan_id}<br>
                        <strong>Borrower:</strong> ${loan.borrower_name}
                    </div>
                    <div>
                        <strong>Loan Amount:</strong> ₱${formatNumber(loan.loan_amount)}<br>
                        <strong>Interest Rate:</strong> ${loan.interest_rate}%
                    </div>
                    <div>
                        <strong>Start Date:</strong> ${loan.start_date}<br>
                        <strong>Due Date:</strong> ${actualDueDate}
                    </div>
                </div>
                <div style="margin-top: 15px; padding-top: 15px; border-top: 2px solid #dee2e6;">
                    <div style="display: grid; grid-template-columns: repeat(${gridColumns}, 1fr); gap: 15px;">
                        <div style="text-align: center; padding: 10px; background: #e7f3ff; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #007bff;">₱${formatNumber(totalPayable)}</div>
                            <div style="font-size: 12px; color: #666;">Original Amount</div>
                        </div>
                        <div style="text-align: center; padding: 10px; background: #f8d7da; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: ${unpaidAdditionalInterest > 0 ? '#dc3545' : '#28a745'};">₱${formatNumber(unpaidAdditionalInterest.toFixed(2))}</div>
                            <div style="font-size: 12px; color: #666;">Unpaid Additional Interest</div>
                        </div>
                        ${showCashAdvance ? `
                        <div style="text-align: center; padding: 10px; background: #fff3cd; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #856404;">₱${formatNumber(totalCashAdvance)}</div>
                            <div style="font-size: 12px; color: #666;">${cashAdvanceLabel}</div>
                        </div>
                        ` : ''}
                        <div style="text-align: center; padding: 10px; background: #e7f3ff; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #007bff;">₱${formatNumber(totalWithPenalties + totalCashAdvance)}</div>
                            <div style="font-size: 12px; color: #666;">Total Payable</div>
                        </div>
                        <div style="text-align: center; padding: 10px; background: #d4edda; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #28a745;">₱${formatNumber(paidAmount)}</div>
                            <div style="font-size: 12px; color: #666;">Paid Amount</div>
                        </div>
                        <div style="text-align: center; padding: 10px; background: #f8d7da; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #dc3545;">₱${formatNumber((totalWithPenalties + totalCashAdvance) - paidAmount)}</div>
                            <div style="font-size: 12px; color: #666;">Remaining Balance</div>
                        </div>
                    </div>
                </div>
            `;
            
            // Payment Schedule
            let scheduleHTML = '';
            payments.forEach(payment => {
                // Always check actual date to ensure accuracy (override database status if outdated)
                // Check if payment is actually overdue based on current date
                const today = new Date();
                today.setHours(0, 0, 0, 0); // Reset time to start of day
                const paymentDate = new Date(payment.payment_date);
                paymentDate.setHours(0, 0, 0, 0); // Reset time to start of day
                
                let paymentStatus = payment.payment_status || getPaymentStatus(payment);
                
                // If payment is not paid and past due date, override to Overdue
                // Compare dates: if today's date > payment date, then overdue
                // Get date strings for comparison (YYYY-MM-DD format)
                const todayStr = formatLocalDate(today);
                const paymentDateStr = payment.payment_date.split(' ')[0]; // Get date part only
                
                // If today's date > payment due date, it's overdue
                const isActuallyOverdue = todayStr > paymentDateStr;
                const isPaid = (payment.paid_amount && parseFloat(payment.paid_amount) > 0) || paymentStatus === 'Paid';
                
                if (isActuallyOverdue && !isPaid) {
                    paymentStatus = 'Overdue';
                }
                
                const statusClass = paymentStatus.toLowerCase();
                const isOverdue = paymentStatus === 'Overdue';
                
                // Show the interest amount - if overdue, use doubled interest
                let displayInterest = parseFloat(payment.interest_amount);
                
                // If overdue and not paid, show doubled interest
                if (isOverdue && !isPaid) {
                    const originalInterest = parseFloat(payment.original_interest_amount || 0);
                    if (originalInterest > 0) {
                        // If not already doubled in database, calculate doubled amount
                        if (displayInterest < originalInterest * 1.9) {
                            displayInterest = originalInterest * 2;
                        }
                    } else {
                        // Fallback: double current interest
                        displayInterest = displayInterest * 2;
                    }
                }
                
                // Apply red styling to entire row if overdue
                const rowStyle = isOverdue ? 'background-color: #fff5f5; color: #dc3545; font-weight: bold;' : '';
                
                // Calculate total amount with doubled interest if overdue
                const totalAmount = parseFloat(payment.principal_amount) + displayInterest;
                
                scheduleHTML += `
                    <tr style="${rowStyle}">
                        <td>${payment.period}</td>
                        <td>${payment.payment_date}</td>
                        <td>₱${formatNumber(payment.principal_amount)}</td>
                        <td style="color: ${isOverdue ? '#dc3545' : '#666'}; font-weight: ${isOverdue ? 'bold' : 'normal'};">₱${formatNumber(displayInterest)}</td>
                        <td><strong>₱${formatNumber(totalAmount)}</strong></td>
                        <td>₱${formatNumber(payment.remaining_balance)}</td>
                        <td><span class="status-badge ${statusClass}">${paymentStatus}</span></td>
                    </tr>
                `;
            });
            
            document.getElementById('paymentScheduleBody').innerHTML = scheduleHTML;
            
            // Show modal
            paymentDetailsModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        closeDetailsModal.addEventListener('click', function() {
            paymentDetailsModal.style.display = 'none';
            document.body.style.overflow = 'auto';
        });

        // Close when clicking outside
        paymentDetailsModal.addEventListener('click', function(e) {
            if (e.target === paymentDetailsModal) {
                paymentDetailsModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayRecords(allRecords);
        });

        // Toggle sidebar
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


        // Load records on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            initializePagination();
            loadRecords();
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

