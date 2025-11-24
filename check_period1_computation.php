<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Period 1 Computation Analysis</h1>";

try {
    // Get loan details
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE loan_id = 'LN-00001'");
    $stmt->execute();
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get Period 1 payment
    $stmt = $pdo->prepare("SELECT * FROM loan_payments WHERE loan_id = 'LN-00001' AND period = 1");
    $stmt->execute();
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Loan Details:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Loan Amount</th><td>₱" . number_format($loan['loan_amount'], 2) . "</td></tr>";
    echo "<tr><th>Interest Rate</th><td>" . ($loan['interest_rate'] * 100) . "%</td></tr>";
    echo "<tr><th>Start Date</th><td>{$loan['start_date']}</td></tr>";
    echo "</table>";
    
    echo "<h2>Period 1 Details:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>Payment Date (Due Date)</td><td>{$payment['payment_date']}</td></tr>";
    echo "<tr><td>Principal Amount</td><td>₱" . number_format($payment['principal_amount'], 2) . "</td></tr>";
    echo "<tr><td>Original Interest Amount</td><td>₱" . number_format($payment['original_interest_amount'] ?? 0, 2) . "</td></tr>";
    echo "<tr><td>Current Interest Amount</td><td><strong>₱" . number_format($payment['interest_amount'] ?? 0, 2) . "</strong></td></tr>";
    echo "<tr><td>Payment Status</td><td><strong>{$payment['payment_status']}</strong></td></tr>";
    echo "</table>";
    
    // Calculate expected values
    echo "<h2>Expected Computation:</h2>";
    $loanAmount = $loan['loan_amount'];
    $interestRate = $loan['interest_rate'];
    
    // For Period 1, remaining balance = full loan amount
    $remainingBalance = $loanAmount;
    $monthlyInterest = $remainingBalance * $interestRate;
    $expectedOriginalInterest = $monthlyInterest / 2;
    
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Calculation Step</th><th>Value</th></tr>";
    echo "<tr><td>Remaining Balance (Period 1)</td><td>₱" . number_format($remainingBalance, 2) . "</td></tr>";
    echo "<tr><td>Monthly Interest (5%)</td><td>₱" . number_format($monthlyInterest, 2) . "</td></tr>";
    echo "<tr><td><strong>Expected Original Interest (Quincena)</strong></td><td><strong>₱" . number_format($expectedOriginalInterest, 2) . "</strong></td></tr>";
    echo "</table>";
    
    // Calculate days overdue
    $today = new DateTime();
    $paymentDate = new DateTime($payment['payment_date']);
    
    echo "<h2>Days Overdue Calculation:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>Today</td><td>" . $today->format('Y-m-d') . "</td></tr>";
    echo "<tr><td>Payment Due Date</td><td>" . $paymentDate->format('Y-m-d') . "</td></tr>";
    
    $daysOverdue = 0;
    if ($paymentDate < $today) {
        $interval = $today->diff($paymentDate);
        $daysOverdue = $interval->days;
    }
    
    echo "<tr><td><strong>Days Overdue</strong></td><td><strong>{$daysOverdue} days</strong></td></tr>";
    echo "<tr><td>Quincenas Overdue (÷15)</td><td>" . intval($daysOverdue / 15) . " quincenas</td></tr>";
    
    // Calculate expected overdue interest
    $quincenasOverdue = intval($daysOverdue / 15);
    $expectedOverdueInterest = $expectedOriginalInterest * pow(2, $quincenasOverdue);
    
    echo "<tr><td><strong>Expected Overdue Interest (×2^{$quincenasOverdue})</strong></td><td><strong>₱" . number_format($expectedOverdueInterest, 2) . "</strong></td></tr>";
    echo "<tr><td><strong>Actual Stored Interest</strong></td><td><strong>₱" . number_format($payment['interest_amount'] ?? 0, 2) . "</strong></td></tr>";
    
    if (abs($expectedOverdueInterest - ($payment['interest_amount'] ?? 0)) < 0.01) {
        echo "<tr><td colspan='2' style='background: #d4edda; color: #155724;'><strong>✓ Computation is CORRECT!</strong></td></tr>";
    } else {
        echo "<tr><td colspan='2' style='background: #f8d7da; color: #721c24;'><strong>✗ Computation MISMATCH!</strong></td></tr>";
        echo "<tr><td>Difference</td><td>₱" . number_format(abs($expectedOverdueInterest - ($payment['interest_amount'] ?? 0)), 2) . "</td></tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

