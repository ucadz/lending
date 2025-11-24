<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Fixing Existing Loans - Setting Original Interest</h1>";

try {
    // Step 1: Recalculate correct original_interest_amount for all periods based on remaining balance
    echo "<p>Step 1: Recalculating correct original_interest_amount for all periods...</p>";
    
    $loanStmt = $pdo->query("SELECT loan_id, loan_amount, interest_rate FROM loans WHERE loan_id = 'LN-00001'");
    $loan = $loanStmt->fetch(PDO::FETCH_ASSOC);
    $loanAmount = floatval($loan['loan_amount']);
    $interestRate = floatval($loan['interest_rate']);
    
    $stmt = $pdo->prepare("
        SELECT period 
        FROM loan_payments 
        WHERE loan_id = 'LN-00001' 
        ORDER BY period
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $updated = 0;
    $balanceForInterest = $loanAmount; // Track balance at start of month
    
    foreach ($payments as $payment) {
        // Update balance for interest calculation every 2 payments (start of new month)
        // Period 1-2: use loan_amount (₱30,000)
        // Period 3-4: use remaining_balance after Period 2 (₱22,500)
        // Period 5-6: use remaining_balance after Period 4 (₱15,000)
        // etc.
        if ($payment['period'] > 1 && ($payment['period'] - 1) % 2 == 0) {
            // New month started - get remaining balance from previous period
            $prevStmt = $pdo->prepare("
                SELECT remaining_balance FROM loan_payments 
                WHERE loan_id = 'LN-00001' AND period = ?
            ");
            $prevStmt->execute([$payment['period'] - 1]);
            $prevPayment = $prevStmt->fetch(PDO::FETCH_ASSOC);
            if ($prevPayment) {
                $balanceForInterest = floatval($prevPayment['remaining_balance']);
            }
        }
        
        // Calculate correct original interest based on balance at start of month
        $monthlyInterest = $balanceForInterest * $interestRate;
        $correctOriginalInterest = $monthlyInterest / 2;
        
        // Update original_interest_amount
        $updateStmt = $pdo->prepare("
            UPDATE loan_payments 
            SET original_interest_amount = ? 
            WHERE loan_id = 'LN-00001' AND period = ?
        ");
        $updateStmt->execute([$correctOriginalInterest, $payment['period']]);
        $updated++;
    }
    
    echo "<p style='color: green;'>✓ Updated {$updated} payment records with correct original interest!</p>";
    
    // Step 2: Reset all overdue interests back to original (remove doubling temporarily)
    echo "<p>Step 2: Resetting overdue interests to original values...</p>";
    
    $stmt = $pdo->prepare("
        UPDATE loan_payments 
        SET interest_amount = original_interest_amount 
        WHERE loan_id = 'LN-00001'
        AND original_interest_amount IS NOT NULL 
        AND payment_status = 'Overdue'
        AND ABS(interest_amount - original_interest_amount) > 0.01
    ");
    $stmt->execute();
    $reset = $stmt->rowCount();
    
    echo "<p style='color: green;'>✓ Reset {$reset} overdue interest amounts!</p>";
    
    // Call the API to recalculate with correct formula (simple ×2)
    echo "<p>Step 3: Calling update API with correct formula (×2 only)...</p>";
    
    // Get all active loans
    $loanStmt = $pdo->query("SELECT loan_id FROM loans WHERE status = 'Active'");
    $loans = $loanStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($loans as $loan) {
        $data = json_encode(['loan_id' => $loan['loan_id']]);
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'http://localhost/lendingSystem/api/update_overdue_interest_db.php');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        if ($result && $result['success']) {
            echo "<p style='color: green;'>✓ Updated loan {$loan['loan_id']}: {$result['affected_payments']} payments</p>";
        }
    }
    
    // Show all periods for verification
    echo "<h2>Verification - All Periods for LN-00001:</h2>";
    $stmt = $pdo->prepare("
        SELECT period, interest_amount, original_interest_amount, payment_status, principal_amount
        FROM loan_payments 
        WHERE loan_id = 'LN-00001'
        ORDER BY period
    ");
    $stmt->execute();
    $allPayments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr>
        <th>Period</th>
        <th>Principal</th>
        <th>Original Interest</th>
        <th>Current Interest</th>
        <th>Expected (×2)</th>
        <th>Status</th>
        <th>Check</th>
    </tr>";
    
    foreach ($allPayments as $payment) {
        $expected = $payment['original_interest_amount'] * 2;
        $actual = $payment['interest_amount'];
        $isCorrect = abs($expected - $actual) < 0.01;
        
        echo "<tr>";
        echo "<td>{$payment['period']}</td>";
        echo "<td>₱" . number_format($payment['principal_amount'], 2) . "</td>";
        echo "<td><strong>₱" . number_format($payment['original_interest_amount'], 2) . "</strong></td>";
        echo "<td style='color: " . ($payment['payment_status'] === 'Overdue' ? 'red' : 'green') . ";'><strong>₱" . number_format($actual, 2) . "</strong></td>";
        echo "<td>₱" . number_format($expected, 2) . "</td>";
        echo "<td><strong>{$payment['payment_status']}</strong></td>";
        
        if ($payment['payment_status'] === 'Overdue') {
            if ($isCorrect) {
                echo "<td style='background: #d4edda; color: #155724;'>✓ CORRECT</td>";
            } else {
                echo "<td style='background: #f8d7da; color: #721c24;'>✗ MISMATCH</td>";
            }
        } else {
            echo "<td>-</td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

