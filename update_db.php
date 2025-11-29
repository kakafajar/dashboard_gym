<?php
require_once 'api/config.php';

try {
    // Add description column to payments table
    $sql = "ALTER TABLE payments ADD COLUMN description TEXT NULL AFTER date";
    // Note: In the original CREATE TABLE, the date column was named 'payment_date'. 
    // Let's check the original schema in database.sql or just try to add it.
    // The original schema had: payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    
    // Let's try to add it. If it fails (already exists), we catch it.
    // Also checking if 'payment_date' is the column name.
    
    $pdo->exec("ALTER TABLE payments ADD COLUMN description TEXT NULL");
    echo "Column 'description' added successfully.";
} catch (PDOException $e) {
    echo "Error (might already exist): " . $e->getMessage();
}
?>
