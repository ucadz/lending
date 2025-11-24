# PAYMENTS DATABASE SETUP GUIDE

## 📋 Overview
Kini nga guide mag-guide nimo sa pag-setup sa **Payments Database** para sa Lending Management System.

---

## 🗄️ Database Setup

### Step 1: Run SQL Script
1. Open **phpMyAdmin** sa imong WAMP server
2. Select imong database (e.g., `lending_system`)
3. Click ang **SQL** tab
4. Copy ug paste ang contents sa `database/payments_table.sql`
5. Click **Go** para i-execute

---

## 📊 Database Tables

### 1. **payments** Table
Nag-store sa tanan nga actual payments na gihimo sa borrowers.

**Columns:**
- `id` - Auto-increment primary key
- `payment_id` - Unique payment identifier (e.g., PAY-12345678)
- `loan_id` - Foreign key to loans table
- `borrower_name` - Name sa borrower
- `payment_period` - Which period (1st give, 2nd give, etc.)
- `amount_paid` - Actual amount na gibayad
- `payment_date` - Date of payment
- `payment_method` - Cash, Bank Transfer, GCash, etc.
- `reference_number` - Optional reference number
- `notes` - Optional notes
- `created_by` - Who recorded the payment
- `created_at` - Timestamp

### 2. **loan_payments** Table Updates
Nag-add ug new columns para sa payment tracking:

**New Columns:**
- `payment_status` - 'Pending' or 'Paid'
- `paid_date` - Date when payment was made
- `paid_amount` - Actual amount paid

---

## 🔧 API Endpoints

### Get All Payments
```
GET api/payments.php
```

### Get Payment by ID
```
GET api/payments.php?id=PAY-12345678
```

### Get Payments by Loan ID
```
GET api/payments.php?loan_id=LN-00001
```

### Record New Payment
```
POST api/payments.php
Content-Type: application/json

{
  "payment_id": "PAY-12345678",
  "loan_id": "LN-00001",
  "borrower_name": "Juan Dela Cruz",
  "payment_period": 1,
  "amount_paid": 7500.00,
  "payment_date": "2025-10-23",
  "payment_method": "Cash",
  "reference_number": "REF123",
  "notes": "Full payment for period 1"
}
```

### Delete Payment
```
DELETE api/payments.php?id=PAY-12345678
```

---

## ✅ Features

### 1. Record Payment
- Select active loan from dropdown
- Choose payment period (only shows pending periods)
- Auto-fill amount based on selected period
- Support for multiple payment methods
- Optional reference number and notes

### 2. Payment History
- View all payments made
- Search payments by any field
- View payment details
- Delete payments (with automatic status rollback)

### 3. Automatic Updates
- Updates `loan_payments` table status to 'Paid'
- Records `paid_date` and `paid_amount`
- Updates can be rolled back if payment is deleted

### 4. Payment Statistics
- Today's Collection
- This Week's Collection
- This Month's Collection
- Pending Payments

### 5. Integration with Records
- `records.php` now shows actual paid amounts
- Progress bars show real payment progress
- Payment status badges show 'Paid' or 'Pending'
- Paid Amount and Remaining Balance are calculated from actual payments

---

## 🔗 File Structure

```
lendingSystem/
├── payments.php              # Payment management page
├── records.php               # Loan records (updated with real payments)
├── api/
│   └── payments.php         # Payment API endpoint
└── database/
    └── payments_table.sql   # SQL script for payments table
```

---

## 🧪 Testing

### Test Record Payment:
1. Go to `payments.php`
2. Click "Record Payment"
3. Select a loan from dropdown
4. Select a payment period
5. Verify amount is auto-filled
6. Choose payment method
7. Click "Record Payment"

### Test Payment History:
1. View the payment in the table
2. Use search to find the payment
3. Click "View" to see details
4. Click "Delete" to remove payment

### Test Records Integration:
1. Go to `records.php`
2. View a loan that has payments
3. Verify "Paid Amount" shows the correct total
4. Verify "Remaining Balance" is updated
5. Verify progress bar shows correct percentage
6. Click "View Details"
7. Verify payment schedule shows 'Paid' status

---

## ⚠️ Important Notes

1. **Foreign Key Constraint**: Payments are linked to loans. Deleting a loan will also delete its payments.

2. **Transaction Safety**: Payment recording uses database transactions. If any step fails, all changes are rolled back.

3. **Status Updates**: When a payment is recorded, the corresponding period in `loan_payments` is marked as 'Paid'. When deleted, it reverts to 'Pending'.

4. **Payment Validation**: Make sure the loan exists and the period is valid before recording a payment.

5. **Statistics**: Payment statistics (Today, Week, Month) are calculated dynamically from the payment dates.

---

## 🎯 Next Steps

After setup, you can:
1. ✅ Record payments for active loans
2. ✅ Track payment history
3. ✅ View real-time payment statistics
4. ✅ Monitor loan payment progress in records.php
5. ✅ Generate payment reports

---

## 📞 Support

If you encounter any issues:
1. Check if all SQL scripts were executed successfully
2. Verify database connection in `config/database.php`
3. Check browser console for JavaScript errors
4. Verify API responses in Network tab

---

**Status**: ✅ Fully Implemented
**Last Updated**: October 23, 2025

