<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Period 2 Details Analysis</h1>";

try {
    // Get loan details
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE loan_id = 'LN-00001'");
    $stmt->execute();
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get Period 2 payment
    $stmt = $pdo->prepare("SELECT * FROM loan_payments WHERE loan_id = 'LN-00001' AND period = 2");
    $stmt->execute();
    $payment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get Period 1 remaining balance
    $stmt = $pdo->prepare("SELECT remaining_balance FROM loan_payments WHERE loan_id = 'LN-00001' AND period = 1");
    $stmt->execute();
    $period1 = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Period 2 Current Values:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>Payment Date (Due Date)</td><td>{$payment['payment_date']}</td></tr>";
    echo "<tr><td>Principal Amount</td><td>₱" . number_format($payment['principal_amount'], 2) . "</td></tr>";
    echo "<tr><td><strong>Original Interest Amount</strong></td><td><strong>₱" . number_format($payment['original_interest_amount'] ?? 0, 2) . "</strong></td></tr>";
    echo "<tr><td><strong>Current Interest Amount</strong></td><td><strong style='color: red;'>₱" . number_format($payment['interest_amount'] ?? 0, 2) . "</strong></td></tr>";
    echo "<tr><td>Payment Status</td><td><strong>{$payment['payment_status']}</strong></td></tr>";
    echo "</table>";
    
    // Calculate expected values
    echo "<h2>Expected Computation for Period 2:</h2>";
    $loanAmount = $loan['loan_amount'];
    $interestRate = $loan['interest_rate'];
    
    // For Period 2, remaining balance = balance after Period 1
    $remainingBalance = $period1['remaining_balance'];
    $monthlyInterest = $remainingBalance * $interestRate;
    $expectedOriginalInterest = $monthlyInterest / 2;
    $expectedOverdueInterest = $expectedOriginalInterest * 2;
    
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Calculation Step</th><th>Value</th></tr>";
    echo "<tr><td>Remaining Balance After Period 1</td><td>₱" . number_format($remainingBalance, 2) . "</td></tr>";
    echo "<tr><td>Monthly Interest (5%)</td><td>₱" . number_format($monthlyInterest, 2) . "</td></tr>";
    echo "<tr><td><strong>Expected Original Interest (Quincena)</strong></td><td><strong>₱" . number_format($expectedOriginalInterest, 2) . "</strong></td></tr>";
    echo "<tr><td><strong>Expected Overdue Interest (×2)</strong></td><td><strong style='color: red;'>₱" . number_format($expectedOverdueInterest, 2) . "</strong></td></tr>";
    echo "</table>";
    
    // Comparison
    echo "<h2>Comparison:</h2>";
    $storedOriginal = $payment['original_interest_amount'] ?? 0;
    $storedCurrent = $payment['interest_amount'] ?? 0;
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Type</th><th>Expected</th><th>Stored</th><th>Status</th></tr>";
    
    // Check original
    if (abs($expectedOriginalInterest - $storedOriginal) < 0.01) {
        echo "<tr><td>Original Interest</td><td>₱" . number_format($expectedOriginalInterest, 2) . "</td><td>₱" . number_format($storedOriginal, 2) . "</td><td style='background: #d4edda;'>✓ Correct</td></tr>";
    } else {
        echo "<tr><td>Original Interest</td><td>₱" . number_format($expectedOriginalInterest, 2) . "</td><td>₱" . number_format($storedOriginal, 2) . "</td><td style='background: #f8d7da;'>✗ Mismatch</td></tr>";
    }
    
    // Check current (overdue)
    if (abs($expectedOverdueInterest - $storedCurrent) < 0.01) {
        echo "<tr><td>Current Interest (Overdue)</td><td>₱" . number_format($expectedOverdueInterest, 2) . "</td><td>₱" . number_format($storedCurrent, 2) . "</td><td style='background: #d4edda;'>✓ Correct</td></tr>";
    } else {
        echo "<tr><td>Current Interest (Overdue)</td><td>₱" . number_format($expectedOverdueInterest, 2) . "</td><td>₱" . number_format($storedCurrent, 2) . "</td><td style='background: #f8d7da;'>✗ Mismatch - NEEDS UPDATE</td></tr>";
    }
    
    echo "</table>";
    
    // If mismatch, provide fix button
    if (abs($expectedOverdueInterest - $storedCurrent) >= 0.01) {
        echo "<h2>Fix Required:</h2>";
        echo "<p style='color: red;'>Ang Period 2 interest kay dapat ₱" . number_format($expectedOverdueInterest, 2) . " pero nakita kay ₱" . number_format($storedCurrent, 2) . ".</p>";
        echo "<p><strong>I-run ang fix_existing_loans_interest.php para ma-update!</strong></p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

