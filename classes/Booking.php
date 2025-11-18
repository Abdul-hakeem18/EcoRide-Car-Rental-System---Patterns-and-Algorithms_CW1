<?php
class Booking {
    private $bookingId;
    private $customerId;
    private $carId;
    private $bookingDate;
    private $rentalStartDate;
    private $rentalEndDate;
    private $numberOfDays;
    private $totalKilometers;
    private $depositPaid;
    private $status; // Pending, Confirmed, Cancelled, Completed
    private $createdAt;

    public function __construct($bookingId, $customerId, $carId, $rentalStartDate, $rentalEndDate, $totalKilometers) {
        $this->bookingId = $bookingId;
        $this->customerId = $customerId;
        $this->carId = $carId;
        $this->bookingDate = date('Y-m-d');
        $this->rentalStartDate = $rentalStartDate;
        $this->rentalEndDate = $rentalEndDate;
        $this->totalKilometers = $totalKilometers;
        $this->numberOfDays = $this->calculateDays();
        $this->depositPaid = REFUNDABLE_DEPOSIT;
        $this->status = 'Confirmed';
        $this->createdAt = date('Y-m-d H:i:s');
    }

    // Fixed: was returning 0 for same-day bookings
    private function calculateDays() {
        $start = new DateTime($this->rentalStartDate);
        $end = new DateTime($this->rentalEndDate);
        $interval = $start->diff($end);
        // echo "DEBUG: Days calculated: " . $interval->days . "\n"; // kept for testing
        return $interval->days > 0 ? $interval->days : 1;
    }

    public function getBookingId() { return $this->bookingId; }
    public function getCustomerId() { return $this->customerId; }
    public function getCarId() { return $this->carId; }
    public function getBookingDate() { return $this->bookingDate; }
    public function getRentalStartDate() { return $this->rentalStartDate; }
    public function getRentalEndDate() { return $this->rentalEndDate; }
    public function getNumberOfDays() { return $this->numberOfDays; }
    public function getTotalKilometers() { return $this->totalKilometers; }
    public function getDepositPaid() { return $this->depositPaid; }
    public function getStatus() { return $this->status; }
    public function getCreatedAt() { return $this->createdAt; }

    public function setStatus($status) {
        $validStatuses = ['Pending', 'Confirmed', 'Cancelled', 'Completed'];
        if (in_array($status, $validStatuses)) {
            $this->status = $status;
            return true;
        }
        return false;
    }

    public function setTotalKilometers($km) {
        $this->totalKilometers = $km;
    }

    public function validate() {
        $errors = [];

        // Check if booking is at least 3 days in advance
        $today = new DateTime();
        $startDate = new DateTime($this->rentalStartDate);
        $daysUntilRental = $today->diff($startDate)->days;

        if ($daysUntilRental < BOOKING_ADVANCE_DAYS) {
            $errors[] = "Booking must be made at least " . BOOKING_ADVANCE_DAYS . " days in advance";
        }

        // Check if end date is after start date
        $endDate = new DateTime($this->rentalEndDate);
        if ($endDate <= $startDate) {
            $errors[] = "Rental end date must be after start date";
        }

        if ($this->totalKilometers <= 0) {
            $errors[] = "Total kilometers must be greater than 0";
        }

        return empty($errors) ? true : $errors;
    }

    public function canBeCancelled() {
        $today = new DateTime();
        $created = new DateTime($this->createdAt);
        $daysSinceCreation = $today->diff($created)->days;

        return $daysSinceCreation <= CANCELLATION_DAYS && $this->status !== 'Cancelled';
    }

    public function qualifiesForDiscount() {
        return $this->numberOfDays >= DISCOUNT_THRESHOLD_DAYS;
    }

    public function toArray() {
        return [
            'bookingId' => $this->bookingId,
            'customerId' => $this->customerId,
            'carId' => $this->carId,
            'bookingDate' => $this->bookingDate,
            'rentalStartDate' => $this->rentalStartDate,
            'rentalEndDate' => $this->rentalEndDate,
            'numberOfDays' => $this->numberOfDays,
            'totalKilometers' => $this->totalKilometers,
            'depositPaid' => $this->depositPaid,
            'status' => $this->status,
            'createdAt' => $this->createdAt
        ];
    }

    public function displayInfo() {
        return sprintf(
            "Booking ID: %s\nCustomer ID: %s\nCar ID: %s\nBooking Date: %s\nRental Period: %s to %s (%d days)\nTotal Km: %d km\nDeposit: LKR %s\nStatus: %s",
            $this->bookingId,
            $this->customerId,
            $this->carId,
            $this->bookingDate,
            $this->rentalStartDate,
            $this->rentalEndDate,
            $this->numberOfDays,
            $this->totalKilometers,
            number_format($this->depositPaid, 2),
            $this->status
        );
    }
}
?>
