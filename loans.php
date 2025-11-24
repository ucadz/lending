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
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Loans - Lending Management System</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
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
            <li class="active">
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
                <div>
                    <h1>Loan Management</h1>
                    <p>Manage loan applications and payment schedules</p>
                </div>
                <button class="btn btn-primary" id="addLoanBtn">
                    <i class="fas fa-plus"></i> Add New Loan
                </button>
            </div>

            <!-- Loan Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="totalLoans">0</h3>
                        <p>Total Loans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="activeLoans">₱0.00</h3>
                        <p>Active Loans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="pendingLoans">₱0.00</h3>
                        <p>Pending Loans</p>
                    </div>
                </div>
            </div>

            <!-- Add Loan Form -->
            <div class="form-container" id="loanForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Add New Loan</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addLoanForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="loanID">
                                    <i class="fas fa-hashtag"></i> Loan ID
                                </label>
                                <input type="text" id="loanID" name="loanID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="borrowerName">
                                    <i class="fas fa-user"></i> Borrower Name
                                </label>
                                <select id="borrowerName" name="borrowerName" required>
                                    <option value="">Select Borrower</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="loanType">
                                    <i class="fas fa-list"></i> Loan Type
                                </label>
                                <select id="loanType" name="loanType" required>
                                    <option value="">Select Loan Type</option>
                                </select>
                            </div>


                            <div class="form-group">
                                <label for="loanAmount">
                                    <i class="fas fa-money-bill"></i> Loan Amount
                                </label>
                                <input type="text" id="loanAmount" name="loanAmount" placeholder="Enter amount" required>
                            </div>

                            
                            <div class="form-group">
                                <label for="paymentTerms">
                                    <i class="fas fa-calendar-alt"></i> Payment Terms (Months)
                                </label>
                                <select id="paymentTerms" name="paymentTerms" required>
                                    <option value="">Select Terms</option>
                                </select>
                            </div>



                            <div class="form-group">
                                <label for="interestRate">
                                    <i class="fas fa-percent"></i> Interest Rate (%)
                                </label>
                                <select id="interestRate" name="interestRate" required>
                                    <option value="">Select Interest Rate</option>
                                </select>
                            </div>

                           


                            <div class="form-group">
                                <label for="startDate">
                                    <i class="fas fa-calendar-check"></i> Start Date
                                </label>
                                <input type="date" id="startDate" name="startDate" required>
                            </div>

                            <div class="form-group">
                                <label for="dueDate">
                                    <i class="fas fa-calendar-times"></i> Due Date
                                </label>
                                <input type="date" id="dueDate" name="dueDate" readonly>
                            </div>

                            <div class="form-group">
                                <label for="monthlyPayment">
                                    <i class="fas fa-calculator"></i> Monthly Payment
                                </label>
                                <input type="text" id="monthlyPayment" name="monthlyPayment" placeholder="Auto-calculated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="totalAmount">
                                    <i class="fas fa-coins"></i> Total Amount (with Interest)
                                </label>
                                <input type="text" id="totalAmount" name="totalAmount" placeholder="Auto-calculated" readonly>
                            </div>
 <!-- Payment Schedule for Quincena -->
                            <div class="form-group full-width" id="paymentScheduleContainer" style="display: none;">
                                <label>
                                    <i class="fas fa-calendar-alt"></i> Payment Schedule
                                </label>
                                <div class="payment-schedule" id="paymentSchedule">
                                    <!-- Payment schedule will be populated here -->
                            </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Loan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Loans List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Loan List</h3>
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
                                <input type="text" id="searchInput" placeholder="Search loans...">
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
                                    <th>Interest Rate</th>
                                    <th>Payment Terms</th>
                                    <th>Total Amount</th>
                                    <th>Start Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="loanTableBody">
                                <tr class="empty-state">
                                    <td colspan="10">
                                        <i class="fas fa-money-bill-wave"></i>
                                        <p>No loans added yet. Click "Add New Loan" to get started.</p>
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

        // Toggle Sidebar for Mobile
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const addLoanBtn = document.getElementById('addLoanBtn');
        const loanForm = document.getElementById('loanForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addLoanForm = document.getElementById('addLoanForm');
        const loanTableBody = document.getElementById('loanTableBody');
        const searchInput = document.getElementById('searchInput');

        // Form inputs
        const loanAmountInput = document.getElementById('loanAmount');
        const interestRateInput = document.getElementById('interestRate');
        const paymentTermsInput = document.getElementById('paymentTerms');
        const startDateInput = document.getElementById('startDate');
        const dueDateInput = document.getElementById('dueDate');
        const monthlyPaymentInput = document.getElementById('monthlyPayment');
        const totalAmountInput = document.getElementById('totalAmount');

        let loanCounter = 1;
        let loanPlans = [];
        let currentPaymentSchedule = []; // Store current payment schedule
        let borrowers = []; // Store borrowers data
        let isEditMode = false; // Track if we're editing
        let editingLoanId = null; // Store loan ID being edited

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allLoans = [];
        let filteredLoans = [];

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

        // Helper function to calculate quincena payment dates consistently
        function calculateQuincenaPaymentDate(startDate, paymentIndex) {
            const startDay = startDate.getDate();
            let paymentMonth = startDate.getMonth();
            let paymentYear = startDate.getFullYear();
            let paymentDay;
            
            // Determine if we start with 15th or 30th based on start date
            let targetDay;
            if (startDay <= 15) {
                targetDay = 30;
            } else {
                targetDay = 15;
                paymentMonth++;
                if (paymentMonth > 11) {
                    paymentMonth = 0;
                    paymentYear++;
                }
            }
            
            paymentDay = targetDay;
            
            // Calculate the payment date for the given index
            for (let i = 0; i <= paymentIndex; i++) {
                if (i === 0) {
                    paymentDay = targetDay;
                } else {
                    if (paymentDay === 15) {
                        paymentDay = 30;
                    } else {
                        paymentDay = 15;
                        paymentMonth++;
                        if (paymentMonth > 11) {
                            paymentMonth = 0;
                            paymentYear++;
                        }
                    }
                }
            }
            
            return new Date(paymentYear, paymentMonth, paymentDay);
        }

        // Load loan plans from database
        async function loadLoanPlans() {
            try {
                console.log('Loading loan plans...');
                const response = await fetch('api/loan_plans.php');
                const result = await response.json();
                
                console.log('API Response:', result);
                
                if (result.success) {
                    loanPlans = result.data;
                    console.log('Loan plans loaded:', loanPlans);
                    console.log('Interest rates found:', loanPlans.map(plan => plan.interest_rate));
                    populateDropdowns();
                } else {
                    console.error('Error loading loan plans:', result.error);
                    // Show error to user
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading loan plans: ' + result.error
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error loading loan plans. Please check your connection.'
                });
            }
        }

        // Populate dropdowns with loan plan data
        function populateDropdowns() {
            const loanTypeSelect = document.getElementById('loanType');
            const paymentTermsSelect = document.getElementById('paymentTerms');
            const interestRateSelect = document.getElementById('interestRate');
            
            // Clear existing options except the first one
            loanTypeSelect.innerHTML = '<option value="">Select Loan Type</option>';
            paymentTermsSelect.innerHTML = '<option value="">Select Terms</option>';
            interestRateSelect.innerHTML = '<option value="">Select Interest Rate</option>';
            
            // Get unique payment frequencies
            const frequencies = [...new Set(loanPlans.map(plan => plan.payment_frequency))];
            frequencies.forEach(frequency => {
                const option = document.createElement('option');
                option.value = frequency;
                option.textContent = frequency === 'quincena' ? 'Quincena' : 'Monthly';
                loanTypeSelect.appendChild(option);
            });
            
            // Get unique months
            const months = [...new Set(loanPlans.map(plan => plan.months))];
            months.forEach(month => {
                const option = document.createElement('option');
                option.value = month;
                option.textContent = `${month} Months`;
                paymentTermsSelect.appendChild(option);
            });
            
            // Get unique interest rates
            const interestRates = [...new Set(loanPlans.map(plan => plan.interest_rate))];
            interestRates.sort((a, b) => a - b); // Sort ascending
            console.log('Raw interest rates from database:', interestRates);
            
            interestRates.forEach(rate => {
                if (rate && rate > 0) { // Only process valid rates
                    const option = document.createElement('option');
                    option.value = rate;
                    // Display as percentage: 0.05 -> 0.05%
                    option.textContent = `${rate}%`;
                    interestRateSelect.appendChild(option);
                    console.log(`Added rate: ${rate}%`);
                }
            });
            
            console.log('Dropdowns populated. Available plans:', loanPlans);
        }

        // Auto-populate interest rate based on selections
        function autoPopulateInterestRate() {
            const selectedLoanType = document.getElementById('loanType').value;
            const selectedPaymentTerms = document.getElementById('paymentTerms').value;
            const interestRateSelect = document.getElementById('interestRate');
            
            console.log('Selected Loan Type:', selectedLoanType);
            console.log('Selected Payment Terms:', selectedPaymentTerms);
            console.log('Available Loan Plans:', loanPlans);
            
            // Clear current interest rate options
            interestRateSelect.innerHTML = '<option value="">Select Interest Rate</option>';
            
            if (selectedLoanType && selectedPaymentTerms) {
                // Find matching loan plans
                const matchingPlans = loanPlans.filter(plan => 
                    plan.payment_frequency === selectedLoanType && 
                    plan.months == selectedPaymentTerms
                );
                
                console.log('Matching Plans:', matchingPlans);
                
                if (matchingPlans.length > 0) {
                    // Get unique interest rates from matching plans
                    const interestRates = [...new Set(matchingPlans.map(plan => plan.interest_rate))];
                    interestRates.sort((a, b) => a - b); // Sort ascending
                    
                    // Populate interest rate dropdown
                    interestRates.forEach(rate => {
                        if (rate && rate > 0) { // Only process valid rates
                            const option = document.createElement('option');
                            option.value = rate;
                            // Display as percentage: 0.05 -> 0.05%
                            option.textContent = `${rate}%`;
                            interestRateSelect.appendChild(option);
                        }
                    });
                    
                    // Auto-select first option if only one available
                    if (interestRates.length === 1) {
                        interestRateSelect.value = interestRates[0];
                    calculateLoan(); // Recalculate loan details
                    }
                } else {
                    console.log('No matching plans found');
                }
            } else {
                // Show all available interest rates if no specific selection
                const interestRates = [...new Set(loanPlans.map(plan => plan.interest_rate))];
                interestRates.sort((a, b) => a - b);
                interestRates.forEach(rate => {
                    if (rate && rate > 0) { // Only process valid rates
                        const option = document.createElement('option');
                        option.value = rate;
                        // Display as percentage: 0.05 -> 0.05%
                        option.textContent = `${rate}%`;
                        interestRateSelect.appendChild(option);
                    }
                });
            }
        }

        // Load loan plans on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            initializePagination();
            loadLoanPlans();
            loadLoans(); // Load existing loans
            loadBorrowers(); // Load borrowers for dropdown
            loadLoansStats(); // Load loans statistics
            
            // Auto-refresh statistics every 30 seconds
            setInterval(loadLoansStats, 30000);
        });

        // Initialize pagination
        function initializePagination() {
            // Show table footer
            document.getElementById('tableFooter').style.display = 'flex';
            
            // Event listeners for pagination
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayLoans(allLoans);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayLoans(allLoans);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredLoans.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayLoans(allLoans);
                }
            });
        }

        // Display loans with pagination
        function displayLoans(loans) {
            allLoans = loans;
            
            // Apply search filter
            const searchTerm = searchInput.value.toLowerCase();
            filteredLoans = loans.filter(loan => {
                return loan.loan_id.toLowerCase().includes(searchTerm) ||
                       loan.borrower_name.toLowerCase().includes(searchTerm) ||
                       loan.loan_amount.toString().includes(searchTerm) ||
                       loan.interest_rate.toString().includes(searchTerm) ||
                       loan.status.toLowerCase().includes(searchTerm);
            });
            
            loanTableBody.innerHTML = '';
            
            if (filteredLoans.length === 0) {
                loanTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="10">
                            <i class="fas fa-money-bill-wave"></i>
                            <p>No loans found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedLoans = filteredLoans.slice(startIndex, endIndex);
            
            paginatedLoans.forEach(loan => {
                addLoanToTable(loan);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredLoans.length / entriesPerPage);
            const startEntry = filteredLoans.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredLoans.length);
            
            // Update entries display
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredLoans.length} entries`;
            
            // Update pagination buttons
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages || totalPages === 0;
            
            // Generate page numbers
            const paginationNumbers = document.getElementById('paginationNumbers');
            paginationNumbers.innerHTML = '';
            
            if (totalPages <= 7) {
                // Show all page numbers
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement('button');
                    pageBtn.className = 'pagination-number';
                    pageBtn.textContent = i;
                    if (i === currentPage) pageBtn.classList.add('active');
                    pageBtn.addEventListener('click', function() {
                        currentPage = i;
                        displayLoans(allLoans);
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
            } else {
                // Show first, last, and pages around current
                const pageBtn1 = document.createElement('button');
                pageBtn1.className = 'pagination-number' + (currentPage === 1 ? ' active' : '');
                pageBtn1.textContent = '1';
                pageBtn1.addEventListener('click', function() {
                    currentPage = 1;
                    displayLoans(allLoans);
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
                        displayLoans(allLoans);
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
                    displayLoans(allLoans);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Load borrowers from database
        async function loadBorrowers() {
            try {
                const response = await fetch('api/borrowers.php');
                const result = await response.json();
                
                if (result.success) {
                    borrowers = result.data;
                    populateBorrowerDropdown();
                }
            } catch (error) {
                console.error('Error loading borrowers:', error);
            }
        }

        // Populate borrower dropdown
        function populateBorrowerDropdown() {
            const borrowerSelect = document.getElementById('borrowerName');
            borrowerSelect.innerHTML = '<option value="">Select Borrower</option>';
            
            borrowers.forEach(borrower => {
                const option = document.createElement('option');
                const fullName = `${borrower.first_name} ${borrower.middle_name ? borrower.middle_name + ' ' : ''}${borrower.last_name}`;
                option.value = fullName;
                option.textContent = `${borrower.borrower_id} - ${fullName}`;
                borrowerSelect.appendChild(option);
            });
        }

        // Load all loans from database
        async function loadLoans() {
            try {
                // Add cache-busting parameter to prevent browser caching
                const timestamp = new Date().getTime();
                const response = await fetch(`api/loans.php?t=${timestamp}`);
                const result = await response.json();
                
                if (result.success) {
                    displayLoans(result.data || []);
                    
                    if (result.data && result.data.length > 0) {
                        // Update loan counter based on database
                        const lastLoanId = result.data[0].loan_id;
                        const lastNumber = parseInt(lastLoanId.split('-')[1]);
                        loanCounter = lastNumber + 1;
                    }
                    
                    updateStatistics();
                }
            } catch (error) {
                console.error('Error loading loans:', error);
            }
        }

        // Add loan to table
        function addLoanToTable(loan) {
            const newRow = document.createElement('tr');
            const loanTypeDisplay = loan.loan_type === 'quincena' ? 'Quincena' : 'Monthly';
            const displayInterestRate = (parseFloat(loan.interest_rate) * 100).toFixed(2);
            
            // Calculate payment terms display
            let paymentTermsDisplay = '';
            if (loan.loan_type === 'quincena') {
                const numberOfGives = loan.payment_terms * 2; // 4 months = 8 gives
                paymentTermsDisplay = `${numberOfGives} gives (${loan.payment_terms} months)`;
            } else {
                paymentTermsDisplay = `${loan.payment_terms} months`;
            }
            
            // Approve button - only show for Pending loans
            let approveButton = '';
            if (loan.status.toLowerCase() === 'pending') {
                approveButton = `
                    <button class="btn-icon btn-approve" title="Approve Loan" data-loan-id="${loan.loan_id}" style="background: #28a745;">
                        <i class="fas fa-check"></i>
                    </button>
                `;
            }
            
            newRow.innerHTML = `
                <td><strong>${loan.loan_id}</strong></td>
                <td>${loan.borrower_name}</td>
                <td>₱${formatNumber(loan.loan_amount)}</td>
                <td>${displayInterestRate}%</td>
                <td>${paymentTermsDisplay}</td>
                <td>₱${formatNumber(loan.total_amount)}</td>
                <td>${loan.start_date}</td>
                <td>${loan.due_date}</td>
                <td><span class="status-badge ${loan.status.toLowerCase()}">${loan.status}</span></td>
                <td>
                    <div class="action-buttons">
                        ${approveButton}
                        <button class="btn-icon btn-view" title="View Details" data-loan-id="${loan.loan_id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-edit" title="Edit" data-loan-id="${loan.loan_id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Delete" data-loan-id="${loan.loan_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            
            loanTableBody.appendChild(newRow);
        }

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


        // Show Add Loan Form
        addLoanBtn.addEventListener('click', async function() {
            // Reset edit mode
            isEditMode = false;
            editingLoanId = null;
            
            // Reset form title and button
            document.querySelector('.form-header h2').textContent = 'Add New Loan';
            document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Loan';
            
            loanForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            await generateLoanID(); // Auto-generate from database
            
            // Set default start date to today
            const today = new Date();
            const todayString = formatLocalDate(today);
            startDateInput.value = todayString;
            
            // Trigger calculation if all required fields are filled
            setTimeout(function() {
                if (startDateInput.value && loanAmountInput.value && interestRateInput.value && paymentTermsInput.value) {
                    calculateDueDate();
                    calculateLoan();
                }
            }, 100);
        });

        // Generate Loan ID from database
        async function generateLoanID() {
            try {
                const response = await fetch('api/loans.php');
                const result = await response.json();
                
                let nextNumber = 1;
                if (result.success && result.data.length > 0) {
                    const lastLoanId = result.data[0].loan_id;
                    const lastNumber = parseInt(lastLoanId.split('-')[1]);
                    nextNumber = lastNumber + 1;
                }
                
                const loanID = 'LN-' + String(nextNumber).padStart(5, '0');
                document.getElementById('loanID').value = loanID;
            } catch (error) {
                console.error('Error generating loan ID:', error);
                // Fallback to counter
            const loanID = 'LN-' + String(loanCounter).padStart(5, '0');
            document.getElementById('loanID').value = loanID;
            }
        }

        // Close Form Functions
        function closeForm() {
            loanForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addLoanForm.reset();
            isEditMode = false;
            editingLoanId = null;
            
            // Clear payment schedule
            const paymentScheduleContainer = document.getElementById('paymentScheduleContainer');
            const paymentSchedule = document.getElementById('paymentSchedule');
            if (paymentScheduleContainer) {
                paymentScheduleContainer.style.display = 'none';
            }
            if (paymentSchedule) {
                paymentSchedule.innerHTML = '<!-- Payment schedule will be populated here -->';
            }
            
            // Clear current payment schedule data
            currentPaymentSchedule = [];
            
            // Reset form title and button
            document.querySelector('.form-header h2').textContent = 'Add New Loan';
            document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Loan';
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        // Close form when clicking outside
        loanForm.addEventListener('click', function(e) {
            if (e.target === loanForm) {
                closeForm();
            }
        });

        // Calculate loan details
        function calculateLoan() {
            // Remove commas from loan amount input for calculation
            const loanAmountValue = loanAmountInput.value.replace(/,/g, '');
            const loanAmount = parseFloat(loanAmountValue) || 0;
            const interestRate = parseFloat(interestRateInput.value) || 0;
            const paymentTerms = parseInt(paymentTermsInput.value) || 0;
            const loanType = document.getElementById('loanType').value;
            const startDateValue = startDateInput.value;
            
            // Only proceed if we have a valid start date
            if (!startDateValue) {
                console.log('No start date provided, skipping calculation');
                return;
            }
            
            const startDate = new Date(startDateValue);
            
            // Check if date is valid
            if (isNaN(startDate.getTime())) {
                console.error('Invalid start date:', startDateValue);
                return;
            }

            console.log('calculateLoan called with:', { loanAmount, interestRate, paymentTerms, loanType, startDate });

            if (loanAmount > 0 && interestRate > 0 && paymentTerms > 0) {
                let monthlyPayment, totalAmount, totalInterest, paymentSchedule = [];

                if (loanType === 'quincena') {
                    // Custom diminishing balance for quincena (every 15 days)
                    // For quincena, 4 months = 8 payments (every 15 days)
                    const numberOfPayments = paymentTerms * 2; // 4 months = 8 payments
                    const payments = [];
                    let remainingBalance = loanAmount;
                    let totalInterestAmount = 0;

                    // Calculate diminishing balance with both principal and interest diminishing
                    // Both principal and interest are diminishing based on remaining balance
                    // This creates the pattern: 7500, 5625, 4218.75, 3164.06, etc.
                    
                    // Fixed principal payment per period
                    const fixedPrincipalPayment = loanAmount / numberOfPayments; // 30,000 / 8 = 3,750
                    
                    // Track the balance at the start of each month (2 quincena payments)
                    let balanceForInterest = loanAmount;
                    
                    for (let i = 0; i < numberOfPayments; i++) {
                        // Update balance for interest calculation every 2 payments (start of new month)
                        if (i > 0 && i % 2 === 0) {
                            balanceForInterest = remainingBalance;
                        }
                        
                        // Interest based on balance at start of month
                        // Interest per quincena = (balanceForInterest * interestRate) / 2
                        const monthlyInterest = balanceForInterest * interestRate; // balance * 0.05 (5%)
                        const interestPayment = monthlyInterest / 2; // Divide by 2 for quincena
                        
                        // Fixed principal payment
                        const principalPayment = fixedPrincipalPayment;
                        
                        const totalPayment = principalPayment + interestPayment;
                        
                        console.log(`Payment ${i + 1}:`, {
                            balanceForInterest,
                            remainingBalance,
                            interestPayment,
                            totalPayment,
                            principalPayment
                        });
                        
                        totalInterestAmount += interestPayment;
                        remainingBalance -= principalPayment;
                        
                        payments.push({
                            period: i + 1,
                            principal: principalPayment,
                            interest: interestPayment,
                            total: totalPayment,
                            balance: remainingBalance // Show remaining balance after payment
                        });
                    }

                    // For quincena, show the first payment amount
                    monthlyPayment = payments[0].total;
                    totalInterest = totalInterestAmount;
                    totalAmount = loanAmount + totalInterest;
                    paymentSchedule = payments;

                    // Show payment schedule for quincena
                    console.log('Calling showPaymentSchedule with:', { paymentSchedule, startDate, type: 'quincena', loanAmount });
                    showPaymentSchedule(paymentSchedule, startDate, 'quincena', loanAmount);
                    
                    // Store payment schedule for saving to database
                    currentPaymentSchedule = paymentSchedule;
                } else {
                    // Simple interest for monthly payments
                    const actualInterestRate = interestRate * 100; // Convert 0.05 to 5
                    totalInterest = (loanAmount * actualInterestRate * paymentTerms) / 100;
                    totalAmount = loanAmount + totalInterest;
                    monthlyPayment = totalAmount / paymentTerms;
                    
                    // Hide payment schedule for monthly
                    document.getElementById('paymentScheduleContainer').style.display = 'none';
                }

                // Update fields with comma formatting
                monthlyPaymentInput.value = '₱' + formatNumber(monthlyPayment);
                totalAmountInput.value = '₱' + formatNumber(totalAmount);
            }
        }

        // Show payment schedule for quincena
        function showPaymentSchedule(schedule, startDate, type, loanAmount) {
            console.log('showPaymentSchedule called with:', { schedule, startDate, type, loanAmount });
            const container = document.getElementById('paymentScheduleContainer');
            const scheduleDiv = document.getElementById('paymentSchedule');
            
            if (type === 'quincena' && schedule && schedule.length > 0) {
                container.style.display = 'block';
                
                let scheduleHTML = '<div class="schedule-table">';
                scheduleHTML += '<table class="schedule-table">';
                scheduleHTML += '<thead><tr><th>Period</th><th>Date</th><th>Principal</th><th>Interest</th><th>Total Payment</th><th>Remaining Balance</th></tr></thead>';
                scheduleHTML += '<tbody>';
                
                schedule.forEach((payment, index) => {
                    console.log(`Displaying payment ${index + 1}:`, payment);
                    
                    // Use the helper function to calculate payment date consistently
                    const paymentDate = calculateQuincenaPaymentDate(startDate, index);
                    
                    scheduleHTML += `<tr>
                        <td>${payment.period}</td>
                        <td>${paymentDate.toLocaleDateString()}</td>
                        <td>₱${formatNumber(payment.principal)}</td>
                        <td>₱${formatNumber(payment.interest)}</td>
                        <td><strong>₱${formatNumber(payment.total)}</strong></td>
                        <td>₱${formatNumber(Math.max(0, payment.balance))}</td>
                    </tr>`;
                });
                
                scheduleHTML += '</tbody></table>';
                
                // Add summary
                const totalInterest = schedule.reduce((sum, payment) => sum + payment.interest, 0);
                const totalAmount = loanAmount + totalInterest;
                
                scheduleHTML += `<div class="schedule-summary">
                    <div class="summary-separator"></div>
                    <div class="summary-title">
                        <h4><i class="fas fa-calculator"></i> Payment Summary</h4>
                    </div>
                    <div class="summary-row">
                        <span><strong>Total Principal:</strong> ₱${formatNumber(loanAmount)}</span>
                        <span><strong>Total Interest:</strong> ₱${formatNumber(totalInterest)}</span>
                        <span><strong>Total Amount:</strong> ₱${formatNumber(totalAmount)}</span>
                    </div>
                    <div class="summary-row">
                        <span><strong>Number of Payments:</strong> ${schedule.length} gives</span>
                        <span><strong>Payment Frequency:</strong> Every 15 days</span>
                    </div>
                    <div class="summary-separator"></div>
                </div></div>`;
                
                scheduleDiv.innerHTML = scheduleHTML;
                console.log('Payment schedule displayed with', schedule.length, 'payments');
            } else {
                container.style.display = 'none';
                console.log('Payment schedule hidden - type:', type, 'schedule length:', schedule ? schedule.length : 'undefined');
            }
        }

        // Calculate due date
        function calculateDueDate() {
            const startDateValue = startDateInput.value;
            const paymentTerms = parseInt(paymentTermsInput.value) || 0;
            const loanType = document.getElementById('loanType').value;

            if (startDateValue && paymentTerms > 0) {
                const startDate = new Date(startDateValue);
                
                // Check if date is valid
                if (isNaN(startDate.getTime())) {
                    console.error('Invalid start date:', startDateValue);
                    return;
                }
                
                if (loanType === 'quincena') {
                    // For quincena, use the helper function to ensure consistency
                    const numberOfPayments = paymentTerms * 2; // 4 months = 8 payments
                    const lastPaymentIndex = numberOfPayments - 1; // Last payment is at index 7 (0-based)
                    
                    // Calculate the last payment date using the helper function
                    const dueDate = calculateQuincenaPaymentDate(startDate, lastPaymentIndex);
                    dueDateInput.value = formatLocalDate(dueDate);
                } else {
                    // For monthly, add months
                    const dueDate = new Date(startDate);
                    dueDate.setMonth(dueDate.getMonth() + paymentTerms);
                    dueDateInput.value = formatLocalDate(dueDate);
                }
            }
        }

        // Event listeners for auto-calculation
        loanAmountInput.addEventListener('input', function() {
            // Only format when user stops typing (on blur)
            calculateLoan();
            calculateDueDate();
        });
        
        // Format loan amount on blur (when user finishes typing)
        loanAmountInput.addEventListener('blur', function() {
            const value = loanAmountInput.value.replace(/,/g, '');
            if (value && !isNaN(value) && value > 0) {
                loanAmountInput.value = formatNumber(value);
            }
        });
        document.getElementById('interestRate').addEventListener('change', function() {
            calculateLoan();
            calculateDueDate();
        });
        paymentTermsInput.addEventListener('change', function() {
            autoPopulateInterestRate(); // Auto-populate interest rate
            calculateLoan();
            calculateDueDate();
        });
        startDateInput.addEventListener('change', function() {
            calculateDueDate();
            calculateLoan(); // Recalculate payment schedule when start date changes
        });
        
        // Add event listener for loan type change
        document.getElementById('loanType').addEventListener('change', function() {
            autoPopulateInterestRate();
            calculateLoan(); // Recalculate when loan type changes
            calculateDueDate();
        });

        // Handle Form Submit
        addLoanForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form data
            const loanID = document.getElementById('loanID').value;
            const borrowerName = document.getElementById('borrowerName').value;
            const loanAmountValue = document.getElementById('loanAmount').value.replace(/,/g, '');
            const loanAmount = parseFloat(loanAmountValue);
            const loanType = document.getElementById('loanType').value;
            const interestRate = document.getElementById('interestRate').value;
            const paymentTerms = document.getElementById('paymentTerms').value;
            const monthlyPaymentValue = document.getElementById('monthlyPayment').value.replace(/[₱,]/g, '');
            const monthlyPayment = parseFloat(monthlyPaymentValue);
            const totalAmountValue = document.getElementById('totalAmount').value.replace(/[₱,]/g, '');
            const totalAmount = parseFloat(totalAmountValue);
            const startDate = document.getElementById('startDate').value;
            const dueDate = document.getElementById('dueDate').value;

            // Check if we're in edit mode
            if (isEditMode) {
                // UPDATE existing loan
                try {
                    const loanData = {
                        loan_id: editingLoanId,
                        borrower_name: borrowerName,
                        loan_amount: loanAmount,
                        loan_type: loanType,
                        interest_rate: interestRate,
                        payment_terms: paymentTerms,
                        start_date: startDate,
                        due_date: dueDate,
                        monthly_payment: monthlyPayment,
                        total_amount: totalAmount,
                        status: 'Pending'
                    };

                    const response = await fetch('api/loans.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(loanData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Close form and reset
                        closeForm();

                        // Reload loans to refresh table with pagination
                        await loadLoans();

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Loan updated successfully!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error updating loan: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating loan. Please try again.'
                    });
                }
                return;
            }

            // Prepare payment schedule data
            const startDateObj = new Date(startDate);
            const paymentScheduleData = [];
            
            if (loanType === 'quincena' && currentPaymentSchedule.length > 0) {
                currentPaymentSchedule.forEach((payment, index) => {
                    // Use the helper function to calculate payment date consistently
                    const paymentDate = calculateQuincenaPaymentDate(startDateObj, index);
                    const paymentDateString = formatLocalDate(paymentDate);
                    
                    paymentScheduleData.push({
                        period: payment.period,
                        payment_date: paymentDateString,
                        principal: payment.principal,
                        interest: payment.interest,
                        total: payment.total,
                        balance: payment.balance
                    });
                });
            }

            // Prepare data for API
            const loanData = {
                loan_id: loanID,
                borrower_name: borrowerName,
                loan_amount: loanAmount,
                loan_type: loanType,
                interest_rate: interestRate,
                payment_terms: paymentTerms,
                start_date: startDate,
                due_date: dueDate,
                monthly_payment: monthlyPayment,
                total_amount: totalAmount,
                status: 'Pending',
                payment_schedule: paymentScheduleData
            };

            try {
                // Save to database
                const response = await fetch('api/loans.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(loanData)
                });

                const result = await response.json();

                if (result.success) {
                    // Close form and reset
                    closeForm();

                    // Reload loans to refresh table with pagination
                    await loadLoans();

                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Loan added successfully to database!'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error saving loan: ' + result.error
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error saving loan to database. Please try again.'
                });
            }
        });

        // Handle action buttons (delegated event listener)
        loanTableBody.addEventListener('click', async function(e) {
            const approveBtn = e.target.closest('.btn-approve');
            const deleteBtn = e.target.closest('.btn-delete');
            const viewBtn = e.target.closest('.btn-view');
            const editBtn = e.target.closest('.btn-edit');
            
            if (approveBtn) {
                const loanId = approveBtn.getAttribute('data-loan-id');
                
                const approveResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Approve Loan?',
                    text: 'Are you sure you want to approve this loan?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (approveResult.isConfirmed) {
                    try {
                        // Get loan details first
                        const getResponse = await fetch(`api/loans.php?id=${loanId}`);
                        const getResult = await getResponse.json();
                        
                        if (getResult.success) {
                            const loan = getResult.data.loan;
                            
                            // Update status to Active
                            const updateData = {
                                loan_id: loanId,
                                borrower_name: loan.borrower_name,
                                loan_amount: loan.loan_amount,
                                loan_type: loan.loan_type,
                                interest_rate: loan.interest_rate,
                                payment_terms: loan.payment_terms,
                                start_date: loan.start_date,
                                due_date: loan.due_date,
                                monthly_payment: loan.monthly_payment,
                                total_amount: loan.total_amount,
                                status: 'Active'
                            };
                            
                            const response = await fetch('api/loans.php', {
                                method: 'PUT',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(updateData)
                            });
                            
                            const result = await response.json();
                            
                            if (result.success) {
                                // Reload loans to refresh table with pagination
                                await loadLoans();
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Approved!',
                                    text: 'Loan approved successfully!'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Error approving loan: ' + result.error
                                });
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error loading loan details: ' + getResult.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error approving loan. Please try again.'
                        });
                    }
                }
            }
            
            if (deleteBtn) {
                const loanId = deleteBtn.getAttribute('data-loan-id');
                
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete Loan?',
                    text: 'Are you sure you want to delete this loan?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    try {
                        const response = await fetch(`api/loans.php?id=${loanId}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            // Reload loans to refresh table with pagination
                            await loadLoans();
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Loan deleted successfully!'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting loan: ' + result.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting loan. Please try again.'
                        });
                    }
                }
            }

            if (viewBtn) {
                const loanId = viewBtn.getAttribute('data-loan-id');
                try {
                    // First, update overdue interest in database
                    await updateOverdueInterestInDB(loanId);
                    
                    // Then load loan details
                    const timestamp = new Date().getTime();
                    const response = await fetch(`api/loans.php?id=${loanId}&t=${timestamp}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const loan = result.data.loan;
                        const payments = result.data.payments;
                        
                        // Create modal to show payment schedule
                        showPaymentScheduleModal(loan, payments);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading loan details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading loan details. Please try again.'
                    });
                }
            }

            if (editBtn) {
                const loanId = editBtn.getAttribute('data-loan-id');
                try {
                    const response = await fetch(`api/loans.php?id=${loanId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const loan = result.data.loan;
                        
                        // Set edit mode
                        isEditMode = true;
                        editingLoanId = loanId;
                        
                        // Change form title and button
                        document.querySelector('.form-header h2').textContent = 'Edit Loan';
                        document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Update Loan';
                        
                        // Populate form with loan data
                        document.getElementById('loanID').value = loan.loan_id;
                        document.getElementById('borrowerName').value = loan.borrower_name;
                        document.getElementById('loanAmount').value = formatNumber(loan.loan_amount);
                        document.getElementById('loanType').value = loan.loan_type;
                        document.getElementById('paymentTerms').value = loan.payment_terms;
                        
                        // Populate interest rate after loan type and terms are set
                        setTimeout(() => {
                            document.getElementById('interestRate').value = loan.interest_rate;
                        }, 100);
                        
                        document.getElementById('startDate').value = loan.start_date;
                        document.getElementById('dueDate').value = loan.due_date;
                        document.getElementById('monthlyPayment').value = '₱' + formatNumber(loan.monthly_payment);
                        document.getElementById('totalAmount').value = '₱' + formatNumber(loan.total_amount);
                        
                        // Show form
                        loanForm.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                        
                        // Trigger calculation to show payment schedule
                        setTimeout(() => {
                            calculateLoan();
                        }, 200);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading loan details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading loan details. Please try again.'
                    });
                }
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayLoans(allLoans);
        });

        // Load loans statistics from database
        async function loadLoansStats() {
            try {
                const response = await fetch('api/loans_stats.php');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    
                    // Update stats cards
                    document.getElementById('totalLoans').textContent = data.total_loans.toLocaleString();
                    document.getElementById('activeLoans').textContent = '₱' + data.active_loans.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                    document.getElementById('pendingLoans').textContent = '₱' + data.pending_loans.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
            } catch (error) {
                console.error('Error loading loans stats:', error);
            }
        }

        // Update statistics (legacy function - now calls loadLoansStats)
        function updateStatistics() {
            loadLoansStats();
        }

        // Get payment status class for styling
        function getPaymentStatus(payment) {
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
            
            // Check if payment is overdue (must be at least 1 day after due date - 24 hour rule)
            // Compare dates as strings (YYYY-MM-DD) for accuracy
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Reset to start of day
            const paymentDate = new Date(payment.payment_date);
            paymentDate.setHours(0, 0, 0, 0); // Reset to start of day
            
            // Get date strings for comparison
            const todayStr = formatLocalDate(today);
            const paymentDateStr = payment.payment_date.split(' ')[0]; // Get date part only
            
            // Only overdue if today's date is AFTER due date (at least 1 day passed - 24 hour rule)
            if (todayStr > paymentDateStr) {
                return 'overdue';
            }
            
            // Default to pending (same date or future date)
            return 'pending';
        }



        // Get payment status text
        function getPaymentStatusText(payment) {
            // Check if payment has been made
            if (payment.paid_amount && payment.paid_amount > 0) {
                // Check if it's fully paid
                if (parseFloat(payment.paid_amount) >= parseFloat(payment.total_payment)) {
                    return 'Paid';
                } else {
                    // Partial payment
                    return 'Partial';
                }
            }
            
            // Check if payment is overdue (must be at least 1 day after due date - 24 hour rule)
            // Compare dates as strings (YYYY-MM-DD) for accuracy
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Reset to start of day
            const paymentDate = new Date(payment.payment_date);
            paymentDate.setHours(0, 0, 0, 0); // Reset to start of day
            
            // Get date strings for comparison
            const todayStr = formatLocalDate(today);
            const paymentDateStr = payment.payment_date.split(' ')[0]; // Get date part only
            
            // Only overdue if today's date is AFTER due date (at least 1 day passed - 24 hour rule)
            if (todayStr > paymentDateStr) {
                return 'Overdue';
            }
            
            // Default to pending (same date or future date)
            return 'Pending';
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




        // Show payment schedule modal
        function showPaymentScheduleModal(loan, payments) {
            // DEBUG: Log raw payment data first
            console.log('=== SHOWING PAYMENT SCHEDULE MODAL ===');
            console.log('Payments data:', payments);
            console.log('Current date:', formatLocalDate(new Date()));
            payments.forEach((payment, idx) => {
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                const todayStr = formatLocalDate(today);
                let paymentDateStr = String(payment.payment_date).trim();
                if (paymentDateStr.includes(' ')) {
                    paymentDateStr = paymentDateStr.split(' ')[0];
                }
                if (paymentDateStr.includes('T')) {
                    paymentDateStr = paymentDateStr.split('T')[0];
                }
                const isOverdue = todayStr > paymentDateStr;
                console.log(`Payment ${idx + 1}:`, {
                    period: payment.period,
                    raw_date: payment.payment_date,
                    cleaned_date: paymentDateStr,
                    today: todayStr,
                    isOverdue: isOverdue,
                    interest_amount: payment.interest_amount,
                    original_interest: payment.original_interest_amount
                });
            });
            
            // Create modal HTML
            const modalHTML = `
                <div class="form-container" id="viewLoanModal" style="display: flex;">
                    <div class="form-card" style="max-width: 1000px; width: 90%;">
                        <div class="form-header">
                            <h2>Loan Details - ${loan.loan_id}</h2>
                            <button class="close-btn" id="closeViewModal">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div style="padding: 20px;">
                            <!-- Loan Summary -->
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                                    <div>
                                        <strong>Borrower:</strong> ${loan.borrower_name}
                                    </div>
                                    <div>
                                        <strong>Loan Amount:</strong> ₱${formatNumber(loan.loan_amount)}
                                    </div>
                                    <div>
                                        <strong>Interest Rate:</strong> ${(parseFloat(loan.interest_rate) * 100).toFixed(2)}%
                                    </div>
                                    <div>
                                        <strong>Payment Terms:</strong> ${loan.payment_terms} months (${payments.length} gives)
                                    </div>
                                    <div>
                                        <strong>Start Date:</strong> ${loan.start_date}
                                    </div>
                                    <div>
                                        <strong>Due Date:</strong> ${loan.due_date}
                                    </div>
                                    <div>
                                        <strong>Total Amount:</strong> ₱${formatNumber(loan.total_amount)}
                                    </div>
                                    <div>
                                        <strong>Status:</strong> <span class="status-badge ${loan.status.toLowerCase()}">${loan.status}</span>
                                    </div>image.png
                                </div>
                            </div>

                            <!-- Payment Schedule Header with PDF Button -->
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                <h3 style="margin: 0;"><i class="fas fa-calendar-alt"></i> Payment Schedule</h3>
                                <button id="generatePdfBtn" class="btn btn-primary" style="background: #dc3545;">
                                    <i class="fas fa-print"></i>
                                </button>
                            </div>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <table class="schedule-table" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>Period</th>
                                            <th>Date</th>
                                            <th>Principal</th>
                                            <th>Interest</th>
                                            <th>Total Payment</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${payments.map(payment => {
                                            // Check if payment is actually overdue based on current date (24 hour rule)
                                            // This overrides the database status to ensure accuracy
                                            const today = new Date();
                                            today.setHours(0, 0, 0, 0);
                                            const todayStr = formatLocalDate(today);
                                            
                                            // Extract date from payment_date - handle multiple formats
                                            let paymentDateStr = String(payment.payment_date).trim();
                                            // Clean the date string - remove time portion
                                            if (paymentDateStr.includes(' ')) {
                                                paymentDateStr = paymentDateStr.split(' ')[0];
                                            }
                                            if (paymentDateStr.includes('T')) {
                                                paymentDateStr = paymentDateStr.split('T')[0];
                                            }
                                            
                                            const isActuallyOverdue = todayStr > paymentDateStr;
                                            const isPaid = (payment.paid_amount && parseFloat(payment.paid_amount) > 0) || payment.payment_status === 'Paid';
                                            
                                            // DEBUG: Log all date comparisons
                                            console.log(`[Period ${payment.period}] Today: ${todayStr}, Due Date: ${paymentDateStr}, isOverdue: ${isActuallyOverdue}, dbStatus: ${payment.payment_status}, isPaid: ${isPaid}`)
                                            
                                            // Determine status based on actual date check
                                            let status;
                                            if (isPaid) {
                                                status = 'paid';
                                            } else if (isActuallyOverdue) {
                                                status = 'overdue';
                                            } else {
                                                status = 'pending';
                                            }
                                            
                                            const isOverdue = status === 'overdue';
                                            
                                            // Calculate interest amount to display
                                            // If overdue and not paid, use doubled interest; otherwise use original
                                            let interestAmount = parseFloat(payment.interest_amount);
                                            
                                            if (isActuallyOverdue && !isPaid) {
                                                // If overdue, check if we need to double the interest
                                                const originalInterest = parseFloat(payment.original_interest_amount || 0);
                                                if (originalInterest > 0) {
                                                    // If not already doubled, use original × 2
                                                    if (interestAmount < originalInterest * 1.9) {
                                                        interestAmount = originalInterest * 2;
                                                    }
                                                }
                                            } else if (!isActuallyOverdue && !isPaid) {
                                                // Not overdue yet - ensure we show original interest (24 hour rule)
                                                const originalInterest = parseFloat(payment.original_interest_amount || 0);
                                                if (originalInterest > 0 && interestAmount >= originalInterest * 1.9) {
                                                    // Interest was doubled but not overdue yet, use original
                                                    interestAmount = originalInterest;
                                                }
                                            }
                                            
                                            // Calculate total payment: principal + interest
                                            const principalAmount = parseFloat(payment.principal_amount);
                                            const totalPaymentAmount = principalAmount + interestAmount;
                                            
                                            // Apply red styling to entire row if overdue
                                            const rowStyle = isOverdue ? 'background-color: #fff5f5; color: #dc3545; font-weight: bold;' : '';
                                            
                                            return `
                                            <tr style="${rowStyle}">
                                                <td>${payment.period}</td>
                                                <td>${payment.payment_date}</td>
                                                <td>₱${formatNumber(payment.principal_amount)}</td>
                                                <td style="color: ${isOverdue ? '#dc3545' : '#666'}; font-weight: ${isOverdue ? 'bold' : 'normal'};">
                                                    ₱${formatNumber(interestAmount)}
                                                </td>
                                                <td><strong>₱${formatNumber(totalPaymentAmount)}</strong></td>
                                                <td>₱${formatNumber(payment.remaining_balance)}</td>
                                                <td>
                                                    <span class="status-badge ${status}">${status === 'paid' ? 'Paid' : status === 'overdue' ? 'Overdue' : 'Pending'}</span>
                                                </td>
                                            </tr>
                                            `;
                                        }).join('')}
                                    </tbody>
                                </table>
                            </div>

                            <!-- Payment Summary -->
                            <div class="schedule-summary" style="margin-top: 20px;">
                                <div class="summary-separator"></div>
                                <div class="summary-title">
                                    <h4><i class="fas fa-calculator"></i> Payment Summary</h4>
                                </div>
                                <div class="summary-row">
                                    <span><strong>Total Principal:</strong> ₱${formatNumber(loan.loan_amount)}</span>
                                    <span><strong>Total Interest:</strong> ₱${formatNumber(payments.reduce((sum, payment) => sum + parseFloat(payment.interest_amount), 0))}</span>
                                    <span><strong>Total Amount:</strong> ₱${formatNumber(loan.loan_amount + payments.reduce((sum, payment) => sum + parseFloat(payment.interest_amount), 0))}</span>
                                </div>
                                <div class="summary-row">
                                    <span><strong>Number of Payments:</strong> ${payments.length} gives</span>
                                    <span><strong>Payment Frequency:</strong> Every 15 days</span>
                                </div>
                                <div class="summary-separator"></div>
                            </div>
                          
                        </div>
                    </div>
                </div>
            `;

            // Add modal to body
            const modalDiv = document.createElement('div');
            modalDiv.innerHTML = modalHTML;
            document.body.appendChild(modalDiv.firstElementChild);

            // Add close event listener
            document.getElementById('closeViewModal').addEventListener('click', function() {
                const modal = document.getElementById('viewLoanModal');
                if (modal) {
                    modal.remove();
                }
                document.body.style.overflow = 'auto';
                
                // Force reload the page data to clear any caching issues
                setTimeout(() => {
                    console.log('Modal closed, reloading data...');
                }, 100);
            });

            // Add Generate PDF button event listener
            document.getElementById('generatePdfBtn').addEventListener('click', function() {
                // Check if internet connection is available
                if (navigator.onLine) {
                    // Online: Open PDF in new tab
                    window.open(`api/generate_loan_pdf.php?id=${loan.loan_id}`, '_blank');
                } else {
                    // Offline: Use browser print functionality
                    printModal();
                }
            });

            // Close when clicking outside
            document.getElementById('viewLoanModal').addEventListener('click', function(e) {
                if (e.target.id === 'viewLoanModal') {
                    document.getElementById('viewLoanModal').remove();
                    document.body.style.overflow = 'auto';
                }
            });

            document.body.style.overflow = 'hidden';
        }

        // Print modal content function
        function printModal() {
            const modal = document.getElementById('viewLoanModal');
            const modalContent = modal.querySelector('.form-card').outerHTML;
            
            // Create a new window for printing
            const printWindow = window.open('', '_blank');
            
            // Style for print
            const printStyles = `
                <style>
                    @media print {
                        body { margin: 0; padding: 20px; }
                        .no-print { display: none; }
                    }
                    * {
                        box-sizing: border-box;
                        margin: 0;
                        padding: 0;
                    }
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                    }
                    .form-card {
                        background: white;
                        border: 1px solid #ddd;
                        border-radius: 8px;
                        padding: 20px;
                    }
                    .form-header {
                        display: none;
                    }
                    h3 {
                        margin-bottom: 15px;
                        color: #333;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-bottom: 20px;
                    }
                    th, td {
                        border: 1px solid #ddd;
                        padding: 8px;
                        text-align: left;
                    }
                    th {
                        background-color: #2563eb;
                        color: white;
                    }
                    .status-badge {
                        padding: 4px 8px;
                        border-radius: 4px;
                        font-size: 12px;
                    }
                    .schedule-summary {
                        margin-top: 20px;
                        padding-top: 20px;
                        border-top: 2px solid #ddd;
                    }
                    .summary-row {
                        display: flex;
                        justify-content: space-between;
                        margin: 10px 0;
                    }
                </style>
            `;
            
            printWindow.document.write(printStyles);
            printWindow.document.write(modalContent);
            printWindow.document.close();
            
            // Wait for content to load then print
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
