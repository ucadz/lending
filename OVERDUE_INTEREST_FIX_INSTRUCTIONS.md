# Overdue Interest Doubling Fix - Instructions

## Problem Fixed
Ang interest nagkadugang kada refresh kay ang API nag-double sa interest nga na-double na na. Kini nag-cause sa exponential increase.

## Solution Implemented
1. **Added `original_interest_amount` column** sa `loan_payments` table para ma-track ang original interest amount
2. **Updated API logic** para ma-check kung na-double na ba ang interest before doubling
3. **Added reset functionality** para ma-reset ang interest sa original amounts

## Steps to Fix the Issue

### 1. Run Database Update
I-run ang database update para ma-add ang `original_interest_amount` column:

```bash
# Navigate to your project directory
cd C:\wamp64\www\lendingSystem

# Run the database update script
php api/run_database_update.php
```

### 2. Test the Fix
1. **Refresh the page** - ang interest dili na magkadugang
2. **Click "Update Overdue Interest"** - ma-double lang ang interest once
3. **Click "Reset Interest"** - ma-reset ang interest sa original amounts

## How It Works Now

### Before (Bug):
- Kada refresh, ang API nag-double sa current interest amount
- Kung ₱750 ang original, magkadugang: ₱750 → ₱1,500 → ₱3,000 → ₱6,000...

### After (Fixed):
- Ang API nag-check kung na-double na ba ang interest
- Kung na-double na, dili na niya i-double pag-usab
- Kung dili pa na-double, i-double niya gikan sa original amount

## New Features Added

### 1. **Update Overdue Interest Button** (Yellow)
- Ma-update ang tanan nga overdue payments
- Ma-double ang interest sa mga overdue nga wala pa kabayad
- Dili na mag-double ang interest nga na-double na na

### 2. **Reset Interest Button** (Red)
- Ma-reset ang tanan nga interest amounts sa original values
- Ma-undo ang tanan nga interest doubling
- Useful kung gusto nimo i-reset ang system

## Database Changes
- **Added column**: `original_interest_amount` sa `loan_payments` table
- **Purpose**: Para ma-track ang original interest amount before doubling
- **Default**: NULL (ma-set automatically sa first doubling)

## API Endpoints Added
1. `api/update_overdue_interest.php` - Para sa specific loan
2. `api/update_all_overdue_interest.php` - Para sa tanan nga loans
3. `api/reset_overdue_interest.php` - Para ma-reset ang interest
4. `api/run_database_update.php` - Para ma-run ang database update

## Testing
1. **Create a new loan** with overdue payments
2. **Click "Update Overdue Interest"** - check kung ma-double ang interest
3. **Refresh the page** - check kung dili na magkadugang ang interest
4. **Click "Reset Interest"** - check kung ma-reset sa original amounts

## Notes
- Ang fix nag-guarantee nga ang interest ma-double lang once per overdue payment
- Ang original interest amounts ma-preserve sa database
- Pwede nimo i-reset ang system anytime using the Reset Interest button
