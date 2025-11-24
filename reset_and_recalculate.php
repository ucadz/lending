<?php
header('Content-Type: text/html');
require_once 'config/database.php';

echo "<h1>Resetting and Recalculating Interest for Loan LN-00001</h1>";

try {
    // Step 1: Reset all original_interest_amount to NULL
    echo "<p>Step 1: Resetting original_interest_amount to NULL...</p>";
    $stmt = $pdo->prepare("UPDATE loan_payments SET original_interest_amount = NULL WHERE loan_id = 'LN-00001'");
    $stmt->execute();
    echo "<p style='color: green;'>✓ Reset complete!</p>";
    
    // Step 2: Call the API to recalculate with correct formula
    echo "<p>Step 2: Calling update API with correct formula...</p>";
    $data = json_encode(['loan_id' => 'LN-00001']);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'http://localhost/lendingSystem/api/update_overdue_interest_db.php');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    echo "<p>API Response:</p>";
    echo "<pre>" . htmlspecialchars($response) . "</pre>";
    
    // Step 3: Show updated values
    echo "<h2>Updated Values:</h2>";
    $stmt = $pdo->prepare("
        SELECT period, interest_amount, original_interest_amount, principal_amount, payment_status
        FROM loan_payments 
        WHERE loan_id = 'LN-00001' 
        ORDER BY period
    ");
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr>
        <th>Period</th>
        <th>Principal</th>
        <th>Original Interest</th>
        <th>Current Interest</th>
        <th>Status</th>
    </tr>";
    
    foreach ($payments as $payment) {
        $origInterest = $payment['original_interest_amount'] ?? 0;
        $currInterest = $payment['interest_amount'] ?? 0;
        
        echo "<tr>";
        echo "<td>{$payment['period']}</td>";
        echo "<td>₱" . number_format($payment['principal_amount'], 2) . "</td>";
        echo "<td><strong>₱" . number_format($origInterest, 2) . "</strong></td>";
        echo "<td style='color: " . ($payment['payment_status'] === 'Overdue' ? 'red' : 'green') . ";'><strong>₱" . number_format($currInterest, 2) . "</strong></td>";
        echo "<td><strong>{$payment['payment_status']}</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>

