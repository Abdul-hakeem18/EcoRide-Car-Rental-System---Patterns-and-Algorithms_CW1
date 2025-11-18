<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Customer.php';

class CustomerManager {
    private $db;
    private $conn;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function registerCustomer($nicOrPassport, $name, $contactNumber, $email) {
        try {
            // Check if NIC/Passport already exists
            $query = "SELECT customer_id FROM customers WHERE nic_or_passport = :nic_or_passport";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nic_or_passport', $nicOrPassport);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Customer with this NIC/Passport already exists'];
            }

            // Generate customer ID
            $customerId = $this->generateCustomerId();

            // Create customer object
            $customer = new Customer($customerId, $nicOrPassport, $name, $contactNumber, $email);

            // Validate customer details
            $validation = $customer->validate();
            if ($validation !== true) {
                return ['success' => false, 'message' => implode(', ', $validation)];
            }

            // Insert customer
            $query = "INSERT INTO customers (customer_id, nic_or_passport, name, contact_number, email, registration_date) 
                      VALUES (:customer_id, :nic_or_passport, :name, :contact_number, :email, :registration_date)";
            
            $stmt = $this->conn->prepare($query);
            
            $data = $customer->toArray();
            $stmt->bindParam(':customer_id', $data['customerId']);
            $stmt->bindParam(':nic_or_passport', $data['nicOrPassport']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':contact_number', $data['contactNumber']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':registration_date', $data['registrationDate']);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Customer registered successfully', 'customer' => $customer];
            }

            return ['success' => false, 'message' => 'Failed to register customer'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    // Format: CUST0001, CUST0002, etc.
    private function generateCustomerId() {
        $query = "SELECT customer_id FROM customers ORDER BY customer_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $lastId = intval(substr($row['customer_id'], 4));
            return 'CUST' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
        }

        return 'CUST0001';
    }

    /**
     * Update customer information
     */
    public function updateCustomer($customerId, $name = null, $contactNumber = null, $email = null) {
        try {
            $customer = $this->getCustomerById($customerId);
            
            if (!$customer) {
                return ['success' => false, 'message' => 'Customer not found'];
            }

            $updates = [];
            $params = [':customer_id' => $customerId];

            if ($name !== null) {
                $updates[] = "name = :name";
                $params[':name'] = $name;
            }

            if ($contactNumber !== null) {
                $updates[] = "contact_number = :contact_number";
                $params[':contact_number'] = $contactNumber;
            }

            if ($email !== null) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    return ['success' => false, 'message' => 'Invalid email format'];
                }
                $updates[] = "email = :email";
                $params[':email'] = $email;
            }

            if (empty($updates)) {
                return ['success' => false, 'message' => 'No updates provided'];
            }

            $query = "UPDATE customers SET " . implode(', ', $updates) . " WHERE customer_id = :customer_id";
            $stmt = $this->conn->prepare($query);

            if ($stmt->execute($params)) {
                return ['success' => true, 'message' => 'Customer updated successfully'];
            }

            return ['success' => false, 'message' => 'Failed to update customer'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get customer by ID
     */
    public function getCustomerById($customerId) {
        try {
            $query = "SELECT * FROM customers WHERE customer_id = :customer_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':customer_id', $customerId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return new Customer(
                    $row['customer_id'],
                    $row['nic_or_passport'],
                    $row['name'],
                    $row['contact_number'],
                    $row['email']
                );
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Get customer by NIC/Passport
     */
    public function getCustomerByNicOrPassport($nicOrPassport) {
        try {
            $query = "SELECT * FROM customers WHERE nic_or_passport = :nic_or_passport";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nic_or_passport', $nicOrPassport);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return new Customer(
                    $row['customer_id'],
                    $row['nic_or_passport'],
                    $row['name'],
                    $row['contact_number'],
                    $row['email']
                );
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Search customers by name
     */
    public function searchCustomersByName($name) {
        try {
            $query = "SELECT * FROM customers WHERE name LIKE :name ORDER BY name";
            $stmt = $this->conn->prepare($query);
            $searchTerm = "%$name%";
            $stmt->bindParam(':name', $searchTerm);
            $stmt->execute();

            $customers = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $customers[] = new Customer(
                    $row['customer_id'],
                    $row['nic_or_passport'],
                    $row['name'],
                    $row['contact_number'],
                    $row['email']
                );
            }

            return $customers;
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get all customers
     */
    public function getAllCustomers() {
        try {
            $query = "SELECT * FROM customers ORDER BY name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $customers = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $customers[] = new Customer(
                    $row['customer_id'],
                    $row['nic_or_passport'],
                    $row['name'],
                    $row['contact_number'],
                    $row['email']
                );
            }

            return $customers;
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
