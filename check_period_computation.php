<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Period Computation Check for Loan LN-00001</h1>";

try {
    // Get loan details
    $stmt = $pdo->prepare("SELECT * FROM loans WHERE loan_id = ?");
    $stmt->execute(['LN-00001']);
    $loan = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo "<h2>Loan Details:</h2>";
    echo "<table border='1' style='border-collapse: collapse; margin-bottom: 20px;'>";
    echo "<tr><th>Loan ID</th><td>{$loan['loan_id']}</td></tr>";
    echo "<tr><th>Loan Amount</th><td>₱{$loan['loan_amount']}</td></tr>";
    echo "<tr><th>Interest Rate</th><td>" . ($loan['interest_rate'] * 100) . "%</td></tr>";
    echo "<tr><th>Start Date</th><td>{$loan['start_date']}</td></tr>";
    echo "</table>";
    
    // Get payment schedule
    $stmt = $pdo->prepare("
        SELECT * FROM loan_payments 
        WHERE loan_id = 'LN-00001' 
        ORDER BY period
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Payment Schedule with Computations:</h2>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr>
        <th>Period</th>
        <th>Principal</th>
        <th>Original Interest (DB)</th>
        <th>Interest (Stored)</th>
        <th>Original Interest Amount</th>
        <th>Status</th>
        <th>Due Date</th>
        <th>Computation</th>
    </tr>";
    
    $balanceForInterest = $loan['loan_amount'];
    
    foreach ($payments as $payment) {
        // Recalculate expected original interest
        if ($payment['period'] > 1 && $payment['period'] % 2 === 1) {
            // New month started - update balance
            $stmt2 = $pdo->prepare("
                SELECT remaining_balance FROM loan_payments 
                WHERE loan_id = 'LN-00001' AND period = ?
            ");
            $stmt2->execute([$payment['period'] - 1]);
            $prevPayment = $stmt2->fetch(PDO::FETCH_ASSOC);
            if ($prevPayment) {
                $balanceForInterest = $prevPayment['remaining_balance'];
            }
        }
        
        // Calculate expected original interest
        $monthlyInterest = $balanceForInterest * $loan['interest_rate'];
        $expectedOriginalInterest = $monthlyInterest / 2;
        
        // Get days overdue
        $today = new DateTime();
        $paymentDate = new DateTime($payment['payment_date']);
        $daysOverdue = 0;
        if ($paymentDate < $today) {
            $interval = $today->diff($paymentDate);
            $daysOverdue = $interval->days;
        }
        
        // Calculate quincenas overdue
        $quincenasOverdue = intval($daysOverdue / 15);
        
        // Expected overdue interest
        $expectedOverdueInterest = $expectedOriginalInterest * pow(2, $quincenasOverdue);
        
        $computation = "Expected: ₱" . number_format($expectedOriginalInterest, 2) . "<br>";
        $computation .= "Days Overdue: {$daysOverdue}<br>";
        $computation .= "Quincenas Overdue: {$quincenasOverdue}<br>";
        $computation .= "Expected Overdue: ₱" . number_format($expectedOverdueInterest, 2);
        
        echo "<tr>";
        echo "<td>{$payment['period']}</td>";
        echo "<td>₱" . number_format($payment['principal_amount'], 2) . "</td>";
        echo "<td>₱" . number_format($expectedOriginalInterest, 2) . "</td>";
        echo "<td style='color: " . ($payment['payment_status'] === 'Overdue' ? 'red' : 'black') . ";'><strong>₱" . number_format($payment['interest_amount'], 2) . "</strong></td>";
        echo "<td>₱" . number_format($payment['original_interest_amount'], 2) . "</td>";
        echo "<td><strong>{$payment['payment_status']}</strong></td>";
        echo "<td>{$payment['payment_date']}</td>";
        echo "<td style='font-size: 12px;'>{$computation}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

