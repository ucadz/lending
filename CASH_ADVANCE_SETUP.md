# 💵 CASH ADVANCE SYSTEM - SETUP GUIDE

## 📋 Overview
Ang **Cash Advance System** nag-allow sa mga borrowers na mag-request ug quick cash advance. May approval process, interest calculation, ug complete tracking system.

---

## 🗄️ DATABASE SETUP

### **STEP 1: Create Database Table**

1. Open **phpMyAdmin**
2. Select `lending` database
3. Go to **SQL** tab
4. **Copy ug Paste** ang code ni:

```sql
-- Create cash_advances table for borrower cash advance requests
CREATE TABLE IF NOT EXISTS cash_advances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cash_advance_id VARCHAR(50) UNIQUE NOT NULL,
    borrower_id VARCHAR(20) NOT NULL,
    borrower_name VARCHAR(255) NOT NULL,
    amount DECIMAL(15, 2) NOT NULL,
    purpose TEXT,
    request_date DATE NOT NULL,
    approval_date DATE NULL,
    release_date DATE NULL,
    due_date DATE NULL,
    interest_rate DECIMAL(5, 2) DEFAULT 0,
    total_amount DECIMAL(15, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    approved_by VARCHAR(100) NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (borrower_id) REFERENCES borrowers(borrower_id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create indexes for faster queries
CREATE INDEX idx_cash_advance_borrower ON cash_advances(borrower_id);
CREATE INDEX idx_cash_advance_status ON cash_advances(status);
CREATE INDEX idx_cash_advance_date ON cash_advances(request_date);
```

5. Click **Go**
6. ✅ **Done!**

---

## 🎯 FEATURES

### **1. Cash Advance Request**
- Select Borrower from dropdown
- Enter Amount
- Set Interest Rate (optional, default 0%)
- Auto-calculate Total Amount
- Set Request Date ug Due Date
- Add Purpose/Notes

### **2. Status Workflow**
```
Pending → Approved → Released
   ↓
Rejected
```

- **Pending** (Blue) - Bag-ong request, waiting for approval
- **Approved** (Green) - Na-approve na, ready to release
- **Released** (Orange) - Na-release na ang cash
- **Rejected** (Red) - Na-reject ang request

### **3. Action Buttons**

#### **For Pending Requests:**
- 👁️ **View** - View details
- ✅ **Approve** - Approve request
- ❌ **Reject** - Reject request
- 🗑️ **Delete** - Delete request

#### **For Approved Requests:**
- 👁️ **View** - View details
- 💵 **Release** - Mark as released
- 🗑️ **Delete** - Delete request

#### **For Released/Rejected:**
- 👁️ **View** - View details only
- 🗑️ **Delete** - Delete request

### **4. Statistics Cards**
- **Pending Requests** - Count of pending
- **Approved** - Count of approved
- **Released** - Count of released
- **Rejected** - Count of rejected

### **5. Interest Calculation**
- Enter amount: ₱10,000
- Enter interest rate: 5%
- **Total Amount**: ₱10,500 (auto-calculated)

---

## 🔗 API ENDPOINTS

### **Get All Cash Advances**
```
GET api/cash_advances.php
```

### **Get Cash Advance by ID**
```
GET api/cash_advances.php?id=CA-00001
```

### **Get by Borrower ID**
```
GET api/cash_advances.php?borrower_id=BRW-00001
```

### **Create New Request**
```
POST api/cash_advances.php
Content-Type: application/json

{
  "cash_advance_id": "CA-00001",
  "borrower_id": "BRW-00001",
  "borrower_name": "Juan Dela Cruz",
  "amount": 10000.00,
  "interest_rate": 5.00,
  "total_amount": 10500.00,
  "request_date": "2025-10-23",
  "due_date": "2025-11-23",
  "purpose": "Emergency expenses",
  "status": "Pending"
}
```

### **Update Status (Approve/Reject/Release)**
```
PUT api/cash_advances.php
Content-Type: application/json

{
  "cash_advance_id": "CA-00001",
  "status": "Approved",
  "approved_by": "Admin"
}
```

### **Delete Cash Advance**
```
DELETE api/cash_advances.php?id=CA-00001
```

---

## 📊 DATABASE STRUCTURE

### **cash_advances Table**

