<?php
// Quick script to verify database setup
try {
    $conn = new PDO('mysql:host=localhost;dbname=ecoride_rental', 'root', '');
    $stmt = $conn->query('SHOW TABLES');
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "Database: ecoride_rental\n";
    echo "=========================\n\n";
    
    foreach($tables as $table) {
        $count = $conn->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        echo "[OK] Table: $table (Records: $count)\n";
    }

    echo "\n[OK] Database setup successful!\n";
    echo "Ready to run: php index.php\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
