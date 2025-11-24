<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Fixing Total Payment Values</h1>";

try {
    // Update all total_payment = principal_amount + interest_amount
    echo "<p>Updating total_payment for all loan payments...</p>";
    
    $stmt = $pdo->prepare("
        UPDATE loan_payments 
        SET total_payment = principal_amount + interest_amount 
        WHERE ABS(total_payment - (principal_amount + interest_amount)) > 0.01
    ");
    $stmt->execute();
    $updated = $stmt->rowCount();
    
    echo "<p style='color: green;'>✓ Updated {$updated} payment records!</p>";
    
    // Show verification for LN-00001
    echo "<h2>Verification - All Periods for LN-00001:</h2>";
    $stmt = $pdo->prepare("
        SELECT period, principal_amount, interest_amount, total_payment, 
               (principal_amount + interest_amount) as calculated_total,
               ABS(total_payment - (principal_amount + interest_amount)) as difference
        FROM loan_payments 
        WHERE loan_id = 'LN-00001'
        ORDER BY period
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr>
        <th>Period</th>
        <th>Principal</th>
        <th>Interest</th>
        <th>Calculated Total</th>
        <th>Stored Total</th>
        <th>Difference</th>
        <th>Status</th>
    </tr>";
    
    foreach ($payments as $payment) {
        $diff = abs($payment['difference']);
        $isCorrect = $diff < 0.01;
        
        echo "<tr>";
        echo "<td>{$payment['period']}</td>";
        echo "<td>₱" . number_format($payment['principal_amount'], 2) . "</td>";
        echo "<td>₱" . number_format($payment['interest_amount'], 2) . "</td>";
        echo "<td><strong>₱" . number_format($payment['calculated_total'], 2) . "</strong></td>";
        echo "<td>₱" . number_format($payment['total_payment'], 2) . "</td>";
        echo "<td>₱" . number_format($diff, 2) . "</td>";
        
        if ($isCorrect) {
            echo "<td style='background: #d4edda; color: #155724;'><strong>✓ CORRECT</strong></td>";
        } else {
            echo "<td style='background: #f8d7da; color: #721c24;'><strong>✗ MISMATCH</strong></td>";
        }
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

