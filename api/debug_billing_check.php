<?php
// api/debug_billing_check.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config.php';

echo "<h1>Billing System Diagnostic</h1>";

// 1. Check Table Structure
echo "<h2>1. Table Structure</h2>";
try {
    $stmt = $pdo->query("DESCRIBE billing");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    foreach($columns as $col) {
        echo "<tr><td>{$col['Field']}</td><td>{$col['Type']}</td><td>{$col['Null']}</td><td>{$col['Key']}</td></tr>";
    }
    echo "</table>";
} catch(Exception $e) {
    echo "<p style='color:red;'>Error checking table: " . $e->getMessage() . "</p>";
}

// 2. Check Data
echo "<h2>2. Current Billing Records</h2>";
$sql = "SELECT * FROM billing";
$stmt = $pdo->query($sql);
$bills = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(empty($bills)) {
    echo "<p>No bills found in the 'billing' table.</p>";
} else {
    echo "<p>Found " . count($bills) . " bills:</p>";
    echo "<pre>" . print_r($bills, true) . "</pre>";
}

// 3. Check Relationships (Why JOINs might fail)
echo "<h2>3. Relationship Consistency</h2>";
echo "<p>Checking if bills link to valid visits...</p>";

if(!empty($bills)) {
    foreach($bills as $bill) {
        $vid = $bill['visit_id'];
        $check = $pdo->query("SELECT * FROM visits WHERE visit_id = $vid")->fetch();
        if($check) {
            echo "<p style='color:green'>Bill ID {$bill['bill_id']} links to valid Visit ID $vid</p>";
        } else {
            echo "<p style='color:red'>Bill ID {$bill['bill_id']} links to INVALID Visit ID $vid (Orphaned)</p>";
        }
    }
}

// 4. Test Insertion
echo "<h2>4. Test Insert Capability</h2>";
// Find a visit without a bill
$visit = $pdo->query("SELECT v.visit_id FROM visits v LEFT JOIN billing b ON v.visit_id = b.visit_id WHERE b.bill_id IS NULL LIMIT 1")->fetch();

if($visit) {
    echo "<p>Found unbilled Visit ID: " . $visit['visit_id'] . ". Attempting to bill it...</p>";
    try {
        $stmt = $pdo->prepare("INSERT INTO billing (visit_id, amount, paid_status) VALUES (?, ?, ?)");
        if($stmt->execute([$visit['visit_id'], 50.00, 'UNPAID'])) {
            echo "<p style='color:green'>Success: Created test bill for Visit ID " . $visit['visit_id'] . "</p>";
        } else {
            echo "<p style='color:red'>Failed to insert: " . implode(" ", $stmt->errorInfo()) . "</p>";
        }
    } catch(Exception $e) {
        echo "<p style='color:red'>Exception during insert: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p>No unbilled visits available to test insertion.</p>";
}

?>
