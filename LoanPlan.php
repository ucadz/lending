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
    <title>Loan Plans - Lending Management System</title>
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
            <li class="active">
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
                    <h1>Loan Plan Management</h1>
                    <p>Manage loan plans with different terms and interest rates</p>
                </div>
                <button class="btn btn-primary" id="addPlanBtn">
                    <i class="fas fa-plus"></i> Add New Plan
                </button>
            </div>

            <!-- Loan Plan Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Total Plans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Active Plans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0%</h3>
                        <p>Avg Interest Rate</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-calendar"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Avg Terms (Months)</p>
                    </div>
                </div>
            </div>

            <!-- Add Loan Plan Form -->
            <div class="form-container" id="planForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Add New Loan Plan</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addPlanForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="planID">
                                    <i class="fas fa-hashtag"></i> Plan ID
                                </label>
                                <input type="text" id="planID" name="planID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="planName">
                                    <i class="fas fa-file-signature"></i> Plan Name
                                </label>
                                <input type="text" id="planName" name="planName" placeholder="Enter plan name" required>
                            </div>

                            <div class="form-group">
                                <label for="months">
                                    <i class="fas fa-calendar-alt"></i> Payment Terms (Months)
                                </label>
                                <input type="number" id="months" name="months" placeholder="Enter number of months" min="1" required>
                            </div>

                            <div class="form-group">
                                <label for="interestRate">
                                    <i class="fas fa-percent"></i> Interest Rate (% per month)
                                </label>
                                <input type="number" id="interestRate" name="interestRate" placeholder="Enter interest rate" step="0.01" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="paymentFrequency">
                                    <i class="fas fa-calendar-check"></i> Payment Frequency
                                </label>
                                <select id="paymentFrequency" name="paymentFrequency" required>
                                    <option value="monthly">Monthly</option>
                                    <option value="quincena">Quincena (Every 15 days)</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="interestType">
                                    <i class="fas fa-calculator"></i> Interest Type
                                </label>
                                <select id="interestType" name="interestType" required>
                                    <option value="fixed">Fixed Interest</option>
                                    <option value="diminishing">Diminishing Balance</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="minAmount">
                                    <i class="fas fa-money-bill"></i> Minimum Amount
                                </label>
                                <input type="number" id="minAmount" name="minAmount" placeholder="Enter minimum amount" step="0.01" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="maxAmount">
                                    <i class="fas fa-money-bill-wave"></i> Maximum Amount
                                </label>
                                <input type="number" id="maxAmount" name="maxAmount" placeholder="Enter maximum amount" step="0.01" min="0" required>
                            </div>

                            <div class="form-group">
                                <label for="status">
                                    <i class="fas fa-toggle-on"></i> Status
                                </label>
                                <select id="status" name="status" required>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label for="description">
                                    <i class="fas fa-align-left"></i> Description
                                </label>
                                <textarea id="description" name="description" rows="3" placeholder="Enter plan description"></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Plan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Loan Plans List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            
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
                            <h3>Loan Plans List</h3>
                        </div>
                        <div class="table-header-controls">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" placeholder="Search plans...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Plan ID</th>
                                    <th>Plan Name</th>
                                    <th>Months</th>
                                    <th>Interest Rate</th>
                                    <th>Payment Frequency</th>
                                    <th>Interest Type</th>
                                    <th>Min Amount</th>
                                    <th>Max Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="planTableBody">
                                <tr class="empty-state">
                                    <td colspan="10">
                                        <i class="fas fa-clipboard-list"></i>
                                        <p>No loan plans added yet. Click "Add New Plan" to get started.</p>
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
        const addPlanBtn = document.getElementById('addPlanBtn');
        const planForm = document.getElementById('planForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addPlanForm = document.getElementById('addPlanForm');
        const planTableBody = document.getElementById('planTableBody');
        const searchInput = document.getElementById('searchInput');

        let planCounter = 1;
        let loanPlans = [];

        // Load loan plans from database
        async function loadLoanPlans() {
            try {
                const response = await fetch('api/loan_plans.php');
                const result = await response.json();
                
                if (result.success) {
                    displayLoanPlans(result.data);
                    updateStatistics();
                } else {
                    console.error('Error loading loan plans:', result.error);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
        
        // Load loan plans on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            initializePagination();
            loadLoanPlans();
        });



        // View plan details function
        function viewPlanDetails(planID, planName, months, interestRate, paymentFrequency, interestType, minAmount, maxAmount, description) {
            const frequencyDisplay = paymentFrequency === 'quincena' ? 'Every 15 days (Quincena)' : 'Monthly';
            const interestTypeDisplay = interestType === 'diminishing' ? 'Diminishing Balance' : 'Fixed Interest';
            const modal = `
                <div class="modal-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 1000;">
                    <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; width: 90%; max-height: 80%; overflow-y: auto;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h2 style="margin: 0; color: #333;">Plan Details</h2>
                            <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                        </div>
                        <div style="display: grid; gap: 15px;">
                            <div><strong>Plan ID:</strong> ${planID}</div>
                            <div><strong>Plan Name:</strong> ${planName}</div>
                            <div><strong>Terms:</strong> ${months} months</div>
                            <div><strong>Interest Rate:</strong> ${interestRate}% per month</div>
                            <div><strong>Payment Frequency:</strong> ${frequencyDisplay}</div>
                            <div><strong>Interest Type:</strong> ${interestTypeDisplay}</div>
                            <div><strong>Minimum Amount:</strong> ₱${minAmount.toLocaleString()}</div>
                            <div><strong>Maximum Amount:</strong> ₱${maxAmount.toLocaleString()}</div>
                            <div><strong>Description:</strong> ${description}</div>
                        </div>
                        <div style="margin-top: 20px; text-align: right;">
                            <button onclick="this.closest('.modal-overlay').remove()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Close</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modal);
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

        // Show Add Plan Form
        addPlanBtn.addEventListener('click', function() {
            planForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            generatePlanID();
        });

        // Generate Plan ID
        function generatePlanID() {
            const planID = 'LP-' + String(planCounter).padStart(4, '0');
            document.getElementById('planID').value = planID;
        }

        // Close Form Functions
        function closeForm() {
            planForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addPlanForm.reset();
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        // Close form when clicking outside
        planForm.addEventListener('click', function(e) {
            if (e.target === planForm) {
                closeForm();
            }
        });

        // Handle Form Submit
        addPlanForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form data
            const planName = document.getElementById('planName').value;
            const months = document.getElementById('months').value;
            const interestRate = document.getElementById('interestRate').value;
            const paymentFrequency = document.getElementById('paymentFrequency').value;
            const interestType = document.getElementById('interestType').value;
            const minAmount = parseFloat(document.getElementById('minAmount').value);
            const maxAmount = parseFloat(document.getElementById('maxAmount').value);
            const status = document.getElementById('status').value;
            const description = document.getElementById('description').value;

            try {
                const response = await fetch('api/loan_plans.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        plan_name: planName,
                        months: months,
                        interest_rate: interestRate,
                        payment_frequency: paymentFrequency,
                        interest_type: interestType,
                        min_amount: minAmount,
                        max_amount: maxAmount,
                        status: status,
                        description: description
                    })
                });

                const result = await response.json();
                
                if (result.success) {
                    // Close form and reset
                    closeForm();
                    
                    // Reload loan plans
                    loadLoanPlans();
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Loan plan added successfully!'
                    });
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
                    text: 'Error adding loan plan'
                });
            }
        });

        // Delete loan plan function
        async function deletePlan(id) {
            const deleteResult = await Swal.fire({
                icon: 'warning',
                title: 'Delete Loan Plan?',
                text: 'Are you sure you want to delete this loan plan?',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            });
            
            if (deleteResult.isConfirmed) {
                try {
                    const response = await fetch(`api/loan_plans.php?id=${id}`, {
                        method: 'DELETE'
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        // Reload loan plans
                        loadLoanPlans();
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Loan plan deleted successfully!'
                        });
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
                        text: 'Error deleting loan plan'
                    });
                }
            }
        }

        // Edit loan plan function (placeholder for now)
        function editPlan(id) {
            Swal.fire({
                icon: 'info',
                title: 'Coming Soon!',
                text: 'Edit feature coming soon!'
            });
        }

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allPlans = [];
        let filteredPlans = [];

        // Initialize pagination
        function initializePagination() {
            // Show table footer
            document.getElementById('tableFooter').style.display = 'flex';
            
            // Event listeners for pagination
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayLoanPlans(allPlans);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayLoanPlans(allPlans);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredPlans.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayLoanPlans(allPlans);
                }
            });
        }

        // Display loan plans with pagination
        function displayLoanPlans(plans) {
            allPlans = plans;
            
            // Apply search filter
            const searchTerm = searchInput.value.toLowerCase();
            filteredPlans = plans.filter(plan => {
                return plan.plan_name.toLowerCase().includes(searchTerm) ||
                       plan.plan_id.toLowerCase().includes(searchTerm) ||
                       plan.interest_type.toLowerCase().includes(searchTerm) ||
                       plan.payment_frequency.toLowerCase().includes(searchTerm);
            });
            
            planTableBody.innerHTML = '';
            
            if (filteredPlans.length === 0) {
                planTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="10">
                            <i class="fas fa-clipboard-list"></i>
                            <p>No loan plans found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedPlans = filteredPlans.slice(startIndex, endIndex);
            
            paginatedPlans.forEach(plan => {
                const frequencyDisplay = plan.payment_frequency === 'quincena' ? 'Every 15 days' : 'Monthly';
                const interestTypeDisplay = plan.interest_type === 'diminishing' ? 'Diminishing Balance' : 'Fixed Interest';
                const statusClass = plan.status === 'Active' ? 'active' : 'inactive';
                
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><strong>${plan.plan_id}</strong></td>
                    <td>${plan.plan_name}</td>
                    <td>${plan.months} months</td>
                    <td>${plan.interest_rate}%</td>
                    <td><span class="frequency-badge ${plan.payment_frequency}">${frequencyDisplay}</span></td>
                    <td><span class="interest-type-badge ${plan.interest_type}">${interestTypeDisplay}</span></td>
                    <td>₱${parseFloat(plan.min_amount).toLocaleString()}</td>
                    <td>₱${parseFloat(plan.max_amount).toLocaleString()}</td>
                    <td><span class="status-badge ${statusClass}">${plan.status}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-icon btn-view" title="View Details" onclick="viewPlanDetails('${plan.plan_id}', '${plan.plan_name}', ${plan.months}, ${plan.interest_rate}, '${plan.payment_frequency}', '${plan.interest_type}', ${plan.min_amount}, ${plan.max_amount}, '${plan.description}')">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn-icon btn-edit" title="Edit" onclick="editPlan(${plan.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn-icon btn-delete" title="Delete" onclick="deletePlan(${plan.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                planTableBody.appendChild(row);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredPlans.length / entriesPerPage);
            const startEntry = filteredPlans.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredPlans.length);
            
            // Update entries display
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredPlans.length} entries`;
            
            // Update pagination buttons
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;
            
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
                        displayLoanPlans(allPlans);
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
                    displayLoanPlans(allPlans);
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
                        displayLoanPlans(allPlans);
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
                    displayLoanPlans(allPlans);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayLoanPlans(allPlans);
        });

        // Update statistics
        async function updateStatistics() {
            try {
                const response = await fetch('api/loan_plans.php');
                const result = await response.json();
                
                if (result.success) {
                    const plans = result.data;
                    const totalPlans = plans.length;
                    
                    let activePlans = 0;
                    let totalInterest = 0;
                    let totalMonths = 0;

                    plans.forEach(plan => {
                        if (plan.status === 'Active') activePlans++;
                        totalInterest += parseFloat(plan.interest_rate);
                        totalMonths += parseInt(plan.months);
                    });

                    const avgInterest = totalPlans > 0 ? (totalInterest / totalPlans).toFixed(2) : 0;
                    const avgMonths = totalPlans > 0 ? Math.round(totalMonths / totalPlans) : 0;

                    const statCards = document.querySelectorAll('.stat-details h3');
                    if (statCards[0]) statCards[0].textContent = totalPlans;
                    if (statCards[1]) statCards[1].textContent = activePlans;
                    if (statCards[2]) statCards[2].textContent = avgInterest + '%';
                    if (statCards[3]) statCards[3].textContent = avgMonths;
                }
            } catch (error) {
                console.error('Error updating statistics:', error);
            }
        }
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

