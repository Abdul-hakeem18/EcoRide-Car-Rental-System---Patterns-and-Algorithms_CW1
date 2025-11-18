<?php
// Quick testing file - trying different things
// Don't use this in production!

require_once 'config/Database.php';
require_once 'classes/Vehicle.php';
require_once 'classes/CompactPetrolCar.php';

// Test 1: Check if vehicle creation works
echo "=== Testing Vehicle Creation ===\n";
$car = new CompactPetrolCar("TEST001", "Test Car", "Available");
echo "Car ID: " . $car->getCarId() . "\n";
echo "Model: " . $car->getModel() . "\n";
echo "Price: " . $car->getDailyRentalPrice() . "\n\n";

// Test 2: Database connection
echo "=== Testing Database ===\n";
try {
    $db = new Database();
    $conn = $db->getConnection();
    if ($conn) {
        echo "Database connected successfully!\n";
        
        // Quick query test
        $query = "SELECT COUNT(*) as count FROM vehicles";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "Total vehicles in DB: " . $result['count'] . "\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";

// OLD CODE - keeping for reference
// $vehicle = new Vehicle(); // doesn't work - abstract class!
// Had to use CompactPetrolCar instead

// TODO: Test booking calculations
// TODO: Test date validation
// TODO: Clean this up before submission
?>
