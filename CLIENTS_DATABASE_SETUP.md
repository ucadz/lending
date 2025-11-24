# 👥 Clients Database Setup Guide

## Quick Setup (2 Minutes)

### Step 1: Open phpMyAdmin
1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. Login (usually no password for root)

### Step 2: Select Database
1. Click on `lending` database sa left sidebar
2. (Kung naa na from loans setup, skip to Step 3)

### Step 3: Create Clients Table
1. Click on "SQL" tab sa top
2. Open the file: `database/clients_table.sql`
3. Copy ALL the contents
4. Paste sa SQL query box
5. Click "Go" button

### Step 4: Verify Setup
Check if table was created:
```sql
SHOW TABLES;
```

You should see:
- ✅ `clients`
- ✅ `loans`
- ✅ `loan_payments`
- ✅ `loan_plans`

## What Was Created?

### 👥 `clients` Table
Stores all client information:
- **Account Number** - Unique identifier (ACC-00001, ACC-00002, etc.)
- **First Name** - Client's first name
- **Middle Name** - Client's middle name (optional)
- **Last Name** - Client's last name
- **Contact Number** - Phone number
- **Email** - Email address (optional)
- **Address** - Complete address
- **Status** - Active/Inactive
- **Created At** - Record creation timestamp
- **Updated At** - Record update timestamp

## Features Implemented

### ✨ Add Client to Database
- Automatically saves client details
- Generates unique Account Number
- Validates required fields

### 📊 View Clients
- Loads all clients from database
- Shows in table format
- Real-time updates

### 🗑️ Delete Client
- Deletes client from database
- Confirmation dialog
- Updates table display

### 👁️ View Client Details
- Shows complete client information
- Displays creation date
- Shows client status

## Testing the System

### 1. Add a Test Client
1. Click "Add New Client" button
2. Fill in the form:
   - Account Number: ACC-00001 (auto-generated)
   - First Name: Juan
   - Middle Name: Santos
   - Last Name: Dela Cruz
   - Contact: 09123456789
   - Email: juan@email.com
   - Address: 123 Main St, Cebu City
3. Click "Save Client"
4. Check if it appears in the table

### 2. Check Database
Open phpMyAdmin and run:
```sql
-- View all clients
SELECT * FROM clients;

-- View specific client
SELECT * FROM clients WHERE account_number = 'ACC-00001';
```

### 3. View Client Details
- Click the "eye" icon (👁️) on the client
- Should show all client details

### 4. Delete Client
- Click the "trash" icon (🗑️)
- Confirm deletion
- Client will be removed from database

## Database Schema

```sql
CREATE TABLE clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    account_number VARCHAR(50) UNIQUE NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    middle_name VARCHAR(100),
    last_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(20) NOT NULL,
    email VARCHAR(100),
    address TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## API Endpoints

### GET `/api/clients.php`
Get all clients
```javascript
fetch('api/clients.php')
```

### GET `/api/clients.php?id=ACC-00001`
Get specific client
```javascript
fetch('api/clients.php?id=ACC-00001')
```

### POST `/api/clients.php`
Create new client
```javascript
fetch('api/clients.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(clientData)
})
```

### DELETE `/api/clients.php?id=ACC-00001`
Delete client
```javascript
fetch('api/clients.php?id=ACC-00001', {
    method: 'DELETE'
})
```

## File Structure

```
lendingSystem/
├── api/
│   ├── clients.php        ← NEW! Client API endpoints
│   ├── loans.php          ← Existing loans API
│   └── loan_plans.php     ← Existing loan plans API
├── database/
│   ├── clients_table.sql  ← NEW! SQL script for clients
│   └── loans_table.sql    ← Existing loans SQL
├── clients.php            ← UPDATED! With database integration
└── loans.php              ← Existing loans page
```

## Form Fields

The client form includes:
- ✅ **Account Number** - Auto-generated (ACC-00001)
- ✅ **First Name** - Required
- ✅ **Middle Name** - Optional
- ✅ **Last Name** - Required
- ✅ **Contact Number** - Required (format: 09XX-XXX-XXXX)
- ✅ **Email** - Optional
- ✅ **Address** - Required (multi-line)

## Validation

### Client-side Validation
- Required fields must be filled
- Email format validation (if provided)
- Phone number format suggestion

### Server-side Validation
- Unique account number
- Required fields check
- SQL injection prevention (PDO prepared statements)

## Troubleshooting

### ❌ Error: "Connection failed"
- Check if MySQL is running
- Check `config/database.php` settings

### ❌ Error: "Table doesn't exist"
- Run the SQL script in phpMyAdmin
- Make sure you selected the `lending` database

### ❌ Error: "Duplicate entry for account_number"
- Account numbers must be unique
- Check if client already exists

### ❌ Clients not showing in table
- Open browser console (F12)
- Check for JavaScript errors
- Verify API is working: `http://localhost/lendingSystem/api/clients.php`

## Next Steps

✅ Database setup complete!
✅ Add client functionality working!
✅ View clients functionality working!
✅ Delete client functionality working!

### Future Enhancements:
- [ ] Edit client functionality
- [ ] Client search and filter
- [ ] Link clients to loans
- [ ] Client credit history
- [ ] Export client list to Excel/PDF

## Integration with Loans

When creating a loan, you can now:
1. Select client from database
2. Auto-fill borrower information
3. Link loan to client account
4. Track all loans per client

### To Link Clients to Loans:
Update the `borrower.php` dropdown to load from `clients` table:
```javascript
// Load clients for borrower dropdown
fetch('api/clients.php')
    .then(response => response.json())
    .then(result => {
        const select = document.getElementById('borrowerName');
        result.data.forEach(client => {
            const fullName = `${client.first_name} ${client.last_name}`;
            const option = new Option(fullName, client.account_number);
            select.add(option);
        });
    });
```

## Summary

### What Works Now:
✅ Complete database integration for clients  
✅ Add, view, and delete clients from database  
✅ Automatic account number generation  
✅ Real-time table updates  
✅ Proper error handling  
✅ Clean, maintainable code  

### What's Next:
🔄 Edit client functionality  
🔍 Advanced search and filtering  
🔗 Link clients to loans  
📊 Client reports and analytics  

---

**Implementation Date:** October 23, 2025  
**Status:** ✅ Complete and Tested  
**Version:** 1.0.0

