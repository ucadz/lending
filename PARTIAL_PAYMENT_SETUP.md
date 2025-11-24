# 🎯 PARTIAL PAYMENT SUPPORT - SETUP GUIDE

## Overview
Kini nga update nag-allow sa **FLEXIBLE PAYMENT MODE** - pwede na ang borrowers mag-bayad ug **partial amounts** instead of full payment only.

---

## 📋 STEP-BY-STEP SETUP

### **STEP 1: Update Database**

1. Open **phpMyAdmin**
2. Select `lending` database
3. Go to **SQL** tab
4. **Copy ug Paste** ang code ni:

```sql
-- Add support for partial payments
ALTER TABLE loan_payments 
ADD COLUMN remaining_amount DECIMAL(15, 2) NULL AFTER paid_amount;

-- Update existing records to set remaining_amount = total_payment for pending items
UPDATE loan_payments 
SET remaining_amount = total_payment 
WHERE payment_status = 'Pending';

-- Update existing paid records to set remaining_amount = 0
UPDATE loan_payments 
SET remaining_amount = 0 
WHERE payment_status = 'Paid';
```

5. Click **Go**
6. ✅ **Done!**

---

## 🎨 NEW FEATURES

### **1. Payment Status Types**
- **Pending** (Orange) - Wala pa'y bayad
- **Partial** (Blue) - Naa nay partial payment, but dili pa full
- **Paid** (Green) - Fully paid na

### **2. Multiple Payments per Period**
- Pwede na mag-bayad ug multiple times sa same period
- Example:
  - Period 1 due: ₱4,500
  - Payment 1: ₱2,500 → Status: **Partial**
  - Payment 2: ₱2,000 → Status: **Paid** (total ₱4,500)

### **3. Automatic Calculation**
- System automatic nag-calculate sa:
  - **Total Paid Amount** (sum of all payments)
  - **Remaining Amount** (how much pa kulang)
  - **Payment Status** (Pending / Partial / Paid)

### **4. Smart Dropdown**
Sa `payments.php`, ang payment period dropdown nag-show:
- **Pending periods**: "Period 1 - 2025-10-30 (₱4,500.00)"
- **Partial periods**: "Period 1 - 2025-10-30 [Partial: ₱2,500.00 paid, ₱2,000.00 remaining]"

### **5. Payment Confirmation Message**
After recording payment:
- **Full Payment**: "✅ Period 1 is now FULLY PAID!"
- **Partial Payment**: 
  ```
  ⚠️ Partial payment recorded.
  Total Paid: ₱2,500.00
  Remaining: ₱2,000.00
  ```

---

## 🔄 HOW IT WORKS

### **Example Scenario:**

**Loan Details:**
- Loan ID: LN-00001
- Period 1 Due: ₱4,500.00

**Payment Timeline:**

1. **First Payment: ₱2,500**
   - Status: **Partial**
   - Paid Amount: ₱2,500
   - Remaining: ₱2,000
   
2. **Second Payment: ₱1,000**
   - Status: **Partial**
   - Paid Amount: ₱3,500
   - Remaining: ₱1,000
   
3. **Third Payment: ₱1,000**
   - Status: **Paid** ✅
   - Paid Amount: ₱4,500
   - Remaining: ₱0

---

## 📊 DATABASE CHANGES

### **loan_payments Table**
**New Column:**
- `remaining_amount` (DECIMAL 15,2) - Tracks how much pa kulang per period

**Updated Logic:**
- `payment_status`: Can be 'Pending', 'Partial', or 'Paid'
- `paid_amount`: Cumulative amount paid (auto-updates)
- `remaining_amount`: Auto-calculated (total_payment - paid_amount)

### **payments Table**
No changes needed - continues to store individual payment records

---

## 🧪 TESTING

### **Test Partial Payment:**

1. Go to `http://localhost/lendingSystem/payments.php`
2. Click **"Record Payment"**
3. Select **LN-00001**
4. Select **Period 1**
5. Change amount from ₱4,500 to **₱2,500**
6. Click **"Record Payment"**
7. ✅ Should show: "⚠️ Partial payment recorded"

### **Test Complete Payment:**

1. Click **"Record Payment"** again
2. Select **LN-00001**
3. Select **Period 1** (should now show as Partial)
4. Amount should auto-fill to **₱2,000** (remaining)
5. Click **"Record Payment"**
6. ✅ Should show: "✅ Period 1 is now FULLY PAID!"

### **Verify in Records:**

1. Go to `http://localhost/lendingSystem/records.php`
2. Click **"View Details"** on LN-00001
3. Check Payment Schedule table:
   - **Period 1**: Status badge should be **"Paid"** (green)
   - **Paid Amount**: Should show total ₱4,500
   - **Remaining Balance**: Updates accordingly

---

## 🎨 UI UPDATES

### **Status Badge Colors:**
- 🟢 **Paid** - Green (rgba(16, 185, 129, 0.1))
- 🔵 **Partial** - Blue (rgba(59, 130, 246, 0.1))
- 🟠 **Pending** - Orange (rgba(245, 158, 11, 0.1))

---

## ⚠️ IMPORTANT NOTES

1. **Overpayment Prevention**: Dili pwede mag-bayad ug sobra. If kulang na ₱1,000, dili pwede mag-bayad ug ₱1,500.

2. **Multiple Payments**: Pwede mag-record ug unlimited payments per period hanggang ma-full.

3. **Delete Payment**: Kung i-delete ang payment:
   - Auto-update ang paid_amount (minus ang deleted amount)
   - Auto-update ang remaining_amount
   - Auto-update ang status (Paid → Partial → Pending)

4. **Rounding Tolerance**: Ang system nag-allow ug 0.01 difference para sa rounding errors.

---

## 📁 FILES UPDATED

1. ✅ `database/add_partial_payment_support.sql` - New SQL script
2. ✅ `api/payments.php` - Updated recordPayment() ug deletePayment()
3. ✅ `payments.php` - Updated UI ug messages
4. ✅ `style.css` - Added .status-badge.partial CSS
5. ✅ `records.php` - Already supports Partial status display

---

## ✅ DONE!

Karon pwede na ang borrowers mag-bayad ug:
- Full amount (₱4,500)
- Half (₱2,250)
- Bisan pila lang (₱500, ₱1,000, etc.)

Ang system automatic nag-track sa tanan! 🎉

---

**Status**: ✅ Fully Implemented
**Last Updated**: October 23, 2025

