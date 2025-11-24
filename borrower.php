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
    <title>Borrowers - Lending Management System</title>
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
            <li class="active">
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
                <div>
                    <h1>Borrower Management</h1>
                    <p>Manage borrower information and loan history</p>
                </div>
                <button class="btn btn-primary" id="addBorrowerBtn">
                    <i class="fas fa-plus"></i> Add New Borrower
                </button>
            </div>

            <!-- Borrower Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Total Borrowers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>Active Borrowers</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-user-clock"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>With Pending Loans</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <div class="stat-details">
                        <h3>0</h3>
                        <p>With Overdue</p>
                    </div>
                </div>
            </div>

            <!-- Add Borrower Form -->
            <div class="form-container" id="borrowerForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Add New Borrower</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addBorrowerForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="borrowerID">
                                    <i class="fas fa-id-badge"></i> Borrower ID
                                </label>
                                <input type="text" id="borrowerID" name="borrowerID" placeholder="Auto-generated" readonly>
                            </div>

                            <div class="form-group">
                                <label for="accountNumber">
                                    <i class="fas fa-id-card"></i> Account Number
                                </label>
                                <select id="accountNumber" name="accountNumber" required>
                                    <option value="">Select Account Number</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="firstName">
                                    <i class="fas fa-user"></i> First Name
                                </label>
                                <input type="text" id="firstName" name="firstName" placeholder="Auto-filled from client" readonly>
                            </div>

                            <div class="form-group">
                                <label for="middleName">
                                    <i class="fas fa-user"></i> Middle Name
                                </label>
                                <input type="text" id="middleName" name="middleName" placeholder="Auto-filled from client" readonly>
                            </div>

                            <div class="form-group">
                                <label for="lastName">
                                    <i class="fas fa-user"></i> Last Name
                                </label>
                                <input type="text" id="lastName" name="lastName" placeholder="Auto-filled from client" readonly>
                            </div>

                            <div class="form-group">
                                <label for="contactNumber">
                                    <i class="fas fa-phone"></i> Contact Number
                                </label>
                                <input type="tel" id="contactNumber" name="contactNumber" placeholder="Auto-filled from client" readonly>
                            </div>

                            <div class="form-group full-width">
                                <label for="address">
                                    <i class="fas fa-map-marker-alt"></i> Complete Address
                                </label>
                                <textarea id="address" name="address" rows="2" placeholder="Auto-filled from client" readonly></textarea>
                            </div>

                           
                            <div class="form-separator">
                                <hr>
                                <span>Co-Maker Information</span>
                                <hr>
                            </div>


                            <div class="form-group">
                                <label for="coMakerFirstName">
                                    <i class="fas fa-user"></i> First Name
                                </label>
                                <input type="text" id="coMakerFirstName" name="coMakerFirstName" placeholder="Enter co-maker first name">
                            </div>

                            <div class="form-group">
                                <label for="coMakerMiddleName">
                                    <i class="fas fa-user"></i> Middle Name
                                </label>
                                <input type="text" id="coMakerMiddleName" name="coMakerMiddleName" placeholder="Enter co-maker middle name">
                            </div>

                            <div class="form-group">
                                <label for="coMakerLastName">
                                    <i class="fas fa-user"></i> Last Name
                                </label>
                                <input type="text" id="coMakerLastName" name="coMakerLastName" placeholder="Enter co-maker last name">
                            </div>

                            <div class="form-group">
                                <label for="coMakerContact">
                                    <i class="fas fa-phone"></i> Contact Number
                                </label>
                                <input type="tel" id="coMakerContact" name="coMakerContact" placeholder="09XX-XXX-XXXX">
                            </div>

                            <div class="form-group full-width">
                                <label for="coMakerAddress">
                                    <i class="fas fa-map-marker-alt"></i> Complete Address
                                </label>
                                <textarea id="coMakerAddress" name="coMakerAddress" rows="2" placeholder="Enter co-maker complete address"></textarea>
                            </div>

                            

                            
                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Borrower
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Borrowers List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Borrower List</h3>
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
                                <input type="text" id="searchInput" placeholder="Search borrowers...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Borrower ID</th>
                                    <th>Account No.</th>
                                    <th>Full Name</th>
                                    <th>Contact</th>
                                    <th>Address</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="borrowerTableBody">
                                <tr class="empty-state">
                                    <td colspan="7">
                                        <i class="fas fa-user-tie"></i>
                                        <p>No borrowers added yet. Click "Add New Borrower" to get started.</p>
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
        const addBorrowerBtn = document.getElementById('addBorrowerBtn');
        const borrowerForm = document.getElementById('borrowerForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addBorrowerForm = document.getElementById('addBorrowerForm');
        const borrowerTableBody = document.getElementById('borrowerTableBody');
        const searchInput = document.getElementById('searchInput');

        let clients = [];
        let isEditMode = false;
        let editingBorrowerId = null;

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allBorrowers = [];
        let filteredBorrowers = [];

        // Load borrowers and clients on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            initializePagination();
            loadClients();
            loadBorrowers();
        });

        // Load clients for dropdown
        async function loadClients() {
            try {
                const response = await fetch('api/clients.php');
                const result = await response.json();
                
                if (result.success && result.data.length > 0) {
                    clients = result.data;
                    populateAccountDropdown();
                }
            } catch (error) {
                console.error('Error loading clients:', error);
            }
        }

        // Populate account number dropdown
        function populateAccountDropdown() {
            const accountSelect = document.getElementById('accountNumber');
            accountSelect.innerHTML = '<option value="">Select Account Number</option>';
            
            clients.forEach(client => {
                const option = document.createElement('option');
                option.value = client.account_number;
                option.textContent = client.account_number; // Display account number only
                option.dataset.client = JSON.stringify(client);
                accountSelect.appendChild(option);
            });
        }

        // Auto-fill client information when account is selected
        document.getElementById('accountNumber').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const client = JSON.parse(selectedOption.dataset.client);
                
                // Fill borrower information from client
                document.getElementById('firstName').value = client.first_name;
                document.getElementById('middleName').value = client.middle_name || '';
                document.getElementById('lastName').value = client.last_name;
                document.getElementById('contactNumber').value = client.contact_number;
                document.getElementById('address').value = client.address;
            } else {
                // Clear fields if no account selected
                document.getElementById('firstName').value = '';
                document.getElementById('middleName').value = '';
                document.getElementById('lastName').value = '';
                document.getElementById('contactNumber').value = '';
                document.getElementById('address').value = '';
            }
        });

        // Initialize pagination
        function initializePagination() {
            // Show table footer
            document.getElementById('tableFooter').style.display = 'flex';
            
            // Event listeners for pagination
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayBorrowers(allBorrowers);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayBorrowers(allBorrowers);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredBorrowers.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayBorrowers(allBorrowers);
                }
            });
        }

        // Display borrowers with pagination
        function displayBorrowers(borrowers) {
            allBorrowers = borrowers;
            
            // Apply search filter
            const searchTerm = searchInput.value.toLowerCase();
            filteredBorrowers = borrowers.filter(borrower => {
                const fullName = `${borrower.first_name} ${borrower.middle_name ? borrower.middle_name + ' ' : ''}${borrower.last_name}`;
                return borrower.borrower_id.toLowerCase().includes(searchTerm) ||
                       borrower.account_number.toLowerCase().includes(searchTerm) ||
                       fullName.toLowerCase().includes(searchTerm) ||
                       borrower.contact_number.toLowerCase().includes(searchTerm) ||
                       borrower.address.toLowerCase().includes(searchTerm);
            });
            
            borrowerTableBody.innerHTML = '';
            
            if (filteredBorrowers.length === 0) {
                borrowerTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="7">
                            <i class="fas fa-user-tie"></i>
                            <p>No borrowers found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedBorrowers = filteredBorrowers.slice(startIndex, endIndex);
            
            paginatedBorrowers.forEach(borrower => {
                addBorrowerToTable(borrower);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredBorrowers.length / entriesPerPage);
            const startEntry = filteredBorrowers.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredBorrowers.length);
            
            // Update entries display
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredBorrowers.length} entries`;
            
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
                        displayBorrowers(allBorrowers);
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
                    displayBorrowers(allBorrowers);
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
                        displayBorrowers(allBorrowers);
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
                    displayBorrowers(allBorrowers);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Load all borrowers from database
        async function loadBorrowers() {
            try {
                const response = await fetch('api/borrowers.php');
                const result = await response.json();
                
                if (result.success) {
                    displayBorrowers(result.data || []);
                    updateStatistics();
                }
            } catch (error) {
                console.error('Error loading borrowers:', error);
            }
        }

        // Add borrower to table
        function addBorrowerToTable(borrower) {
            const newRow = document.createElement('tr');
            const fullName = `${borrower.first_name} ${borrower.middle_name ? borrower.middle_name + ' ' : ''}${borrower.last_name}`;
            
            newRow.innerHTML = `
                <td><strong>${borrower.borrower_id}</strong></td>
                <td>${borrower.account_number}</td>
                <td>${fullName}</td>
                <td>${borrower.contact_number}</td>
                <td>${borrower.address}</td>
                <td><span class="status-badge ${borrower.status.toLowerCase()}">${borrower.status}</span></td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View Details" data-borrower-id="${borrower.borrower_id}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-edit" title="Edit" data-borrower-id="${borrower.borrower_id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Delete" data-borrower-id="${borrower.borrower_id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            
            borrowerTableBody.appendChild(newRow);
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

        // Show Add Borrower Form
        addBorrowerBtn.addEventListener('click', async function() {
            isEditMode = false;
            editingBorrowerId = null;
            document.querySelector('.form-header h2').textContent = 'Add New Borrower';
            document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Borrower';
            addBorrowerForm.reset();
            
            borrowerForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Generate Borrower ID
            try {
                const response = await fetch('api/borrowers.php');
                const result = await response.json();
                const count = result.success ? result.data.length + 1 : 1;
                const borrowerId = 'BRW-' + String(count).padStart(5, '0');
                document.getElementById('borrowerID').value = borrowerId;
            } catch (error) {
                console.error('Error generating borrower ID:', error);
            }
        });

        // Close Form Functions
        function closeForm() {
            borrowerForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addBorrowerForm.reset();
            isEditMode = false;
            editingBorrowerId = null;
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        // Close form when clicking outside
        borrowerForm.addEventListener('click', function(e) {
            if (e.target === borrowerForm) {
                closeForm();
            }
        });

        // Handle Form Submit
        addBorrowerForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form data
            const borrowerID = document.getElementById('borrowerID').value;
            const accountNumber = document.getElementById('accountNumber').value;
            const firstName = document.getElementById('firstName').value;
            const middleName = document.getElementById('middleName').value;
            const lastName = document.getElementById('lastName').value;
            const contactNumber = document.getElementById('contactNumber').value;
            const address = document.getElementById('address').value;
            
            // Co-Maker information
            const coMakerFirstName = document.getElementById('coMakerFirstName').value;
            const coMakerMiddleName = document.getElementById('coMakerMiddleName').value;
            const coMakerLastName = document.getElementById('coMakerLastName').value;
            const coMakerContact = document.getElementById('coMakerContact').value;
            const coMakerAddress = document.getElementById('coMakerAddress').value;

            // Prepare data for API
            const borrowerData = {
                borrower_id: borrowerID,
                account_number: accountNumber,
                first_name: firstName,
                middle_name: middleName,
                last_name: lastName,
                contact_number: contactNumber,
                address: address,
                co_maker_first_name: coMakerFirstName,
                co_maker_middle_name: coMakerMiddleName,
                co_maker_last_name: coMakerLastName,
                co_maker_contact: coMakerContact,
                co_maker_address: coMakerAddress,
                status: 'Active'
            };

            try {
                if (isEditMode) {
                    // Update existing borrower
                    const response = await fetch('api/borrowers.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(borrowerData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Close form and reset
                        closeForm();

                        // Reload borrowers to refresh table with pagination
                        loadBorrowers();

                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Borrower updated successfully!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error updating borrower: ' + result.error
                        });
                    }
                } else {
                    // Add new borrower
                    const response = await fetch('api/borrowers.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(borrowerData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Close form and reset
                        closeForm();

                        // Reload borrowers to refresh table with pagination
                        loadBorrowers();

                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Borrower added successfully to database!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error saving borrower: ' + result.error
                        });
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error saving borrower to database. Please try again.'
                });
            }
        });

        // Handle action buttons (delegated event listener)
        borrowerTableBody.addEventListener('click', async function(e) {
            const deleteBtn = e.target.closest('.btn-delete');
            const viewBtn = e.target.closest('.btn-view');
            const editBtn = e.target.closest('.btn-edit');
            
            if (deleteBtn) {
                const borrowerId = deleteBtn.getAttribute('data-borrower-id');
                
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'Are you sure you want to delete this borrower?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    try {
                        const response = await fetch(`api/borrowers.php?id=${borrowerId}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            // Reload borrowers to refresh table with pagination
                            loadBorrowers();
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Borrower deleted successfully!'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting borrower: ' + result.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting borrower. Please try again.'
                        });
                    }
                }
            }

            if (viewBtn) {
                const borrowerId = viewBtn.getAttribute('data-borrower-id');
                try {
                    const response = await fetch(`api/borrowers.php?id=${borrowerId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const borrower = result.data;
                        const fullName = `${borrower.first_name} ${borrower.middle_name ? borrower.middle_name + ' ' : ''}${borrower.last_name}`;
                        const coMakerName = borrower.co_maker_first_name ? 
                            `${borrower.co_maker_first_name} ${borrower.co_maker_middle_name ? borrower.co_maker_middle_name + ' ' : ''}${borrower.co_maker_last_name}` : 
                            'N/A';
                        
                        // Create simple modal
                        const modal = `
                            <div class="modal-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 2000;">
                                <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; max-width: 700px; width: 90%; max-height: 80%; overflow-y: auto;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                        <h2 style="margin: 0; color: #333;">Borrower Details</h2>
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                                    </div>
                                    <div style="display: grid; gap: 15px;">
                                        <div><strong>Borrower ID:</strong> ${borrower.borrower_id}</div>
                                        <div><strong>Account Number:</strong> ${borrower.account_number}</div>
                                        <div><strong>Full Name:</strong> ${fullName}</div>
                                        <div><strong>Contact:</strong> ${borrower.contact_number}</div>
                                        <div><strong>Address:</strong> ${borrower.address}</div>
                                        <hr style="margin: 10px 0; border: 1px solid #ddd;">
                                        <h3 style="margin: 0 0 10px 0; color: #333;">Co-Maker Information</h3>
                                        <div><strong>Name:</strong> ${coMakerName}</div>
                                        <div><strong>Contact:</strong> ${borrower.co_maker_contact || 'N/A'}</div>
                                        <div><strong>Address:</strong> ${borrower.co_maker_address || 'N/A'}</div>
                                        <hr style="margin: 10px 0; border: 1px solid #ddd;">
                                        <div><strong>Status:</strong> ${borrower.status}</div>
                                        <div><strong>Created:</strong> ${new Date(borrower.created_at).toLocaleDateString()}</div>
                                    </div>
                                    <div style="margin-top: 20px; text-align: right;">
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Close</button>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        document.body.insertAdjacentHTML('beforeend', modal);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading borrower details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading borrower details. Please try again.'
                    });
                }
            }

            if (editBtn) {
                const borrowerId = editBtn.getAttribute('data-borrower-id');
                try {
                    const response = await fetch(`api/borrowers.php?id=${borrowerId}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const borrower = result.data;
                        
                        // Set edit mode
                        isEditMode = true;
                        editingBorrowerId = borrowerId;
                        
                        // Update form title and button
                        document.querySelector('.form-header h2').textContent = 'Edit Borrower';
                        document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Update Borrower';
                        
                        // Fill form with borrower data
                        document.getElementById('borrowerID').value = borrower.borrower_id;
                        document.getElementById('accountNumber').value = borrower.account_number;
                        document.getElementById('firstName').value = borrower.first_name;
                        document.getElementById('middleName').value = borrower.middle_name || '';
                        document.getElementById('lastName').value = borrower.last_name;
                        document.getElementById('contactNumber').value = borrower.contact_number;
                        document.getElementById('address').value = borrower.address;
                        
                        // Fill co-maker data
                        document.getElementById('coMakerFirstName').value = borrower.co_maker_first_name || '';
                        document.getElementById('coMakerMiddleName').value = borrower.co_maker_middle_name || '';
                        document.getElementById('coMakerLastName').value = borrower.co_maker_last_name || '';
                        document.getElementById('coMakerContact').value = borrower.co_maker_contact || '';
                        document.getElementById('coMakerAddress').value = borrower.co_maker_address || '';
                        
                        // Show form
                        borrowerForm.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading borrower details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading borrower details. Please try again.'
                    });
                }
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayBorrowers(allBorrowers);
        });

        // Update statistics
        function updateStatistics() {
            const totalBorrowers = allBorrowers.length;
            const activeBorrowers = allBorrowers.filter(b => b.status === 'Active').length;
            const statCards = document.querySelectorAll('.stat-details h3');
            if (statCards[0]) statCards[0].textContent = totalBorrowers;
            if (statCards[1]) statCards[1].textContent = activeBorrowers;
        }
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>
