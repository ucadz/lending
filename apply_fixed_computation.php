<?php
header('Content-Type: text/html');
echo "<h1>Applying Fixed Computation for Loan LN-00001</h1>";

// Call the API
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

echo "<p>API Response (HTTP $httpCode):</p>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";

// Get updated values
require_once 'config/database.php';
$stmt = $pdo->prepare("
    SELECT period, interest_amount, original_interest_amount, principal_amount, payment_status
    FROM loan_payments 
    WHERE loan_id = 'LN-00001' 
    ORDER BY period
");
$stmt->execute();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Updated Values:</h2>";
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr>
    <th>Period</th>
    <th>Principal</th>
    <th>Original Interest</th>
    <th>Current Interest (Stored)</th>
    <th>Status</th>
</tr>";

foreach ($payments as $payment) {
    echo "<tr>";
    echo "<td>{$payment['period']}</td>";
    echo "<td>₱" . number_format($payment['principal_amount'] ?? 0, 2) . "</td>";
    $origInterest = $payment['original_interest_amount'] ?? 0;
    echo "<td><strong>₱" . number_format($origInterest, 2) . "</strong></td>";
    $currInterest = $payment['interest_amount'] ?? 0;
    echo "<td style='color: " . ($payment['payment_status'] === 'Overdue' ? 'red' : 'green') . ";'><strong>₱" . number_format($currInterest, 2) . "</strong></td>";
    echo "<td><strong>{$payment['payment_status']}</strong></td>";
    echo "</tr>";
}

echo "</table>";
?>

