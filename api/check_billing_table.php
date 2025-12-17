<?php
// api/check_billing_table.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include 'config.php';

echo "<h1>Billing Check</h1>";

// 1. Describe Table
echo "<h2>Table Structure</h2>";
try {
    $stmt = $pdo->query("DESCRIBE billing");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";
} catch(Exception $e) {
    echo "Error describing table: " . $e->getMessage();
}

// 2. Select All content
echo "<h2>All Rows in Billing</h2>";
try {
    $stmt = $pdo->query("SELECT * FROM billing");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($rows);
    echo "</pre>";
} catch(Exception $e) {
    echo "Error selecting rows: " . $e->getMessage();
}
?>
