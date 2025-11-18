<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Invoice.php';
require_once __DIR__ . '/BookingManager.php';

class InvoiceManager {
    private $db;
    private $conn;
    private $bookingManager;
    private $vehicleManager;
    private $customerManager;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
        $this->bookingManager = new BookingManager();
        $this->vehicleManager = new VehicleManager();
        $this->customerManager = new CustomerManager();
    }

    public function generateInvoice($bookingId) {
        try {
            // Get booking details
            $booking = $this->bookingManager->getBookingById($bookingId);
            if (!$booking) {
                return ['success' => false, 'message' => 'Booking not found'];
            }

            // Get vehicle details
            $vehicle = $this->vehicleManager->getVehicleById($booking->getCarId());
            if (!$vehicle) {
                return ['success' => false, 'message' => 'Vehicle not found'];
            }

            // Get customer details
            $customer = $this->customerManager->getCustomerById($booking->getCustomerId());
            if (!$customer) {
                return ['success' => false, 'message' => 'Customer not found'];
            }

            // Check if invoice already exists
            $existingInvoice = $this->getInvoiceByBookingId($bookingId);
            if ($existingInvoice) {
                return ['success' => false, 'message' => 'Invoice already exists for this booking', 'invoice' => $existingInvoice];
            }

            // Generate invoice ID
            $invoiceId = $this->generateInvoiceId();

            // Create invoice object
            $invoice = new Invoice($invoiceId, $booking, $vehicle, $customer);

            // Save invoice to database
            $query = "INSERT INTO invoices (invoice_id, booking_id, customer_id, car_id, base_price, 
                      extra_km_charges, discount, subtotal, tax, total_amount, deposit_deducted, 
                      final_payable, generated_at) 
                      VALUES (:invoice_id, :booking_id, :customer_id, :car_id, :base_price, 
                      :extra_km_charges, :discount, :subtotal, :tax, :total_amount, :deposit_deducted, 
                      :final_payable, :generated_at)";
            
            $stmt = $this->conn->prepare($query);
            
            $data = $invoice->toArray();
            $stmt->bindParam(':invoice_id', $data['invoiceId']);
            $stmt->bindParam(':booking_id', $data['bookingId']);
            $stmt->bindParam(':customer_id', $data['customerId']);
            $stmt->bindParam(':car_id', $data['carId']);
            $stmt->bindParam(':base_price', $data['basePrice']);
            $stmt->bindParam(':extra_km_charges', $data['extraKmCharges']);
            $stmt->bindParam(':discount', $data['discount']);
            $stmt->bindParam(':subtotal', $data['subtotal']);
            $stmt->bindParam(':tax', $data['tax']);
            $stmt->bindParam(':total_amount', $data['totalAmount']);
            $stmt->bindParam(':deposit_deducted', $data['depositDeducted']);
            $stmt->bindParam(':final_payable', $data['finalPayable']);
            $stmt->bindParam(':generated_at', $data['generatedAt']);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Invoice generated successfully', 'invoice' => $invoice];
            }

            return ['success' => false, 'message' => 'Failed to generate invoice'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Generate unique invoice ID
     */
    private function generateInvoiceId() {
        $query = "SELECT invoice_id FROM invoices ORDER BY invoice_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $lastId = intval(substr($row['invoice_id'], 3));
            return 'INV' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);
        }

        return 'INV00001';
    }

    /**
     * Get invoice by ID
     */
    public function getInvoiceById($invoiceId) {
        try {
            $query = "SELECT * FROM invoices WHERE invoice_id = :invoice_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':invoice_id', $invoiceId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Reconstruct invoice with booking, vehicle, and customer
                $booking = $this->bookingManager->getBookingById($row['booking_id']);
                $vehicle = $this->vehicleManager->getVehicleById($row['car_id']);
                $customer = $this->customerManager->getCustomerById($row['customer_id']);

                return new Invoice($row['invoice_id'], $booking, $vehicle, $customer);
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Get invoice by booking ID
     */
    public function getInvoiceByBookingId($bookingId) {
        try {
            $query = "SELECT * FROM invoices WHERE booking_id = :booking_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Reconstruct invoice with booking, vehicle, and customer
                $booking = $this->bookingManager->getBookingById($row['booking_id']);
                $vehicle = $this->vehicleManager->getVehicleById($row['car_id']);
                $customer = $this->customerManager->getCustomerById($row['customer_id']);

                return new Invoice($row['invoice_id'], $booking, $vehicle, $customer);
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Get all invoices for a customer
     */
    public function getInvoicesByCustomerId($customerId) {
        try {
            $query = "SELECT * FROM invoices WHERE customer_id = :customer_id ORDER BY generated_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':customer_id', $customerId);
            $stmt->execute();

            $invoices = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $booking = $this->bookingManager->getBookingById($row['booking_id']);
                $vehicle = $this->vehicleManager->getVehicleById($row['car_id']);
                $customer = $this->customerManager->getCustomerById($row['customer_id']);

                $invoices[] = new Invoice($row['invoice_id'], $booking, $vehicle, $customer);
            }

            return $invoices;
        } catch (PDOException $e) {
            return [];
        }
    }
}
?>
