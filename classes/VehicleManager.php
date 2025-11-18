<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Vehicle.php';
require_once __DIR__ . '/CompactPetrolCar.php';
require_once __DIR__ . '/HybridCar.php';
require_once __DIR__ . '/ElectricCar.php';
require_once __DIR__ . '/LuxurySUV.php';

class VehicleManager {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    private function createVehicleObject($carId, $model, $category, $availabilityStatus) {
        switch ($category) {
            case 'Compact Petrol Car':
                return new CompactPetrolCar($carId, $model, $availabilityStatus);
            case 'Hybrid Car':
                return new HybridCar($carId, $model, $availabilityStatus);
            case 'Electric Car':
                return new ElectricCar($carId, $model, $availabilityStatus);
            case 'Luxury SUV':
                return new LuxurySUV($carId, $model, $availabilityStatus);
            default:
                return null;
        }
    }

    // added duplicate check after demo broke
    public function addVehicle($carId, $model, $category) {
        try {
            // Create vehicle object to get default values
            $vehicle = $this->createVehicleObject($carId, $model, $category, 'Available');
            
            if (!$vehicle) {
                return ['success' => false, 'message' => 'Invalid vehicle category'];
            }

            // Check if car ID already exists
            $query = "SELECT car_id FROM vehicles WHERE car_id = :car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':car_id', $carId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Car ID already exists'];
            }

            // Insert vehicle
            $query = "INSERT INTO vehicles (car_id, model, category, daily_rental_price, availability_status, 
                      free_km_per_day, extra_km_charge, tax_rate) 
                      VALUES (:car_id, :model, :category, :daily_rental_price, :availability_status, 
                      :free_km_per_day, :extra_km_charge, :tax_rate)";
            
            $stmt = $this->conn->prepare($query);
            
            $data = $vehicle->toArray();
            $stmt->bindParam(':car_id', $data['carId']);
            $stmt->bindParam(':model', $data['model']);
            $stmt->bindParam(':category', $data['category']);
            $stmt->bindParam(':daily_rental_price', $data['dailyRentalPrice']);
            $stmt->bindParam(':availability_status', $data['availabilityStatus']);
            $stmt->bindParam(':free_km_per_day', $data['freeKmPerDay']);
            $stmt->bindParam(':extra_km_charge', $data['extraKmCharge']);
            $stmt->bindParam(':tax_rate', $data['taxRate']);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Vehicle added successfully', 'vehicle' => $vehicle];
            }

            return ['success' => false, 'message' => 'Failed to add vehicle'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Update vehicle information
     */
    public function updateVehicle($carId, $model = null, $availabilityStatus = null) {
        try {
            $vehicle = $this->getVehicleById($carId);
            
            if (!$vehicle) {
                return ['success' => false, 'message' => 'Vehicle not found'];
            }

            $updates = [];
            $params = [':car_id' => $carId];

            if ($model !== null) {
                $updates[] = "model = :model";
                $params[':model'] = $model;
            }

            if ($availabilityStatus !== null) {
                $validStatuses = ['Available', 'Reserved', 'Under Maintenance'];
                if (!in_array($availabilityStatus, $validStatuses)) {
                    return ['success' => false, 'message' => 'Invalid availability status'];
                }
                $updates[] = "availability_status = :availability_status";
                $params[':availability_status'] = $availabilityStatus;
            }

            if (empty($updates)) {
                return ['success' => false, 'message' => 'No updates provided'];
            }

            $query = "UPDATE vehicles SET " . implode(', ', $updates) . " WHERE car_id = :car_id";
            $stmt = $this->conn->prepare($query);

            if ($stmt->execute($params)) {
                return ['success' => true, 'message' => 'Vehicle updated successfully'];
            }

            return ['success' => false, 'message' => 'Failed to update vehicle'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Remove a vehicle from the system
     */
    public function removeVehicle($carId) {
        try {
            // Check if vehicle has active bookings
            $query = "SELECT COUNT(*) as count FROM bookings 
                      WHERE car_id = :car_id AND status IN ('Confirmed', 'Pending')";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':car_id', $carId);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result['count'] > 0) {
                return ['success' => false, 'message' => 'Cannot remove vehicle with active bookings'];
            }

            $query = "DELETE FROM vehicles WHERE car_id = :car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':car_id', $carId);

            if ($stmt->execute() && $stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Vehicle removed successfully'];
            }

            return ['success' => false, 'message' => 'Vehicle not found'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get vehicle by ID
     */
    public function getVehicleById($carId) {
        try {
            $query = "SELECT * FROM vehicles WHERE car_id = :car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':car_id', $carId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return $this->createVehicleObject(
                    $row['car_id'],
                    $row['model'],
                    $row['category'],
                    $row['availability_status']
                );
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Get all vehicles
     */
    public function getAllVehicles() {
        try {
            $query = "SELECT * FROM vehicles ORDER BY car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $vehicles = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $vehicle = $this->createVehicleObject(
                    $row['car_id'],
                    $row['model'],
                    $row['category'],
                    $row['availability_status']
                );
                if ($vehicle) {
                    $vehicles[] = $vehicle;
                }
            }

            return $vehicles;
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get available vehicles
     */
    public function getAvailableVehicles() {
        try {
            $query = "SELECT * FROM vehicles WHERE availability_status = 'Available' ORDER BY car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $vehicles = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $vehicle = $this->createVehicleObject(
                    $row['car_id'],
                    $row['model'],
                    $row['category'],
                    $row['availability_status']
                );
                if ($vehicle) {
                    $vehicles[] = $vehicle;
                }
            }

            return $vehicles;
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get vehicles by category
     */
    public function getVehiclesByCategory($category) {
        try {
            $query = "SELECT * FROM vehicles WHERE category = :category ORDER BY car_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':category', $category);
            $stmt->execute();

            $vehicles = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $vehicle = $this->createVehicleObject(
                    $row['car_id'],
                    $row['model'],
                    $row['category'],
                    $row['availability_status']
                );
                if ($vehicle) {
                    $vehicles[] = $vehicle;
                }
            }

            return $vehicles;
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Change vehicle availability status
     */
    public function changeAvailabilityStatus($carId, $status) {
        return $this->updateVehicle($carId, null, $status);
    }
}
?>
