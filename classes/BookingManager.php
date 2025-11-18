<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Booking.php';
require_once __DIR__ . '/VehicleManager.php';
require_once __DIR__ . '/CustomerManager.php';

class BookingManager {
    private $db;
    private $conn;
    private $vehicleManager;
    private $customerManager;

    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
        $this->vehicleManager = new VehicleManager();
        $this->customerManager = new CustomerManager();
    }

    // date logic took a while to get right
    public function createBooking($customerId, $carId, $rentalStartDate, $rentalEndDate, $totalKilometers) {
        try {
            // Verify customer exists
            $customer = $this->customerManager->getCustomerById($customerId);
            if (!$customer) {
                return ['success' => false, 'message' => 'Customer not found'];
            }

            // Verify vehicle exists and is available
            $vehicle = $this->vehicleManager->getVehicleById($carId);
            if (!$vehicle) {
                return ['success' => false, 'message' => 'Vehicle not found'];
            }

            if (!$vehicle->isAvailable()) {
                return ['success' => false, 'message' => 'Vehicle is not available (Status: ' . $vehicle->getAvailabilityStatus() . ')'];
            }

            // Generate booking ID
            $bookingId = $this->generateBookingId();

            // Create booking object
            $booking = new Booking($bookingId, $customerId, $carId, $rentalStartDate, $rentalEndDate, $totalKilometers);

            // Validate booking rules
            $validation = $booking->validate();
            if ($validation !== true) {
                return ['success' => false, 'message' => implode(', ', $validation)];
            }

            // Insert booking
            $query = "INSERT INTO bookings (booking_id, customer_id, car_id, booking_date, rental_start_date, 
                      rental_end_date, number_of_days, total_kilometers, deposit_paid, status, created_at) 
                      VALUES (:booking_id, :customer_id, :car_id, :booking_date, :rental_start_date, 
                      :rental_end_date, :number_of_days, :total_kilometers, :deposit_paid, :status, :created_at)";
            
            $stmt = $this->conn->prepare($query);
            
            $data = $booking->toArray();
            $stmt->bindParam(':booking_id', $data['bookingId']);
            $stmt->bindParam(':customer_id', $data['customerId']);
            $stmt->bindParam(':car_id', $data['carId']);
            $stmt->bindParam(':booking_date', $data['bookingDate']);
            $stmt->bindParam(':rental_start_date', $data['rentalStartDate']);
            $stmt->bindParam(':rental_end_date', $data['rentalEndDate']);
            $stmt->bindParam(':number_of_days', $data['numberOfDays']);
            $stmt->bindParam(':total_kilometers', $data['totalKilometers']);
            $stmt->bindParam(':deposit_paid', $data['depositPaid']);
            $stmt->bindParam(':status', $data['status']);
            $stmt->bindParam(':created_at', $data['createdAt']);

            if ($stmt->execute()) {
                // Update vehicle status to Reserved
                $this->vehicleManager->changeAvailabilityStatus($carId, 'Reserved');
                
                return ['success' => true, 'message' => 'Booking created successfully', 'booking' => $booking];
            }

            return ['success' => false, 'message' => 'Failed to create booking'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Generate unique booking ID
     */
    private function generateBookingId() {
        $query = "SELECT booking_id FROM bookings ORDER BY booking_id DESC LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $lastId = intval(substr($row['booking_id'], 4));
            return 'BOOK' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);
        }

        return 'BOOK0001';
    }

    /**
     * Update booking kilometers
     */
    public function updateBookingKilometers($bookingId, $totalKilometers) {
        try {
            $booking = $this->getBookingById($bookingId);
            
            if (!$booking) {
                return ['success' => false, 'message' => 'Booking not found'];
            }

            if ($booking->getStatus() === 'Cancelled') {
                return ['success' => false, 'message' => 'Cannot update cancelled booking'];
            }

            if (!$booking->canBeCancelled()) {
                return ['success' => false, 'message' => 'Update period has expired (2 days from booking)'];
            }

            $query = "UPDATE bookings SET total_kilometers = :total_kilometers WHERE booking_id = :booking_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':total_kilometers', $totalKilometers);
            $stmt->bindParam(':booking_id', $bookingId);

            if ($stmt->execute()) {
                return ['success' => true, 'message' => 'Booking updated successfully'];
            }

            return ['success' => false, 'message' => 'Failed to update booking'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Cancel a booking
     */
    public function cancelBooking($bookingId) {
        try {
            $booking = $this->getBookingById($bookingId);
            
            if (!$booking) {
                return ['success' => false, 'message' => 'Booking not found'];
            }

            if ($booking->getStatus() === 'Cancelled') {
                return ['success' => false, 'message' => 'Booking is already cancelled'];
            }

            if (!$booking->canBeCancelled()) {
                return ['success' => false, 'message' => 'Cancellation period has expired (2 days from booking)'];
            }

            $query = "UPDATE bookings SET status = 'Cancelled' WHERE booking_id = :booking_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId);

            if ($stmt->execute()) {
                // Update vehicle status back to Available
                $this->vehicleManager->changeAvailabilityStatus($booking->getCarId(), 'Available');
                
                return ['success' => true, 'message' => 'Booking cancelled successfully. Deposit will be refunded.'];
            }

            return ['success' => false, 'message' => 'Failed to cancel booking'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Complete a booking
     */
    public function completeBooking($bookingId) {
        try {
            $booking = $this->getBookingById($bookingId);
            
            if (!$booking) {
                return ['success' => false, 'message' => 'Booking not found'];
            }

            if ($booking->getStatus() === 'Completed') {
                return ['success' => false, 'message' => 'Booking is already completed'];
            }

            if ($booking->getStatus() === 'Cancelled') {
                return ['success' => false, 'message' => 'Cannot complete a cancelled booking'];
            }

            $query = "UPDATE bookings SET status = 'Completed' WHERE booking_id = :booking_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId);

            if ($stmt->execute()) {
                // Update vehicle status back to Available
                $this->vehicleManager->changeAvailabilityStatus($booking->getCarId(), 'Available');
                
                return ['success' => true, 'message' => 'Booking completed successfully'];
            }

            return ['success' => false, 'message' => 'Failed to complete booking'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

    /**
     * Get booking by ID
     */
    public function getBookingById($bookingId) {
        try {
            $query = "SELECT * FROM bookings WHERE booking_id = :booking_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':booking_id', $bookingId);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return new Booking(
                    $row['booking_id'],
                    $row['customer_id'],
                    $row['car_id'],
                    $row['rental_start_date'],
                    $row['rental_end_date'],
                    $row['total_kilometers']
                );
            }

            return null;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Search bookings by customer name
     */
    public function searchBookingsByCustomerName($name) {
        try {
            $query = "SELECT b.* FROM bookings b 
                      JOIN customers c ON b.customer_id = c.customer_id 
                      WHERE c.name LIKE :name 
                      ORDER BY b.booking_date DESC";
            $stmt = $this->conn->prepare($query);
            $searchTerm = "%$name%";
            $stmt->bindParam(':name', $searchTerm);
            $stmt->execute();

            return $this->fetchBookingsFromResult($stmt);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get bookings by rental date
     */
    public function getBookingsByRentalDate($date) {
        try {
            $query = "SELECT * FROM bookings 
                      WHERE :date BETWEEN rental_start_date AND rental_end_date 
                      ORDER BY rental_start_date";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':date', $date);
            $stmt->execute();

            return $this->fetchBookingsFromResult($stmt);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get all bookings by customer ID
     */
    public function getBookingsByCustomerId($customerId) {
        try {
            $query = "SELECT * FROM bookings WHERE customer_id = :customer_id ORDER BY booking_date DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':customer_id', $customerId);
            $stmt->execute();

            return $this->fetchBookingsFromResult($stmt);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Get all bookings
     */
    public function getAllBookings() {
        try {
            $query = "SELECT * FROM bookings WHERE `status` != 'Cancelled' ORDER BY booking_date DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $this->fetchBookingsFromResult($stmt);
        } catch (PDOException $e) {
            return [];
        }
    }

    /**
     * Helper method to fetch bookings from result set
     */
    private function fetchBookingsFromResult($stmt) {
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = new Booking(
                $row['booking_id'],
                $row['customer_id'],
                $row['car_id'],
                $row['rental_start_date'],
                $row['rental_end_date'],
                $row['total_kilometers']
            );
        }
        return $bookings;
    }
}
?>
