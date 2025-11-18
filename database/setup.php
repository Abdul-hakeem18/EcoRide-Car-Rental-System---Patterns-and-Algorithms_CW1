<?php
// Database setup script

require_once __DIR__ . '/../config/config.php';

try {
    // Connect to MySQL without selecting a database
    $conn = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to MySQL successfully.\n\n";

    // Read SQL file
    $sqlFile = __DIR__ . '/schema.sql';
    if (!file_exists($sqlFile)) {
        die("Error: schema.sql file not found!\n");
    }

    $sql = file_get_contents($sqlFile);
    
    // Remove comments
    $sql = preg_replace('/--.*$/m', '', $sql);
    
    // Split into individual statements
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt);
        }
    );

    echo "Executing SQL statements...\n\n";

    foreach ($statements as $statement) {
        if (trim($statement)) {
            try {
                $conn->exec($statement);
                
                // Show progress
                if (stripos($statement, 'CREATE DATABASE') !== false) {
                    echo "[OK] Database created\n";
                } elseif (stripos($statement, 'USE') !== false) {
                    echo "[OK] Using database: ecoride_rental\n";
                } elseif (stripos($statement, 'CREATE TABLE') !== false) {
                    preg_match('/CREATE TABLE.*?IF NOT EXISTS\s+(\w+)/i', $statement, $matches);
                    if (!$matches) {
                        preg_match('/CREATE TABLE\s+(\w+)/i', $statement, $matches);
                    }
                    echo "[OK] Table created: " . ($matches[1] ?? 'unknown') . "\n";
                } elseif (stripos($statement, 'INSERT INTO') !== false) {
                    preg_match('/INSERT INTO\s+(\w+)/i', $statement, $matches);
                    echo "[OK] Sample data inserted into: " . ($matches[1] ?? 'unknown') . "\n";
                }
            } catch (PDOException $e) {
                echo "Warning: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "\n==============================================\n";
    echo "Database setup completed successfully!\n";
    echo "==============================================\n\n";
    echo "Database Name: " . DB_NAME . "\n";
    echo "Host: " . DB_HOST . "\n";
    echo "User: " . DB_USER . "\n\n";
    echo "You can now run the main application: php index.php\n";

} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage() . "\n";
}
?>
