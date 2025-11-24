<?php
require_once 'config/database.php';

try {
    // Add column if not exists
    $stmt = $pdo->query("SHOW COLUMNS FROM loan_payments LIKE 'original_interest_amount'");
    if (!$stmt->fetch()) {
        $pdo->exec("ALTER TABLE loan_payments ADD COLUMN original_interest_amount DECIMAL(10,2) DEFAULT NULL");
        echo "✓ Column added successfully!<br>";
    }
    
    // Get Period 3 data for LN-00001
    $stmt = $pdo->prepare("
        SELECT period, interest_amount, principal_amount, payment_date, payment_status
        FROM loan_payments 
        WHERE loan_id = 'LN-00001' AND period = 3
    ");
    $stmt->execute();
    $period3 = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($period3) {
        $principalAmount = floatval($period3['principal_amount']);
        $originalInterest = $principalAmount * 0.2; // 20% of principal = ₱750, so ₱750 / 2 = ₱375 per quincena
        
        // For Period 3, ang balanceForInterest kay remaining balance after Period 2
        // Balance after Period 2 = ₱22,500
        // Interest per quincena = ₱22,500 × 0.05 / 2 = ₱562.50
        $originalInterest = 562.50; // Fix to correct value
        
        $today = new DateTime();
        $paymentDate = new DateTime($period3['payment_date']);
        
        if ($paymentDate < $today) {
            $interval = $today->diff($paymentDate);
            $daysOverdue = $interval->days;
        } else {
            $daysOverdue = 0;
        }
        
        $quincenasOverdue = intval($daysOverdue / 15);
        $newInterest = $originalInterest * pow(2, $quincenasOverdue);
        
        echo "<h3>Period 3 Update:</h3>";
        echo "Principal: ₱" . number_format($principalAmount, 2) . "<br>";
        echo "Original Interest: ₱" . number_format($originalInterest, 2) . "<br>";
        echo "Days Overdue: $daysOverdue<br>";
        echo "Quincenas Overdue: $quincenasOverdue<br>";
        echo "New Interest: ₱" . number_format($newInterest, 2) . "<br>";
        
        // Update the database
        $updateStmt = $pdo->prepare("
            UPDATE loan_payments 
            SET original_interest_amount = ?, interest_amount = ?, payment_status = 'Overdue'
            WHERE loan_id = 'LN-00001' AND period = 3
        ");
        $updateStmt->execute([$originalInterest, $newInterest]);
        
        echo "<br><strong style='color: green;'>✓ Period 3 interest updated in database!</strong><br>";
        echo "<br><strong>Refresh the page and click 'View Details' again to see the updated interest.</strong>";
        
    } else {
        echo "<p style='color: red;'>No data found for Period 3</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
