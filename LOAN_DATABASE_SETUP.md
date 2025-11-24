# 🏦 Loan Database Setup Guide

## Quick Setup (5 Minutes)

### Step 1: Open phpMyAdmin
1. Open your browser
2. Go to: `http://localhost/phpmyadmin`
3. Login (usually no password for root)

### Step 2: Select Database
1. Click on `lending` database sa left sidebar
2. Kung wala pa, create first:
   - Click "New" sa left sidebar
   - Database name: `lending`
   - Collation: `utf8mb4_unicode_ci`
   - Click "Create"

### Step 3: Create Tables
1. Click on "SQL" tab sa top
2. Open the file: `database/loans_table.sql`
3. Copy ALL the contents
4. Paste sa SQL query box
5. Click "Go" button

### Step 4: Verify Setup
Check if tables were created:
```sql
SHOW TABLES;
```

You should see:
- ✅ `loans`
- ✅ `loan_payments`
- ✅ `loan_plans`

## What Was Created?

### 📋 `loans` Table
Stores all loan information:
- Loan ID, Borrower Name, Amount
- Interest Rate, Payment Terms
- Start Date, Due Date
- Status (Pending, Active, Completed)

### 💰 `loan_payments` Table
Stores payment schedule:
- Period number (1, 2, 3...)
- Payment dates (15th and 30th)
- Principal and Interest amounts
- Remaining balance
- Payment status

## Features Implemented

### ✨ Add Loan to Database
- Automatically saves loan details
- Creates payment schedule
- Generates unique Loan ID

### 📊 View Loans
- Loads all loans from database
- Shows in table format
- Real-time updates

### 🗑️ Delete Loan
- Deletes loan from database
- Automatically deletes payment schedule
- Updates table display

### 👁️ View Loan Details
- Shows complete loan information
- Displays payment schedule
- Shows loan status

## Testing the System

### 1. Add a Test Loan
1. Click "Add New Loan" button
2. Fill in the form:
   - Borrower: Pedro Garcia
   - Amount: 30,000
   - Type: Quincena
   - Interest: 0.05%
   - Terms: 4 Months
   - Start Date: 10/15/2025
3. Click "Save Loan"
4. Check if it appears in the table

### 2. Check Database
Open phpMyAdmin and run:
```sql
-- View the loan
SELECT * FROM loans;

-- View payment schedule
SELECT * FROM loan_payments ORDER BY period;
```

### 3. View Loan Details
- Click the "eye" icon (👁️) on the loan
- Should show all loan details

### 4. Delete Loan
- Click the "trash" icon (🗑️)
- Confirm deletion
- Loan and payment schedule will be removed

## File Structure

```
lendingSystem/
├── api/
│   ├── loans.php          ← Loan API endpoints
│   └── loan_plans.php     ← Existing loan plans API
├── config/
│   └── database.php       ← Database connection
├── database/
│   ├── loans_table.sql    ← SQL script to create tables
│   └── README.md          ← Detailed database documentation
├── loans.php              ← Main loans page (UPDATED)
└── LOAN_DATABASE_SETUP.md ← This file
```

## API Endpoints

### GET `/api/loans.php`
Get all loans
```javascript
fetch('api/loans.php')
```

### GET `/api/loans.php?id=LN-00001`
Get specific loan with payment schedule
```javascript
fetch('api/loans.php?id=LN-00001')
```

### POST `/api/loans.php`
Create new loan
```javascript
fetch('api/loans.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(loanData)
})
```

### DELETE `/api/loans.php?id=LN-00001`
Delete loan
```javascript
fetch('api/loans.php?id=LN-00001', {
    method: 'DELETE'
})
```

## Troubleshooting

### ❌ Error: "Connection failed"
- Check if MySQL is running
- Check `config/database.php` settings
- Default: host=localhost, user=root, password=''

### ❌ Error: "Table doesn't exist"
- Run the SQL script in phpMyAdmin
- Make sure you selected the `lending` database

### ❌ Error: "Cannot add foreign key"
- Drop both tables and recreate:
```sql
DROP TABLE IF EXISTS loan_payments;
DROP TABLE IF EXISTS loans;
```
- Then run `loans_table.sql` again

### ❌ Loans not showing in table
- Open browser console (F12)
- Check for JavaScript errors
- Check if API is returning data:
  - Go to: `http://localhost/lendingSystem/api/loans.php`
  - Should show JSON response

## Next Steps

✅ Database setup complete!
✅ Add loan functionality working!
✅ View loans functionality working!
✅ Delete loan functionality working!

### Future Enhancements:
- [ ] Edit loan functionality
- [ ] Payment recording
- [ ] Overdue loan tracking
- [ ] Payment reminders
- [ ] Loan reports and analytics

## Support

If you encounter any issues:
1. Check browser console for errors (F12)
2. Check phpMyAdmin for database errors
3. Verify all files are in correct locations
4. Make sure WAMP/XAMPP is running

---

**Created by:** Lending System Development Team  
**Date:** October 2025  
**Version:** 1.0

