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
    <title>Loan Types - Lending Management System</title>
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
            <li class="active">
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
                    <h1>Loan Type Management</h1>
                    <p>Manage different types of loans offered</p>
                </div>
                <button class="btn btn-primary" id="addTypeBtn">
                    <i class="fas fa-plus"></i> Add New Type
                </button>
            </div>

            <!-- Loan Type Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Total Types</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Active Types</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Inactive Types</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Most Popular</p>
                    </div>
                </div>
            </div>

            <!-- Add Loan Type Form -->
            <div class="form-container" id="typeForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Add New Loan Type</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addTypeForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="typeID">
                                    <i class="fas fa-hashtag"></i> Type ID
                                </label>
                                <input type="text" id="typeID" name="typeID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="typeName">
                                    <i class="fas fa-tag"></i> Type Name
                                </label>
                                <input type="text" id="typeName" name="typeName" placeholder="Enter type name" required>
                            </div>

                            <div class="form-group">
                                <label for="category">
                                    <i class="fas fa-layer-group"></i> Category
                                </label>
                                <select id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Personal">Personal</option>
                                    <option value="Business">Business</option>
                                    <option value="Emergency">Emergency</option>
                                    <option value="Educational">Educational</option>
                                    <option value="Medical">Medical</option>
                                    <option value="Other">Other</option>
                                </select>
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

                            <div class="form-group">
                                <label for="requiresCollateral">
                                    <i class="fas fa-home"></i> Requires Collateral
                                </label>
                                <select id="requiresCollateral" name="requiresCollateral">
                                    <option value="No">No</option>
                                    <option value="Yes">Yes</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="processingTime">
                                    <i class="fas fa-hourglass-half"></i> Processing Time (Days)
                                </label>
                                <input type="number" id="processingTime" name="processingTime" placeholder="Enter processing days" min="1" value="1">
                            </div>

                            <div class="form-group full-width">
                                <label for="description">
                                    <i class="fas fa-align-left"></i> Description
                                </label>
                                <textarea id="description" name="description" rows="3" placeholder="Enter type description" required></textarea>
                            </div>

                            <div class="form-group full-width">
                                <label for="requirements">
                                    <i class="fas fa-list-check"></i> Requirements
                                </label>
                                <textarea id="requirements" name="requirements" rows="3" placeholder="Enter required documents/requirements"></textarea>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Type
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Loan Types List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <h3>Loan Types List</h3>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Search types...">
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Type ID</th>
                                    <th>Type Name</th>
                                    <th>Category</th>
                                    <th>Collateral</th>
                                    <th>Processing Time</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="typeTableBody">
                                <tr class="empty-state">
                                    <td colspan="8">
                                        <i class="fas fa-tags"></i>
                                        <p>No loan types added yet. Click "Add New Type" to get started.</p>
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
        const addTypeBtn = document.getElementById('addTypeBtn');
        const typeForm = document.getElementById('typeForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addTypeForm = document.getElementById('addTypeForm');
        const typeTableBody = document.getElementById('typeTableBody');
        const searchInput = document.getElementById('searchInput');

        let typeCounter = 1;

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

        // Show Add Type Form
        addTypeBtn.addEventListener('click', function() {
            typeForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            generateTypeID();
        });

        // Generate Type ID
        function generateTypeID() {
            const typeID = 'LT-' + String(typeCounter).padStart(4, '0');
            document.getElementById('typeID').value = typeID;
        }

        // Close Form Functions
        function closeForm() {
            typeForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addTypeForm.reset();
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        // Close form when clicking outside
        typeForm.addEventListener('click', function(e) {
            if (e.target === typeForm) {
                closeForm();
            }
        });

        // Handle Form Submit
        addTypeForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const typeID = document.getElementById('typeID').value;
            const typeName = document.getElementById('typeName').value;
            const category = document.getElementById('category').value;
            const requiresCollateral = document.getElementById('requiresCollateral').value;
            const processingTime = document.getElementById('processingTime').value;
            const description = document.getElementById('description').value;
            const status = document.getElementById('status').value;

            // Remove empty state if exists
            const emptyState = typeTableBody.querySelector('.empty-state');
            if (emptyState) {
                emptyState.remove();
            }

            // Truncate description if too long
            const shortDescription = description.length > 50 ? description.substring(0, 50) + '...' : description;

            // Add new row to table
            const newRow = document.createElement('tr');
            const statusClass = status === 'Active' ? 'active' : 'inactive';
            newRow.innerHTML = `
                <td><strong>${typeID}</strong></td>
                <td>${typeName}</td>
                <td><span class="badge badge-info">${category}</span></td>
                <td>${requiresCollateral}</td>
                <td>${processingTime} days</td>
                <td title="${description}">${shortDescription}</td>
                <td><span class="status-badge ${statusClass}">${status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;

            typeTableBody.appendChild(newRow);
            typeCounter++;
            updateStatistics();

            // Close form and reset
            closeForm();

            // Show success message
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Loan type added successfully!'
            });
        });

        // Handle action buttons (delegated event listener)
        typeTableBody.addEventListener('click', async function(e) {
            if (e.target.closest('.btn-delete')) {
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Delete Loan Type?',
                    text: 'Are you sure you want to delete this loan type?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    e.target.closest('tr').remove();
                    updateStatistics();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: 'Loan type deleted successfully!'
                    });
                    
                    // Check if table is empty and add empty state
                    if (typeTableBody.children.length === 0) {
                        typeTableBody.innerHTML = `
                            <tr class="empty-state">
                                <td colspan="8">
                                    <i class="fas fa-tags"></i>
                                    <p>No loan types added yet. Click "Add New Type" to get started.</p>
                                </td>
                            </tr>
                        `;
                    }
                }
            }

            if (e.target.closest('.btn-view')) {
                Swal.fire({
                    icon: 'info',
                    title: 'Coming Soon!',
                    text: 'View details feature coming soon!'
                });
            }

            if (e.target.closest('.btn-edit')) {
                Swal.fire({
                    icon: 'info',
                    title: 'Coming Soon!',
                    text: 'Edit feature coming soon!'
                });
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = typeTableBody.querySelectorAll('tr:not(.empty-state)');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Update statistics
        function updateStatistics() {
            const rows = typeTableBody.querySelectorAll('tr:not(.empty-state)');
            const totalTypes = rows.length;
            
            let activeTypes = 0;
            let inactiveTypes = 0;

            rows.forEach(row => {
                const cells = row.cells;
                const status = cells[6].textContent.trim();

                if (status === 'Active') {
                    activeTypes++;
                } else {
                    inactiveTypes++;
                }
            });

            const statCards = document.querySelectorAll('.stat-details h3');
            if (statCards[0]) statCards[0].textContent = totalTypes;
            if (statCards[1]) statCards[1].textContent = activeTypes;
            if (statCards[2]) statCards[2].textContent = inactiveTypes;
        }
        
        // Load data on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            loadLoanTypes();
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

