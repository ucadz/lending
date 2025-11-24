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
    <title>Clients - Lending Management System</title>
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
            <li class="active">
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
                <h1>Client Management</h1>
                <button class="btn btn-primary" id="addClientBtn">
                    <i class="fas fa-plus"></i> Add New Client
                </button>
            </div>

            <!-- Add Client Form -->
            <div class="form-container" id="clientForm" style="display: none;">
                <div class="form-card">
                    <div class="form-header">
                        <h2>Add New Client</h2>
                        <button class="close-btn" id="closeFormBtn">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <form id="addClientForm">
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="accountNumber">
                                    <i class="fas fa-id-card"></i> Account Number
                                </label>
                                <input type="text" id="accountNumber" name="accountNumber" placeholder="Enter account number" required>
                            </div>

                            <div class="form-group">
                                <label for="firstName">
                                    <i class="fas fa-user"></i> First Name
                                </label>
                                <input type="text" id="firstName" name="firstName" placeholder="Enter first name" required>
                            </div>

                            <div class="form-group">
                                <label for="middleName">
                                    <i class="fas fa-user"></i> Middle Name
                                </label>
                                <input type="text" id="middleName" name="middleName" placeholder="Enter middle name">
                            </div>

                            <div class="form-group">
                                <label for="lastName">
                                    <i class="fas fa-user"></i> Last Name
                                </label>
                                <input type="text" id="lastName" name="lastName" placeholder="Enter last name" required>
                            </div>

                            <div class="form-group">
                                <label for="contactNumber">
                                    <i class="fas fa-phone"></i> Contact Number
                                </label>
                                <input type="tel" id="contactNumber" name="contactNumber" placeholder="09XX-XXX-XXXX" required>
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i> Email
                                </label>
                                <input type="email" id="email" name="email" placeholder="Enter email address">
                            </div>

                            <div class="form-group full-width">
                                <label for="address">
                                    <i class="fas fa-map-marker-alt"></i> Address
                                </label>
                                <textarea id="address" name="address" rows="3" placeholder="Enter complete address" required></textarea>
                            </div>

                        </div>

                        <div class="form-actions">
                            <button type="button" class="btn btn-secondary" id="cancelBtn">
                                <i class="fas fa-times"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Client
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Clients List -->
            <div class="table-container">
                <div class="table-card">
                    <div class="table-header">
                        <div class="table-header-left">
                            <h3>Client List</h3>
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
                                <input type="text" id="searchInput" placeholder="Search clients...">
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Account No.</th>
                                    <th>Full Name</th>
                                    <th>Address</th>
                                    <th>Contact Number</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="clientTableBody">
                                <tr class="empty-state">
                                    <td colspan="6">
                                        <i class="fas fa-users"></i>
                                        <p>No clients added yet. Click "Add New Client" to get started.</p>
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
        const addClientBtn = document.getElementById('addClientBtn');
        const clientForm = document.getElementById('clientForm');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        const addClientForm = document.getElementById('addClientForm');
        const clientTableBody = document.getElementById('clientTableBody');
        const searchInput = document.getElementById('searchInput');

        let isEditMode = false;
        let editingAccountNumber = null;

        // Pagination variables
        let currentPage = 1;
        let entriesPerPage = 10;
        let allClients = [];
        let filteredClients = [];

        // Load clients on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeAuth();
            initializePagination();
            loadClients();
        });

        // Initialize pagination
        function initializePagination() {
            // Show table footer
            document.getElementById('tableFooter').style.display = 'flex';
            
            // Event listeners for pagination
            document.getElementById('entriesPerPage').addEventListener('change', function(e) {
                entriesPerPage = parseInt(e.target.value);
                currentPage = 1;
                displayClients(allClients);
            });
            
            document.getElementById('prevBtn').addEventListener('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    displayClients(allClients);
                }
            });
            
            document.getElementById('nextBtn').addEventListener('click', function() {
                const totalPages = Math.ceil(filteredClients.length / entriesPerPage);
                if (currentPage < totalPages) {
                    currentPage++;
                    displayClients(allClients);
                }
            });
        }

        // Display clients with pagination
        function displayClients(clients) {
            allClients = clients;
            
            // Apply search filter
            const searchTerm = searchInput.value.toLowerCase();
            filteredClients = clients.filter(client => {
                const fullName = `${client.first_name} ${client.middle_name ? client.middle_name + ' ' : ''}${client.last_name}`;
                return fullName.toLowerCase().includes(searchTerm) ||
                       client.account_number.toLowerCase().includes(searchTerm) ||
                       client.contact_number.toLowerCase().includes(searchTerm) ||
                       (client.email && client.email.toLowerCase().includes(searchTerm));
            });
            
            clientTableBody.innerHTML = '';
            
            if (filteredClients.length === 0) {
                clientTableBody.innerHTML = `
                    <tr class="empty-state">
                        <td colspan="6">
                            <i class="fas fa-users"></i>
                            <p>No clients found.</p>
                        </td>
                    </tr>
                `;
                updatePaginationInfo();
                return;
            }
            
            // Calculate pagination
            const startIndex = (currentPage - 1) * entriesPerPage;
            const endIndex = startIndex + entriesPerPage;
            const paginatedClients = filteredClients.slice(startIndex, endIndex);
            
            paginatedClients.forEach(client => {
                addClientToTable(client);
            });
            
            updatePaginationInfo();
        }

        // Update pagination info and buttons
        function updatePaginationInfo() {
            const totalPages = Math.ceil(filteredClients.length / entriesPerPage);
            const startEntry = filteredClients.length === 0 ? 0 : (currentPage - 1) * entriesPerPage + 1;
            const endEntry = Math.min(currentPage * entriesPerPage, filteredClients.length);
            
            // Update entries display
            document.getElementById('entriesDisplay').textContent = 
                `Showing ${startEntry} to ${endEntry} of ${filteredClients.length} entries`;
            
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
                        displayClients(allClients);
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
                    displayClients(allClients);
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
                        displayClients(allClients);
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
                    displayClients(allClients);
                });
                paginationNumbers.appendChild(pageBtnLast);
            }
        }

        // Load all clients from database
        async function loadClients() {
            try {
                const response = await fetch('api/clients.php');
                const result = await response.json();
                
                if (result.success) {
                    displayClients(result.data || []);
                }
            } catch (error) {
                console.error('Error loading clients:', error);
            }
        }

        // Add client to table
        function addClientToTable(client) {
            const newRow = document.createElement('tr');
            const fullName = `${client.first_name} ${client.middle_name ? client.middle_name + ' ' : ''}${client.last_name}`;
            
            newRow.innerHTML = `
                <td><strong>${client.account_number}</strong></td>
                <td>${fullName}</td>
                <td>${client.address}</td>
                <td>${client.contact_number}</td>
                <td>${client.email || 'N/A'}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-icon btn-view" title="View" data-account="${client.account_number}">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-icon btn-edit" title="Edit" data-account="${client.account_number}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn-icon btn-delete" title="Delete" data-account="${client.account_number}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            
            clientTableBody.appendChild(newRow);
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

        // Show Add Client Form
        addClientBtn.addEventListener('click', function() {
            isEditMode = false;
            editingAccountNumber = null;
            document.querySelector('.form-header h2').textContent = 'Add New Client';
            document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Save Client';
            addClientForm.reset();
            clientForm.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });

        // Close Form
        function closeForm() {
            clientForm.style.display = 'none';
            document.body.style.overflow = 'auto';
            addClientForm.reset();
            isEditMode = false;
            editingAccountNumber = null;
        }

        closeFormBtn.addEventListener('click', closeForm);
        cancelBtn.addEventListener('click', closeForm);

        // Close form when clicking outside
        clientForm.addEventListener('click', function(e) {
            if (e.target === clientForm) {
                closeForm();
            }
        });

        // Handle Form Submit
        addClientForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            // Get form data
            const accountNumber = document.getElementById('accountNumber').value;
            const firstName = document.getElementById('firstName').value;
            const middleName = document.getElementById('middleName').value;
            const lastName = document.getElementById('lastName').value;
            const contactNumber = document.getElementById('contactNumber').value;
            const email = document.getElementById('email').value;
            const address = document.getElementById('address').value;

            // Prepare data for API
            const clientData = {
                account_number: accountNumber,
                first_name: firstName,
                middle_name: middleName,
                last_name: lastName,
                contact_number: contactNumber,
                email: email,
                address: address,
                status: 'Active'
            };

            try {
                if (isEditMode) {
                    // Update existing client
                    const response = await fetch('api/clients.php', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(clientData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Close form and reset
                        closeForm();

                        // Reload clients to refresh table with pagination
                        loadClients();

                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Client updated successfully!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error updating client: ' + result.error
                        });
                    }
                } else {
                    // Add new client
                    const response = await fetch('api/clients.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(clientData)
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Remove empty state if exists
                        const emptyState = clientTableBody.querySelector('.empty-state');
                        if (emptyState) {
                            emptyState.remove();
                        }

                        // Add client to table
                        addClientToTable({
                            account_number: accountNumber,
                            first_name: firstName,
                            middle_name: middleName,
                            last_name: lastName,
                            contact_number: contactNumber,
                            email: email,
                            address: address
                        });

                        // Close form and reset
                        closeForm();

                        // Show success message
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Client added successfully to database!'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error saving client: ' + result.error
                        });
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error saving client to database. Please try again.'
                });
            }
        });

        // Handle action buttons (delegated event listener)
        clientTableBody.addEventListener('click', async function(e) {
            const deleteBtn = e.target.closest('.btn-delete');
            const viewBtn = e.target.closest('.btn-view');
            const editBtn = e.target.closest('.btn-edit');
            
            if (deleteBtn) {
                const accountNumber = deleteBtn.getAttribute('data-account');
                
                const deleteResult = await Swal.fire({
                    icon: 'warning',
                    title: 'Are you sure?',
                    text: 'Are you sure you want to delete this client?',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                });
                
                if (deleteResult.isConfirmed) {
                    try {
                        const response = await fetch(`api/clients.php?id=${accountNumber}`, {
                            method: 'DELETE'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            // Reload clients to refresh table with pagination
                            loadClients();
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: 'Client deleted successfully!'
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Error deleting client: ' + result.error
                            });
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error deleting client. Please try again.'
                        });
                    }
                }
            }

            if (viewBtn) {
                const accountNumber = viewBtn.getAttribute('data-account');
                try {
                    const response = await fetch(`api/clients.php?id=${accountNumber}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const client = result.data;
                        const fullName = `${client.first_name} ${client.middle_name ? client.middle_name + ' ' : ''}${client.last_name}`;
                        
                        // Create simple modal
                        const modal = `
                            <div class="modal-overlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 2000;">
                                <div class="modal-content" style="background: white; padding: 30px; border-radius: 10px; max-width: 600px; width: 90%; max-height: 80%; overflow-y: auto;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                                        <h2 style="margin: 0; color: #333;">Client Details</h2>
                                        <button onclick="this.closest('.modal-overlay').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                                    </div>
                                    <div style="display: grid; gap: 15px;">
                                        <div><strong>Account Number:</strong> ${client.account_number}</div>
                                        <div><strong>Full Name:</strong> ${fullName}</div>
                                        <div><strong>Contact Number:</strong> ${client.contact_number}</div>
                                        <div><strong>Email:</strong> ${client.email || 'N/A'}</div>
                                        <div><strong>Address:</strong> ${client.address}</div>
                                        <div><strong>Status:</strong> ${client.status}</div>
                                        <div><strong>Created:</strong> ${new Date(client.created_at).toLocaleDateString()}</div>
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
                            text: 'Error loading client details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading client details. Please try again.'
                    });
                }
            }

            if (editBtn) {
                const accountNumber = editBtn.getAttribute('data-account');
                try {
                    const response = await fetch(`api/clients.php?id=${accountNumber}`);
                    const result = await response.json();
                    
                    if (result.success) {
                        const client = result.data;
                        
                        // Set edit mode
                        isEditMode = true;
                        editingAccountNumber = accountNumber;
                        
                        // Update form title and button
                        document.querySelector('.form-header h2').textContent = 'Edit Client';
                        document.querySelector('button[type="submit"]').innerHTML = '<i class="fas fa-save"></i> Update Client';
                        
                        // Fill form with client data
                        document.getElementById('accountNumber').value = client.account_number;
                        document.getElementById('firstName').value = client.first_name;
                        document.getElementById('middleName').value = client.middle_name || '';
                        document.getElementById('lastName').value = client.last_name;
                        document.getElementById('contactNumber').value = client.contact_number;
                        document.getElementById('email').value = client.email || '';
                        document.getElementById('address').value = client.address;
                        
                        // Show form
                        clientForm.style.display = 'flex';
                        document.body.style.overflow = 'hidden';
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error loading client details: ' + result.error
                        });
                    }
                } catch (error) {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error loading client details. Please try again.'
                    });
                }
            }
        });

        // Search functionality
        searchInput.addEventListener('input', function(e) {
            currentPage = 1;
            displayClients(allClients);
        });
    </script>
    <script src="assets/sweetalert2/sweetalert2.min.js"></script>
</body>
</html>

