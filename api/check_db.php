<?php
// Save as api/check_db.php
echo "<h1>Database Diagnostics</h1>";

try {
    include 'config.php';
    echo "<p style='color:green'>✅ Database Connection Successful</p>";
    
    // Check if 'users' table exists
    $tableCheck = $pdo->query("SHOW TABLES LIKE 'users'");
    if($tableCheck->rowCount() == 0) {
        die("<h2 style='color:red'>❌ Error: Table 'users' does not exist. Please import hospital.sql</h2>");
    }
    echo "<p style='color:green'>✅ Table 'users' exists</p>";

    // Check if 'password' column exists
    $colCheck = $pdo->query("SHOW COLUMNS FROM users LIKE 'password'");
    if($colCheck->rowCount() == 0) {
        die("<h2 style='color:red'>❌ Error: Column 'password' missing.</h2>
             <p>You have the old database schema.</p>
             <p><strong>Fix:</strong> Open phpMyAdmin, DROP the 'hospital_db', and import 'database/hospital.sql' again.</p>");
    }
    echo "<p style='color:green'>✅ Column 'password' exists</p>";
    
    echo "<h2>Everything looks correct! The 500 error might be something else.</h2>";
    echo "<p>Try logging in again.</p>";

} catch (Exception $e) {
    echo "<h2 style='color:red'>❌ Fatal Error: " . $e->getMessage() . "</h2>";
}
?>
