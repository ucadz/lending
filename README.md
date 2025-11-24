# Lending Management System

## Unsa ni nga Sistema?

Kini usa ka responsive lending web application nga makatabang sa pag-manage sa clients, loans, ug payments. Fully responsive ni para sa tanan nga mobile devices ug naa'y sidebar navigation.

## Features

✅ **Responsive Design** - Muwork sa desktop, tablet, ug mobile devices
✅ **Sidebar Navigation** - Easy navigation sa different pages
✅ **Client Management** - Pag-add ug client information (Account Number, Full Name, Address, Contact Number)
✅ **Borrower Management** - Manage borrowers with co-maker information
✅ **Loan Management** - Complete loan processing with auto-calculation of interest and monthly payments
✅ **Loan Plans** - Set up different loan plans (terms, interest rates, min/max amounts)
✅ **Loan Types** - Manage different types of loans (Personal, Business, Emergency, etc.)
✅ **Dashboard** - Overview sa system statistics
✅ **Payments Page** - Para sa payment tracking
✅ **Reports Page** - Para sa reports ug analytics

## Mga Files

- `index.php` - Dashboard/Home page
- `clients.php` - Client management page (Account info, Contact details)
- `borrower.php` - Borrower management page (with Co-maker information)
- `loans.php` - Loans management page (with auto-calculation features)
- `LoanPlan.php` - Loan plans setup (Terms, Interest rates, Amount ranges)
- `LoanType.php` - Loan types management (Personal, Business, Emergency, etc.)
- `payments.php` - Payments tracking page
- `reports.php` - Reports ug analytics page
- `style.css` - Ang tanan nga design ug styling

## Unsaon Pag-gamit?

### Step 1: Setup
1. I-copy ang tanan nga files sa imong web server folder (example: `C:\wamp64\www\lendingSystem\`)
2. Siguradoha nga nag-run ang imong WAMP/XAMPP server

### Step 2: Access sa Browser
1. Open ang browser (Chrome, Firefox, etc.)
2. Type sa address bar: `http://localhost/lendingSystem/`
3. Ang dashboard mo-display

### Step 3: Pag-add ug Client
1. Click sa "Clients" sa sidebar
2. Click ang button nga "Add New Client"
3. Puno ang form:
   - Account Number
   - Full Name (First, Middle, Last)
   - Address
   - Contact Number
4. Click "Save Client"
5. Ang client mo-display na sa table

### Step 4: Pag-setup ug Loan Plans
1. Click sa "Loan Plans" sa sidebar
2. Click "Add New Plan"
3. Puno ang form:
   - Plan Name (example: "6 Months Plan")
   - Payment Terms (number of months)
   - Interest Rate (% per month)
   - Penalty Rate
   - Min/Max Amount
4. Click "Save Plan"

### Step 5: Pag-setup ug Loan Types
1. Click sa "Loan Types" sa sidebar
2. Click "Add New Type"
3. Puno ang form:
   - Type Name (example: "Personal Loan")
   - Category
   - Requirements & Description
4. Click "Save Type"

### Step 6: Pag-create ug Loan
1. Click sa "Loans" sa sidebar
2. Click "Add New Loan"
3. Puno ang form:
   - Select Borrower
   - Loan Amount
   - Interest Rate
   - Payment Terms
   - Start Date
4. Ang system mu-auto calculate sa:
   - Monthly Payment
   - Total Amount (with interest)
   - Due Date
5. Click "Save Loan"

## Mobile Responsive Features

- **Desktop** - Full sidebar mushow dayon
- **Mobile/Tablet** - Hamburger menu (3 lines) para i-toggle ang sidebar
- **Touch Friendly** - Tanan nga buttons ug forms optimized para sa touch screens

## Design Features

- **Modern UI** - Clean ug professional nga design
- **Color-coded Statistics** - Easy to understand nga stats cards
- **Smooth Animations** - Professional transitions ug hover effects
- **Font Awesome Icons** - Para nindot tan-awon
- **Responsive Tables** - Mo-adjust sa gamay nga screens
- **Auto-calculations** - Automatic computation sa loan payments ug due dates
- **Form Validations** - Para sigurado ang data entry
- **Modal Forms** - Clean ug organized nga data entry

## Importante

- Kani design ug interface lang una (no database pa)
- Ang data kay temporary lang (ma-refresh ang page, ma-wala ang data)
- Ready na ni para sa future database integration
- Free tanan nga gi-gamit (no paid APIs)

## Para sa Future Development

Kung gusto nimo i-connect sa database sunod:
1. Butangi ug MySQL database
2. I-create ang tables para sa clients, loans, payments
3. I-convert ang JavaScript save functions to PHP with database queries
4. I-add ang PHP session para sa user authentication

## Browser Compatibility

✅ Chrome
✅ Firefox
✅ Edge
✅ Safari
✅ Mobile Browsers

---

**Note:** Gamiton ang modern browser para sa best experience. Internet connection needed lang para sa Font Awesome icons.

