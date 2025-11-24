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
    <title>Cash Advance - Lending Management System</title>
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
            <li>
                <a href="payments.php">
                    <i class="fas fa-wallet"></i>
                    <span>Payments</span>
                </a>
            </li>
            <li class="active">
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
                    <h1>Cash Advance Management</h1>
                    <p>Manage borrower cash advance requests</p>
                </div>
                <button class="btn btn-primary" id="addCashAdvanceBtn">
                    <i class="fas fa-plus"></i> New Cash Advance Request
                </button>
            </div>

            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="pendingCount">0</h3>
                        <p>Pending Requests</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="approvedCount">0</h3>
                        <p>Approved</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="releasedCount">0</h3>
                        <p>Released</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3 id="rejectedCount">0</h3>
                        <p>Rejected</p>
                    </div>
                </div>
            </div>

            <!-- Cash Advance Form -->
            <div class="form-container" id="cashAdvanceForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2 id="formTitle">New Cash Advance Request</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addCashAdvanceForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="cashAdvanceID">
                                    <i class="fas fa-hashtag"></i> Cash Advance ID
                                </label>
                                <input type="text" id="cashAdvanceID" name="cashAdvanceID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="loanSelect">
                                    <i class="fas fa-file-invoice-dollar"></i> Select Loan ID
                                </label>
                                <select id="loanSelect" name="loanSelect" required>
                                    <option value="">Select Active Loan</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="borrowerName">
                                    <i class="fas fa-user"></i> Borrower Name
                                </label>
                                <input type="text" id="borrowerName" name="borrowerName" placeholder="Auto-filled from loan" readonly>
                            </div>

                            <div class="form-group">
                                <label for="amount">
                                    <i class="fas fa-money-bill-wave"></i> Amount Requested
                                </label>
                                <input type="text" id="amount" name="amount" placeholder="Enter amount" required>
                            </div>

                            <div class="form-group">
                                <label for="interestRate">
                                    <i class="fas fa-percentage"></i> Interest Rate (%)
                                </label>
                                <input type="number" id="interestRate" name="interestRate" placeholder="Enter 5 for 5%" step="0.01" value="0" min="0">
                            </div>

                            <div class="form-group">
                                <label for="totalAmount">
                                    <i class="fas fa-calculator"></i> Total Amount (with interest)
                                </label>
                                <input type="text" id="totalAmount" name="totalAmount" placeholder="Auto-calculated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="requestDate">
                                    <i class="fas fa-calendar"></i> Request Date
                                </label>
                                <input type="date" id="requestDate" name="requestDate" required>
                            </div>

                            <div class="form-group">
                                <label for="dueDate">
                                    <i class="fas fa-calendar-check"></i> Due Date
                                </label>
                                <input type="date" id="dueDate" name="dueDate">
                            </div>

                            <div class="form-group full-width">
                                <label for="purpose">
                                    <i class="fas fa-sticky-note"></i> Purpose
                                </label>
                                <textarea id="purpose" name="purpose" rows="3" placeholder="Purpose of cash advance"></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cash Advances Table -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Cash Advance Requests</h3>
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
                                <input type="text" id="searchInput" placeholder="Search requests...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>CA ID</th>
                                    <th>Loan ID</th>
                                    <th>Borrower</th>
                                    <th>Amount</th>
                                    <th>Interest</th>
                                    <th>Total Amount</th>
                                    <th>Request Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="cashAdvanceTableBody">
                                <tr class="empty-state">
                                    <td colspan="10">
                                        <i class="fas fa-hand-holding-usd"></i>
                                        <p>No cash advance requests found.</p>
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
        const addCashAdvanceBtn = document.getElementById('addCashAdvanceBtn');
        const cashAdvanceForm = document.getElementById('cashAdvanceForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addCashAdvanceForm = document.getElementById('addCashAdvanceForm');
        const cashAdvanceTableBody = document.getElementById('cashAdvanceTableBody');
        const searchInput = document.getElementById('searchInput');
        
        let loans = [];
        let isEditMode = false;
        let editingCashAdvanceId = null;

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allCashAdvances = [];
        let filteredCashAdvances = [];

        // Format number with comma separator
        function formatNumber(num) {
            return parseFloat(num).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        // Load active loans
        async function loadLoans() {
            try {
                const response = await fetch('api/loans.php');
                const result = await response.json();
                
                if (result.success) {
                    // Filter only Active loans
                    loans = result.data.filter(loan => loan.status === 'Active');
                    populateLoanDropdown();
                }
            } catch (error) {
                console.error('Error loading loans:', error);
            }
        }

        // Populate loan dropdown
        function populateLoanDropdown() {
            const loanSelect = document.getElementById('loanSelect');
            loanSelect.innerHTML = '<option value="">Select Active Loan</option>';
            
            loans.forEach(loan => {
                const option = document.createElement('option');
                option.value = loan.loan_id;
                option.textContent = `${loan.loan_id} - ${loan.borrower_name}`;
                option.dataset.borrowerName = loan.borrower_name;
                option.dataset.borrowerId = loan.borrower_id || '';
                loanSelect.appendChild(option);
            });
        }
        
        // Auto-fill borrower name when loan is selected
        document.getElementById('loanSelect').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const borrowerName = selectedOption.dataset.borrowerName || '';
            document.getElementById('borrowerName').value = borrowerName;
        });

        // Calculate total amount
        function calculateTotalAmount() {
            const amount = parseFloat(document.getElementById('amount').value.replace(/,/g, '')) || 0;
            const interestRate = parseFloat(document.getElementById('interestRate').value) || 0;
            
            const interest = amount * (interestRate / 100);
            const totalAmount = amount + interest;
            
            document.getElementById('totalAmount').value = '₱' + formatNumber(totalAmount);
        }

        // Auto-calculate on input change (allow typing without auto-format)
        let amountInputTimeout;
        document.getElementById('amount').addEventListener('input', function(e) {
            // Clear previous timeout
            clearTimeout(amountInputTimeout);
            
            // Remove non-numeric characters except decimal point
            let value = e.target.value.replace(/[^\d.]/g, '');
            
            // Set timeout to format after user stops typing (500ms)
            amountInputTimeout = setTimeout(() => {
                if (value && !isNaN(value)) {
                    e.target.value = formatNumber(value);
                    calculateTotalAmount();
                }
            }, 500);
        });

        // Format on blur (when user leaves the field)
        document.getElementById('amount').addEventListener('blur', function(e) {
            let value = e.target.value.replace(/[^\d.]/g, '');
            if (value && !isNaN(value)) {
                e.target.value = formatNumber(value);
                calculateTotalAmount();
            }
        });

        document.getElementById('interestRate').addEventListener('input', calculateTotalAmount);

        // Calculate due date (15 days quincena)
        function calculateDueDate() {
            const requestDateValue = document.getElementById('requestDate').value;
            
            if (requestDateValue) {
                const requestDate = new Date(requestDateValue);
                
                // Add 15 days for quincena
                const dueDate = new Date(requestDate);
                dueDate.setDate(dueDate.getDate() + 15);
                
                document.getElementById('dueDate').value = dueDate.toISOString().split('T')[0];
            }
        }

        // Auto-calculate due date when request date changes
        document.getElementById('requestDate').addEventListener('change', calculateDueDate);

        // Generate Cash Advance ID
        async function generateCashAdvanceID() {
            try {
                const response = await fetch('api/cash_advances.php');
                const result = await response.json();
                
                if (result.success) {
                    const count = result.data.length + 1;
                    const caID = 'CA-' + String(count).padStart(5, '0');
                    document.getElementById('cashAdvanceID').value = caID;
                }
            } catch (error) {
                console.error('Error generating ID:', error);
                document.getElementById('cashAdvanceID').value = 'CA-00001';
            }
        }

        // Show form
        addCashAdvanceBtn.addEventListener('click', async function() {
            isEditMode = false;
            editingCashAdvanceId = null;
            document.getElementById('formTitle').textContent = 'New Cash Advance Request';
            addCashAdvanceForm.reset();
            
            await generateCashAdvanceID();
            
            // Set default request date to today
            const today = new Date();
            document.getElementById('requestDate').value = today.toISOString().split('T')[0];
            
            // Auto-calculate due date (15 days from today)
            calculateDueDate();
            
            cashAdvanceForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });

        // Close form
        function closeForm() {
            cashAdvanceForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addCashAdvanceForm.reset();
            isEditMode = false;
            editingCashAdvanceId = null;
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        cashAdvanceForm.addEventListener('click', function(e) {
            if (e.target === cashAdvanceForm) {
                closeForm();
            }
        });

        // Handle form submission
        addCashAdvanceForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const loanSelect = document.getElementById('loanSelect');
            const selectedOption = loanSelect.options[loanSelect.selectedIndex];
            
            const cashAdvanceData = {
                cash_advance_id: document.getElementById('cashAdvanceID').value,
                loan_id: loanSelect.value,
                borrower_id: selectedOption.dataset.borrowerId || '',
                borrower_name: selectedOption.dataset.borrowerName || '',
                amount: parseFloat(document.getElementById('amount').value.replace(/,/g, '')),
                interest_rate: parseFloat(document.getElementById('interestRate').value) || 0,
                total_amount: parseFloat(document.getElementById('totalAmount').value.replace(/[₱,]/g, '')),
                request_date: document.getElementById('requestDate').value,
                due_date: document.getElementById('dueDate').value || null,
                purpose: document.getElementById('purpose').value,
                status: 'Pending'
            };

            try {
                const url = 'api/cash_advances.php';
                const method = 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(cashAdvanceData)
                });

                const result = await response.json();

                if (result.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Cash advance request submitted successfully!'
                    });
                    closeForm();
                    loadCashAdvances();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.error
                    });
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error submitting request. Please try again.'
                });
            }
        });

        // Load cash advances
        async function loadCashAdvances() {
            try {
                const response = await fetch('api/cash_advances.php');
                const result = await response.json();
                
                if (result.success) {
                    displayCashAdvances(result.data || []);
                    updateStatistics(result.data || []);
                } else {
                    displayCashAdvances([]);
                    updateStatistics([]);
                }
            } catch (error) {
                console.error('Error loading cash advances:', error);
            }
        }

        // Add cash advance to table
        function addCashAdvanceToTable(ca) {
            const newRow = document.createElement('tr');
            
            // Action buttons based on status
            let actionButtons = `
                <button class="btn-icon btn-view" title="View Details" data-ca-id="${ca.cash_advance_id}">
                    <i class="fas fa-eye"></i>
                </button>
            `;
            
            if (ca.status === 'Pending') {
                actionButtons += `
                    <button class="btn-icon btn-approve" title="Approve" data-ca-id="${ca.cash_advance_id}" style="background: #10b981; color: white;">
                        <i class="fas fa-check"></i>
                    </button>
                    <button class="btn-icon btn-reject" title="Reject" data-ca-id="${ca.cash_advance_id}" style="background: #ef4444; color: white;">
                        <i class="fas fa-times"></i>
                    </button>
                `;
            } else if (ca.status === 'Approved') {
                actionButtons += `
                    <button class="btn-icon btn-release" title="Release" data-ca-id="${ca.cash_advance_id}" style="background: #f59e0b; color: white;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </button>
                `;
            }
            
            actionButtons += `
                <button class="btn-icon btn-delete" title="Delete" data-ca-id="${ca.cash_advance_id}">
                    <i class="fas fa-trash"></i>
                </button>
            `;
            
            newRow.innerHTML = `
                <td><strong>${ca.cash_advance_id}</strong></td>
                <td><strong>${ca.loan_id || 'N/A'}</strong></td>
                <td>${ca.borrower_name}</td>
                <td>₱${formatNumber(ca.amount)}</td>
                <td>${ca.interest_rate}%</td>
                <td><strong>₱${formatNumber(ca.total_amount)}</strong></td>
                <td>${ca.request_date}</td>
                <td>${ca.due_date || 'N/A'}</td>
                <td><span class="status-badge ${ca.status.toLowerCase()}">${ca.status}</span></td>
                <td>
                    <div class="action-buttons">
                        ${actionButtons}
                    </div>
                </td>
            `;
            
            cashAdvanceTableBody.appendChild(newRow);
        }

        // Initialize pagination
        function initializePagination() {
            document.getElementById('tableFooter').style.display = 'flex';
            
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayCashAdvances(allCashAdvances);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayCashAdvances(allCashAdvances);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredCashAdvances.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayCashAdvances(allCashAdvances);
                }
            });
        }

        // Display cash advances with pagination
        function displayCashAdvances(cashAdvances) {
            allCashAdvances = cashAdvances;
            
            const searchTerm = searchInput.value.toLowerCase();
            filteredCashAdvances = cashAdvances.filter(ca => {
                return ca.cash_advance_id.toLowerCase().includes(searchTerm) ||
                       (ca.loan_id && ca.loan_id.toLowerCase().includes(searchTerm)) ||
                       ca.borrower_name.toLowerCase().includes(searchTerm) ||
                       ca.amount.toString().includes(searchTerm) ||
                       ca.status.toLowerCase().includes(searchTerm);
            });
            
            cashAdvanceTableBody.innerHTML = '';
            
            if (filteredCashAdvances.length === 0) {
                cashAdvanceTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="10">
                            <i class="fas fa-hand-holding-usd"></i>
                            <p>No cash advance requests found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedCashAdvances = filteredCashAdvances.slice(startIndex, endIndex);
            
            paginatedCashAdvances.forEach(ca => {
                addCashAdvanceToTable(ca);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredCashAdvances.length / entriesPerPage);
            const startEntry = filteredCashAdvances.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredCashAdvances.length);
            
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredCashAdvances.length} entries`;
            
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
                        displayCashAdvances(allCashAdvances);
                    });
                    paginationNumbers.appendChild(pageBtn);
                }
            } else {
                const pageBtn1 = document.createElement('button');
                pageBtn1.className = 'pagination-number' + (currentPage === 1 ? ' active' : '');
                pageBtn1.textContent = '1';
                pageBtn1.addEventListener('click', function() {
                    currentPage = 1;
                    displayCashAdvances(allCashAdvances);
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
                        displayCashAdvances(allCashAdvances);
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
                    displayCashAdvances(allCashAdvances);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Update statistics
        function updateStatistics(data) {
            const pending = data.filter(ca => ca.status === 'Pending').length;
            const approved = data.filter(ca => ca.status === 'Approved').length;
            const released = data.filter(ca => ca.status === 'Released').length;
            const rejected = data.filter(ca => ca.status === 'Rejected').length;
            
            document.getElementById('pendingCount').textContent = pending;
            document.getElementById('approvedCount').textContent = approved;
            document.getElementById('releasedCount').textContent = released;
            document.getElementById('rejectedCount').textContent = rejected;
        }

        // Handle action buttons
        cashAdvanceTableBody.addEventListener('click', async function(e) {
            const viewBtn = e.target.closest('.btn-view');
            const approveBtn = e.target.closest('.btn-approve');
            const rejectBtn = e.target.closest('.btn-reject');
            const releaseBtn = e.target.closest('.btn-release');
            const deleteBtn = e.target.closest('.btn-delete');
            
            if (viewBtn) {
                const caId = viewBtn.getAttribute('data-ca-id');
                try {
                    const response = await fetch(`api/cash_advances.php?id=${caId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const ca = result.data;
                        
                        // Create simple modal
                        const modalHTML = `
                            <div class="modal-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 2000;">
                                <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; width: 90%; max-height: 80%; overflow-y: auto;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                        <h2 style="margin: 0; color: #333;">Cash Advance Details</h2>
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                                    </div>
                                    <div style="display: grid; gap: 15px;">
                                        <div><strong>CA ID:</strong> ${ca.cash_advance_id}</div>
                                        <div><strong>Borrower:</strong> ${ca.borrower_name}</div>
                                        <div><strong>Loan ID:</strong> ${ca.loan_id || 'N/A'}</div>
                                        <div><strong>Amount:</strong> ₱${formatNumber(ca.amount)}</div>
                                        <div><strong>Interest:</strong> ${ca.interest_rate}%</div>
                                        <div><strong>Total Amount:</strong> ₱${formatNumber(ca.total_amount)}</div>
                                        <div><strong>Request Date:</strong> ${ca.request_date}</div>
                                        <div><strong>Due Date:</strong> ${ca.due_date || 'N/A'}</div>
                                        <div><strong>Status:</strong> <span class="status-badge ${ca.status.toLowerCase()}">${ca.status}</span></div>
                                        ${ca.purpose ? `<div><strong>Purpose:</strong> ${ca.purpose}</div>` : ''}
                                        ${ca.approval_date ? `<div><strong>Approval Date:</strong> ${ca.approval_date}</div>` : ''}
                                        ${ca.release_date ? `<div><strong>Release Date:</strong> ${ca.release_date}</div>` : ''}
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
                        text: 'Error loading details.'
                    });
                }
            }
            
            if (approveBtn) {
                const caId = approveBtn.getAttribute('data-ca-id');
                const approveResult = await Swal.fire({
                    icon: 'question',
                    title: 'Approve Cash Advance?',
                    text: 'Approve this cash advance request?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, approve it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (approveResult.isConfirmed) {
                    try {
                        const response = await fetch('api/cash_advances.php', {
                            method: 'PUT',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({
                                cash_advance_id: caId,
                                status: 'Approved',
                                approved_by: 'Admin'
                            })
                        });
                        
                        const result = await response.json();
                        if (result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Approved!',
                                text: 'Cash advance approved!'
                            });
                            loadCashAdvances();
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error approving request.'
                        });
                    }
                }
            }
            
            if (rejectBtn) {
                const caId = rejectBtn.getAttribute('data-ca-id');
                const rejectResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Reject Cash Advance?',
                    text: 'Reject this cash advance request?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, reject it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (rejectResult.isConfirmed) {
                    try {
                        const response = await fetch('api/cash_advances.php', {
                            method: 'PUT',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({
                                cash_advance_id: caId,
                                status: 'Rejected'
                            })
                        });
                        
                        const result = await response.json();
                        if (result.success) {
                            Swal.fire({
                                icon: 'info',
                                title: 'Rejected',
                                text: 'Cash advance rejected.'
                            });
                            loadCashAdvances();
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error rejecting request.'
                        });
                    }
                }
            }
            
            if (releaseBtn) {
                const caId = releaseBtn.getAttribute('data-ca-id');
                const releaseResult = await Swal.fire({
                    icon: 'question',
                    title: 'Release Cash Advance?',
                    text: 'Mark this cash advance as released?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, release it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (releaseResult.isConfirmed) {
                    try {
                        const response = await fetch('api/cash_advances.php', {
                            method: 'PUT',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({
                                cash_advance_id: caId,
                                status: 'Released'
                            })
                        });
                        
                        const result = await response.json();
                        if (result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Released!',
                                text: 'Cash advance released!'
                            });
                            loadCashAdvances();
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error releasing cash advance.'
                        });
                    }
                }
            }
            
            if (deleteBtn) {
                const caId = deleteBtn.getAttribute('data-ca-id');
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete Cash Advance?',
                    text: 'Are you sure you want to delete this cash advance request?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    try {
                        const response = await fetch(`api/cash_advances.php?id=${caId}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        if (result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Cash advance deleted successfully!'
                            });
                            loadCashAdvances();
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting cash advance.'
                        });
                    }
                }
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayCashAdvances(allCashAdvances);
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
            initializePagination();
            loadLoans();
            loadCashAdvances();
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