| Column | Type | Description |
|--------|------|-------------|
| id | INT | Auto-increment primary key |
| cash_advance_id | VARCHAR(50) | Unique ID (e.g., CA-00001) |
| borrower_id | VARCHAR(20) | Foreign key to borrowers table |
| borrower_name | VARCHAR(255) | Borrower's full name |
| amount | DECIMAL(15,2) | Requested amount |
| purpose | TEXT | Purpose of cash advance |
| request_date | DATE | Date of request |
| approval_date | DATE | Date when approved |
| release_date | DATE | Date when released |
| due_date | DATE | Payment due date |
| interest_rate | DECIMAL(5,2) | Interest rate percentage |
| total_amount | DECIMAL(15,2) | Amount + interest |
| status | VARCHAR(50) | Pending/Approved/Released/Rejected |
| approved_by | VARCHAR(100) | Who approved it |
| notes | TEXT | Additional notes |
| created_at | TIMESTAMP | Creation timestamp |
| updated_at | TIMESTAMP | Last update timestamp |

---

## 🧪 TESTING

### **Test 1: Create Cash Advance Request**

1. Go to `http://localhost/lendingSystem/CashAdvance.php`
2. Click **"New Cash Advance Request"**
3. Select Borrower: **BRW-00001**
4. Enter Amount: **10,000**
5. Enter Interest Rate: **5**
6. Total Amount should show: **₱10,500.00**
7. Set Request Date: **Today**
8. Set Due Date: **30 days from today**
9. Enter Purpose: **"Emergency medical expenses"**
10. Click **"Submit Request"**
11. ✅ Should show success message

### **Test 2: Approve Request**

1. Find the pending request in the table
2. Click the green **Approve** button (✅)
3. Confirm approval
4. ✅ Status should change to **"Approved"** (green badge)
5. ✅ **Approve** button should disappear
6. ✅ **Release** button (💵) should appear

### **Test 3: Release Cash**

1. Find the approved request
2. Click the orange **Release** button (💵)
3. Confirm release
4. ✅ Status should change to **"Released"** (orange badge)
5. ✅ **Release** button should disappear

### **Test 4: Reject Request**

1. Create another cash advance request
2. Click the red **Reject** button (❌)
3. Confirm rejection
4. ✅ Status should change to **"Rejected"** (red badge)
5. ✅ Action buttons should disappear (except View ug Delete)

### **Test 5: Statistics**

1. Create multiple requests with different statuses
2. Check the statistics cards at the top
3. ✅ Counts should match the actual records

---

## 📁 FILES CREATED

1. ✅ `database/cash_advances_table.sql` - Database schema
2. ✅ `api/cash_advances.php` - API endpoint (CRUD operations)
3. ✅ `CashAdvance.php` - Frontend page
4. ✅ `style.css` - Added status badge styles (approved, released, rejected)

---

## 🎨 STATUS BADGE COLORS

- 🔵 **Pending** - Blue badge
- 🟢 **Approved** - Green badge
- 🟠 **Released** - Orange badge
- 🔴 **Rejected** - Red badge

---

## ⚠️ IMPORTANT NOTES

1. **Foreign Key Constraint**: Cash advances are linked to borrowers. Dili pwede ma-delete ang borrower kung naa pa siya'y cash advance records.

2. **Approval Dates**: 
   - `approval_date` automatic ma-set kung ma-approve
   - `release_date` automatic ma-set kung ma-release

3. **Interest Calculation**: Manual input ang interest rate. Pwede 0% para sa interest-free cash advance.

4. **Due Date**: Optional ang due date. Pwede i-set depende sa agreement.

5. **Auto-generated ID**: Cash Advance ID format: `CA-XXXXX` (e.g., CA-00001, CA-00002)

---

## 🔐 SECURITY

- Foreign key constraint prevents orphaned records
- Status workflow ensures proper process flow
- All database operations use prepared statements (PDO)
- Input validation on both frontend ug backend

---

## 🚀 NEXT STEPS

After setup, pwede nimo i-enhance ang system:

1. **Add Payment Tracking** - Track kung na-bayad na ba ang cash advance
2. **Add Notifications** - Email/SMS notifications for approval/release
3. **Add Reports** - Generate reports for cash advances
4. **Add History Log** - Track all status changes
5. **Integration with Loans** - Auto-deduct from loan releases

---

## ✅ SUMMARY

Karon pwede na ang borrowers mag-request ug cash advance! Ang admin pwede:
- ✅ View all requests
- ✅ Approve or reject requests
- ✅ Release approved cash advances
- ✅ Track all transactions
- ✅ View statistics

**Status**: ✅ Fully Implemented
**Last Updated**: October 23, 2025

