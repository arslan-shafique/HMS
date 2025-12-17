<?php
// Save this as debug.php in your HMS/api folder and visit http://localhost/HMS/api/debug.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "1. PHP is working.<br>";

try {
    include 'config.php';
    echo "2. Config included.<br>";
    
    if(isset($pdo)) {
        echo "3. PDO object exists.<br>";
        
        $stmt = $pdo->query("SELECT * FROM users LIMIT 1");
        echo "4. Database executed query successfully.<br>";
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "5. Found user: " . print_r($user, true) . "<br>";
    } else {
        echo "3. PDO object is MISSING.<br>";
    }
} catch(Exception $e) {
    echo "ERROR caught: " . $e->getMessage();
}
?>
