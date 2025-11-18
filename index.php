<?php
// EcoRide Car Rental System
// Main entry point

// Load configuration
require_once __DIR__ . '/config/config.php';

// Load all classes
require_once __DIR__ . '/classes/VehicleManager.php';
require_once __DIR__ . '/classes/CustomerManager.php';
require_once __DIR__ . '/classes/BookingManager.php';
require_once __DIR__ . '/classes/InvoiceManager.php';

class EcoRideSystem {
    private $vehicleManager;
    private $customerManager;
    private $bookingManager;
    private $invoiceManager;

    public function __construct() {
        $this->vehicleManager = new VehicleManager();
        $this->customerManager = new CustomerManager();
        $this->bookingManager = new BookingManager();
        $this->invoiceManager = new InvoiceManager();
    }

    // main loop
    public function start() {
        $this->clearScreen();
        $this->showWelcome();
        
        while (true) {
            $this->showMainMenu();
            $choice = $this->getInput("\nEnter your choice: ");
            
            switch ($choice) {
                case '1':
                    $this->vehicleMenu();
                    break;
                case '2':
                    $this->customerMenu();
                    break;
                case '3':
                    $this->bookingMenu();
                    break;
                case '4':
                    $this->invoiceMenu();
                    break;
                case '5':
                    echo "\nThank you for using EcoRide Car Rental System!\n";
                    echo "Have a great day!\n";
                    exit(0);
                default:
                    echo "\n[ERROR] Invalid choice. Please try again.\n";
                    $this->pause();
            }
        }
    }

    private function vehicleMenu() {
        while (true) {
            $this->clearScreen();
            echo "===========================================\n";
            echo "      VEHICLE MANAGEMENT\n";
            echo "===========================================\n";
            echo "1. Add New Vehicle\n";
            echo "2. Update Vehicle\n";
            echo "3. Remove Vehicle\n";
            echo "4. View All Vehicles\n";
            echo "5. View Available Vehicles\n";
            echo "6. View Vehicles by Category\n";
            echo "7. Change Vehicle Status\n";
            echo "8. Back to Main Menu\n";
            echo "===========================================\n";

            $choice = $this->getInput("\nEnter your choice: ");

            switch ($choice) {
                case '1':
                    $this->addVehicle();
                    break;
                case '2':
                    $this->updateVehicle();
                    break;
                case '3':
                    $this->removeVehicle();
                    break;
                case '4':
                    $this->viewAllVehicles();
                    break;
                case '5':
                    $this->viewAvailableVehicles();
                    break;
                case '6':
                    $this->viewVehiclesByCategory();
                    break;
                case '7':
                    $this->changeVehicleStatus();
                    break;
                case '8':
                    return;
                default:
                    echo "\n[ERROR] Invalid choice.\n";
                    $this->pause();
            }
        }
    }

    /**
     * Customer Management Menu
     */
    private function customerMenu() {
        while (true) {
            $this->clearScreen();
            echo "===========================================\n";
            echo "      CUSTOMER MANAGEMENT\n";
            echo "===========================================\n";
            echo "1. Register New Customer\n";
            echo "2. Update Customer Information\n";
            echo "3. Search Customer by Name\n";
            echo "4. View Customer by ID\n";
            echo "5. View All Customers\n";
            echo "6. Back to Main Menu\n";
            echo "===========================================\n";

            $choice = $this->getInput("\nEnter your choice: ");

            switch ($choice) {
                case '1':
                    $this->registerCustomer();
                    break;
                case '2':
                    $this->updateCustomer();
                    break;
                case '3':
                    $this->searchCustomer();
                    break;
                case '4':
                    $this->viewCustomerById();
                    break;
                case '5':
                    $this->viewAllCustomers();
                    break;
                case '6':
                    return;
                default:
                    echo "\n[ERROR] Invalid choice.\n";
                    $this->pause();
            }
        }
    }

    /**
     * Booking Management Menu
     */
    private function bookingMenu() {
        while (true) {
            $this->clearScreen();
            echo "===========================================\n";
            echo "      BOOKING MANAGEMENT\n";
            echo "===========================================\n";
            echo "1. Create New Booking\n";
            echo "2. Update Booking Kilometers\n";
            echo "3. Cancel Booking\n";
            echo "4. Complete Booking\n";
            echo "5. View Booking by ID\n";
            echo "6. Search Bookings by Customer Name\n";
            echo "7. View Bookings by Date\n";
            echo "8. View All Bookings\n";
            echo "9. Back to Main Menu\n";
            echo "===========================================\n";

            $choice = $this->getInput("\nEnter your choice: ");

            switch ($choice) {
                case '1':
                    $this->createBooking();
                    break;
                case '2':
                    $this->updateBookingKm();
                    break;
                case '3':
                    $this->cancelBooking();
                    break;
                case '4':
                    $this->completeBooking();
                    break;
                case '5':
                    $this->viewBookingById();
                    break;
                case '6':
                    $this->searchBookingsByCustomer();
                    break;
                case '7':
                    $this->viewBookingsByDate();
                    break;
                case '8':
                    $this->viewAllBookings();
                    break;
                case '9':
                    return;
                default:
                    echo "\n[ERROR] Invalid choice.\n";
                    $this->pause();
            }
        }
    }

    /**
     * Invoice Management Menu
     */
    private function invoiceMenu() {
        while (true) {
            $this->clearScreen();
            echo "===========================================\n";
            echo "      INVOICE MANAGEMENT\n";
            echo "===========================================\n";
            echo "1. Generate Invoice for Booking\n";
            echo "2. View Invoice by ID\n";
            echo "3. View Invoice by Booking ID\n";
            echo "4. View Invoices by Customer\n";
            echo "5. Back to Main Menu\n";
            echo "===========================================\n";

            $choice = $this->getInput("\nEnter your choice: ");

            switch ($choice) {
                case '1':
                    $this->generateInvoice();
                    break;
                case '2':
                    $this->viewInvoiceById();
                    break;
                case '3':
                    $this->viewInvoiceByBookingId();
                    break;
                case '4':
                    $this->viewInvoicesByCustomer();
                    break;
                case '5':
                    return;
                default:
                    echo "\n[ERROR] Invalid choice.\n";
                    $this->pause();
            }
        }
    }

    // Vehicle Operations
    private function addVehicle() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         ADD NEW VEHICLE\n";
        echo "===========================================\n\n";

        echo "Available Categories:\n";
        echo "1. Compact Petrol Car (LKR 5,000/day)\n";
        echo "2. Hybrid Car (LKR 7,500/day)\n";
        echo "3. Electric Car (LKR 10,000/day)\n";
        echo "4. Luxury SUV (LKR 15,000/day)\n\n";

        $carId = strtoupper($this->getInput("Enter Car ID (e.g., CAR009): "));
        $model = $this->getInput("Enter Model: ");
        $categoryChoice = $this->getInput("Select Category (1-4): ");

        $categories = [
            '1' => 'Compact Petrol Car',
            '2' => 'Hybrid Car',
            '3' => 'Electric Car',
            '4' => 'Luxury SUV'
        ];

        if (!isset($categories[$categoryChoice])) {
            echo "\n[ERROR] Invalid category choice.\n";
            $this->pause();
            return;
        }

        $result = $this->vehicleManager->addVehicle($carId, $model, $categories[$categoryChoice]);
        
        if ($result['success']) {
            echo "\n[OK] " . $result['message'] . "\n\n";
            echo $result['vehicle']->displayInfo() . "\n";
        } else {
            echo "\n[ERROR] " . $result['message'] . "\n";
        }
        
        $this->pause();
    }

    private function updateVehicle() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         UPDATE VEHICLE\n";
        echo "===========================================\n\n";

        $carId = strtoupper($this->getInput("Enter Car ID: "));
        $vehicle = $this->vehicleManager->getVehicleById($carId);

        if (!$vehicle) {
            echo "\n[ERROR] Vehicle not found.\n";
            $this->pause();
            return;
        }

        echo "\nCurrent Vehicle Details:\n";
        echo $vehicle->displayInfo() . "\n\n";

        $model = $this->getInput("Enter new Model (or press Enter to skip): ");
        $status = $this->getInput("Enter new Status [Available/Reserved/Under Maintenance] (or press Enter to skip): ");

        $result = $this->vehicleManager->updateVehicle(
            $carId,
            !empty($model) ? $model : null,
            !empty($status) ? $status : null
        );

        echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        $this->pause();
    }

    private function removeVehicle() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         REMOVE VEHICLE\n";
        echo "===========================================\n\n";

        $carId = strtoupper($this->getInput("Enter Car ID: "));
        $vehicle = $this->vehicleManager->getVehicleById($carId);

        if (!$vehicle) {
            echo "\n[ERROR] Vehicle not found.\n";
            $this->pause();
            return;
        }

        echo "\n" . $vehicle->displayInfo() . "\n\n";
        $confirm = $this->getInput("Are you sure you want to remove this vehicle? (yes/no): ");

        if (strtolower($confirm) === 'yes') {
            $result = $this->vehicleManager->removeVehicle($carId);
            echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        } else {
            echo "\nOperation cancelled.\n";
        }
        
        $this->pause();
    }

    private function viewAllVehicles() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         ALL VEHICLES\n";
        echo "===========================================\n\n";

        $vehicles = $this->vehicleManager->getAllVehicles();

        if (empty($vehicles)) {
            echo "No vehicles found.\n";
        } else {
            foreach ($vehicles as $vehicle) {
                echo $vehicle->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Vehicles: " . count($vehicles) . "\n";
        }

        $this->pause();
    }

    private function viewAvailableVehicles() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         AVAILABLE VEHICLES\n";
        echo "===========================================\n\n";

        $vehicles = $this->vehicleManager->getAvailableVehicles();

        if (empty($vehicles)) {
            echo "No available vehicles found.\n";
        } else {
            foreach ($vehicles as $vehicle) {
                echo $vehicle->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Available: " . count($vehicles) . "\n";
        }

        $this->pause();
    }

    private function viewVehiclesByCategory() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      VIEW VEHICLES BY CATEGORY\n";
        echo "===========================================\n\n";

        echo "1. Compact Petrol Car\n";
        echo "2. Hybrid Car\n";
        echo "3. Electric Car\n";
        echo "4. Luxury SUV\n\n";

        $choice = $this->getInput("Select Category (1-4): ");

        $categories = [
            '1' => 'Compact Petrol Car',
            '2' => 'Hybrid Car',
            '3' => 'Electric Car',
            '4' => 'Luxury SUV'
        ];

        if (!isset($categories[$choice])) {
            echo "\n[ERROR] Invalid category choice.\n";
            $this->pause();
            return;
        }

        $vehicles = $this->vehicleManager->getVehiclesByCategory($categories[$choice]);

        echo "\n--- " . $categories[$choice] . " ---\n\n";

        if (empty($vehicles)) {
            echo "No vehicles found in this category.\n";
        } else {
            foreach ($vehicles as $vehicle) {
                echo $vehicle->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal: " . count($vehicles) . "\n";
        }

        $this->pause();
    }

    private function changeVehicleStatus() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      CHANGE VEHICLE STATUS\n";
        echo "===========================================\n\n";

        $carId = strtoupper($this->getInput("Enter Car ID: "));
        $vehicle = $this->vehicleManager->getVehicleById($carId);

        if (!$vehicle) {
            echo "\n[ERROR] Vehicle not found.\n";
            $this->pause();
            return;
        }

        echo "\nCurrent Status: " . $vehicle->getAvailabilityStatus() . "\n\n";
        echo "1. Available\n";
        echo "2. Reserved\n";
        echo "3. Under Maintenance\n\n";

        $choice = $this->getInput("Select new status (1-3): ");

        $statuses = [
            '1' => 'Available',
            '2' => 'Reserved',
            '3' => 'Under Maintenance'
        ];

        if (!isset($statuses[$choice])) {
            echo "\n[ERROR] Invalid status choice.\n";
            $this->pause();
            return;
        }

        $result = $this->vehicleManager->changeAvailabilityStatus($carId, $statuses[$choice]);
        echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        $this->pause();
    }

    // Customer Operations
    private function registerCustomer() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      REGISTER NEW CUSTOMER\n";
        echo "===========================================\n\n";

        $nicOrPassport = $this->getInput("Enter NIC/Passport: ");
        $name = $this->getInput("Enter Name: ");
        $contact = $this->getInput("Enter Contact Number: ");
        $email = $this->getInput("Enter Email: ");

        $result = $this->customerManager->registerCustomer($nicOrPassport, $name, $contact, $email);

        if ($result['success']) {
            echo "\n[OK] " . $result['message'] . "\n\n";
            echo $result['customer']->displayInfo() . "\n";
        } else {
            echo "\n[ERROR] " . $result['message'] . "\n";
        }

        $this->pause();
    }

    private function updateCustomer() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      UPDATE CUSTOMER\n";
        echo "===========================================\n\n";

        $customerId = strtoupper($this->getInput("Enter Customer ID: "));
        $customer = $this->customerManager->getCustomerById($customerId);

        if (!$customer) {
            echo "\n[ERROR] Customer not found.\n";
            $this->pause();
            return;
        }

        echo "\nCurrent Customer Details:\n";
        echo $customer->displayInfo() . "\n\n";

        $name = $this->getInput("Enter new Name (or press Enter to skip): ");
        $contact = $this->getInput("Enter new Contact Number (or press Enter to skip): ");
        $email = $this->getInput("Enter new Email (or press Enter to skip): ");

        $result = $this->customerManager->updateCustomer(
            $customerId,
            !empty($name) ? $name : null,
            !empty($contact) ? $contact : null,
            !empty($email) ? $email : null
        );

        echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        $this->pause();
    }

    private function searchCustomer() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      SEARCH CUSTOMER BY NAME\n";
        echo "===========================================\n\n";

        $name = $this->getInput("Enter customer name (partial match allowed): ");
        $customers = $this->customerManager->searchCustomersByName($name);

        if (empty($customers)) {
            echo "\nNo customers found.\n";
        } else {
            echo "\n";
            foreach ($customers as $customer) {
                echo $customer->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Found: " . count($customers) . "\n";
        }

        $this->pause();
    }

    private function viewCustomerById() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      VIEW CUSTOMER BY ID\n";
        echo "===========================================\n\n";

        $customerId = strtoupper($this->getInput("Enter Customer ID: "));
        $customer = $this->customerManager->getCustomerById($customerId);

        if ($customer) {
            echo "\n" . $customer->displayInfo() . "\n";
        } else {
            echo "\n[ERROR] Customer not found.\n";
        }

        $this->pause();
    }

    private function viewAllCustomers() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         ALL CUSTOMERS\n";
        echo "===========================================\n\n";

        $customers = $this->customerManager->getAllCustomers();

        if (empty($customers)) {
            echo "No customers found.\n";
        } else {
            foreach ($customers as $customer) {
                echo $customer->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Customers: " . count($customers) . "\n";
        }

        $this->pause();
    }

    // Booking Operations
    private function createBooking() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      CREATE NEW BOOKING\n";
        echo "===========================================\n\n";

        $customerList = $this->customerManager->getAllCustomers();
        if (empty($customerList)) {
            echo "No customers registered. Please register a customer first.\n";
            $this->pause();
            return;
        }
        
        foreach ($customerList as $cust) {
            echo $cust->getCustomerId() . " - " . $cust->getName() . "\n";
        }
        echo "-------------------------------------------\n\n";

        $customerId = strtoupper($this->getInput("Enter Customer ID: "));
        $customer = $this->customerManager->getCustomerById($customerId);

        if (!$customer) {
            echo "\n[ERROR] Customer not found.\n";
            $this->pause();
            return;
        }

        echo "\nCustomer: " . $customer->getName() . "\n\n";

        // Show available vehicles
        echo "Available Vehicles:\n";
        echo "-------------------------------------------\n";
        $vehicles = $this->vehicleManager->getAvailableVehicles();
        if (empty($vehicles)) {
            echo "No vehicles available.\n";
            $this->pause();
            return;
        }

        foreach ($vehicles as $vehicle) {
            echo $vehicle->getCarId() . " - " . $vehicle->getModel() . " (" . $vehicle->getCategory() . ")\n";
        }
        echo "-------------------------------------------\n\n";

        $carId = strtoupper($this->getInput("Enter Car ID: "));
        $startDate = $this->getInput("Enter Rental Start Date (YYYY-MM-DD): ");
        $endDate = $this->getInput("Enter Rental End Date (YYYY-MM-DD): ");
        $totalKm = $this->getInput("Enter Expected Total Kilometers: ");

        $result = $this->bookingManager->createBooking($customerId, $carId, $startDate, $endDate, $totalKm);

        if ($result['success']) {
            echo "\n[OK] " . $result['message'] . "\n\n";
            echo $result['booking']->displayInfo() . "\n";
            echo "\nDeposit of LKR " . number_format(REFUNDABLE_DEPOSIT, 2) . " has been charged.\n";
        } else {
            echo "\n[ERROR] " . $result['message'] . "\n";
        }

        $this->pause();
    }

    private function viewAllBookingsList() {
        $this->clearScreen();
          $bookingList = $this->bookingManager->getAllBookings();
        if (empty($bookingList)) {
            echo "No bookings found.\n";
            $this->pause();
            return;
        }
        foreach ($bookingList as $booking) {
            // Get customer name
            $customer = $this->customerManager->getCustomerById($booking->getCustomerId());
            $customerName = $customer ? $customer->getName() : $booking->getCustomerId();
            echo $booking->getBookingId() . " - " . $customerName . " - Car: " . $booking->getCarId() . "\n";
        }
        echo "-------------------------------------------\n\n";
    }

    private function updateBookingKm() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      UPDATE BOOKING KILOMETERS\n";
        echo "===========================================\n\n";
        $this->viewAllBookingsList();

        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        $booking = $this->bookingManager->getBookingById($bookingId);

        if (!$booking) {
            echo "\n[ERROR] Booking not found.\n";
            $this->pause();
            return;
        }

        echo "\n" . $booking->displayInfo() . "\n\n";
        $newKm = $this->getInput("Enter new Total Kilometers: ");

        $result = $this->bookingManager->updateBookingKilometers($bookingId, $newKm);
        echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        $this->pause();
    }

    private function cancelBooking() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      CANCEL BOOKING\n";
        echo "===========================================\n\n";
        $this->viewAllBookingsList();

        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        $booking = $this->bookingManager->getBookingById($bookingId);

        if (!$booking) {
            echo "\n[ERROR] Booking not found.\n";
            $this->pause();
            return;
        }

        echo "\n" . $booking->displayInfo() . "\n\n";
        $confirm = $this->getInput("Are you sure you want to cancel this booking? (yes/no): ");

        if (strtolower($confirm) === 'yes') {
            $result = $this->bookingManager->cancelBooking($bookingId);
            echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        } else {
            echo "\nOperation cancelled.\n";
        }

        $this->pause();
    }

    private function completeBooking() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      COMPLETE BOOKING\n";
        echo "===========================================\n\n";
        $this->viewAllBookingsList();

        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        $booking = $this->bookingManager->getBookingById($bookingId);

        if (!$booking) {
            echo "\n[ERROR] Booking not found.\n";
            $this->pause();
            return;
        }

        echo "\n" . $booking->displayInfo() . "\n\n";
        $confirm = $this->getInput("Mark this booking as completed? (yes/no): ");

        if (strtolower($confirm) === 'yes') {
            $result = $this->bookingManager->completeBooking($bookingId);
            echo "\n" . ($result['success'] ? "[OK]" : "[ERROR]") . " " . $result['message'] . "\n";
        } else {
            echo "\nOperation cancelled.\n";
        }

        $this->pause();
    }

    private function viewBookingById() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      VIEW BOOKING BY ID\n";
        echo "===========================================\n\n";

        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        $booking = $this->bookingManager->getBookingById($bookingId);

        if ($booking) {
            echo "\n" . $booking->displayInfo() . "\n";
        } else {
            echo "\n[ERROR] Booking not found.\n";
        }

        $this->pause();
    }

    private function searchBookingsByCustomer() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "   SEARCH BOOKINGS BY CUSTOMER NAME\n";
        echo "===========================================\n\n";

        $name = $this->getInput("Enter customer name: ");
        $bookings = $this->bookingManager->searchBookingsByCustomerName($name);

        if (empty($bookings)) {
            echo "\nNo bookings found.\n";
        } else {
            echo "\n";
            foreach ($bookings as $booking) {
                echo $booking->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Found: " . count($bookings) . "\n";
        }

        $this->pause();
    }

    private function viewBookingsByDate() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      VIEW BOOKINGS BY DATE\n";
        echo "===========================================\n\n";

        $date = $this->getInput("Enter date (YYYY-MM-DD): ");
        $bookings = $this->bookingManager->getBookingsByRentalDate($date);

        if (empty($bookings)) {
            echo "\nNo bookings found for this date.\n";
        } else {
            echo "\n";
            foreach ($bookings as $booking) {
                echo $booking->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal: " . count($bookings) . "\n";
        }

        $this->pause();
    }

    private function viewAllBookings() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "         ALL BOOKINGS\n";
        echo "===========================================\n\n";

        $bookings = $this->bookingManager->getAllBookings();

        if (empty($bookings)) {
            echo "No bookings found.\n";
        } else {
            foreach ($bookings as $booking) {
                echo $booking->displayInfo() . "\n";
                echo "-------------------------------------------\n";
            }
            echo "\nTotal Bookings: " . count($bookings) . "\n";
        }

        $this->pause();
    }

    // Invoice Operations
    private function generateInvoice() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      GENERATE INVOICE\n";
        echo "===========================================\n\n";
        
        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        
        $result = $this->invoiceManager->generateInvoice($bookingId);

        if ($result['success']) {
            echo "\n[OK] " . $result['message'] . "\n";
            echo $result['invoice']->generateInvoice();
        } else {
            echo "\n[ERROR] " . $result['message'] . "\n";
        }

        $this->pause();
    }

    private function viewInvoiceById() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "      VIEW INVOICE BY ID\n";
        echo "===========================================\n\n";

        $invoiceId = strtoupper($this->getInput("Enter Invoice ID: "));
        $invoice = $this->invoiceManager->getInvoiceById($invoiceId);

        if ($invoice) {
            echo $invoice->generateInvoice();
        } else {
            echo "\n[ERROR] Invoice not found.\n";
        }

        $this->pause();
    }

    private function viewInvoiceByBookingId() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "   VIEW INVOICE BY BOOKING ID\n";
        echo "===========================================\n\n";

        $bookingId = strtoupper($this->getInput("Enter Booking ID: "));
        $invoice = $this->invoiceManager->getInvoiceByBookingId($bookingId);

        if ($invoice) {
            echo $invoice->generateInvoice();
        } else {
            echo "\n[ERROR] No invoice found for this booking.\n";
        }

        $this->pause();
    }

    private function viewInvoicesByCustomer() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "   VIEW INVOICES BY CUSTOMER\n";
        echo "===========================================\n\n";

        $customerId = strtoupper($this->getInput("Enter Customer ID: "));
        $customer = $this->customerManager->getCustomerById($customerId);

        if (!$customer) {
            echo "\n[ERROR] Customer not found.\n";
            $this->pause();
            return;
        }

        $invoices = $this->invoiceManager->getInvoicesByCustomerId($customerId);

        if (empty($invoices)) {
            echo "\nNo invoices found for this customer.\n";
        } else {
            echo "\nCustomer: " . $customer->getName() . "\n";
            echo "Total Invoices: " . count($invoices) . "\n\n";
            
            foreach ($invoices as $invoice) {
                echo $invoice->generateInvoice();
                echo "\n";
            }
        }

        $this->pause();
    }

    // UI Helper Methods
    private function showWelcome() {
        echo "===========================================\n";
        echo "                                           \n";
        echo "    ECORIDE CAR RENTAL SYSTEM              \n";
        echo "    Affordable & Eco-Friendly Vehicles     \n";
        echo "                                           \n";
        echo "===========================================\n\n";
        $this->pause();
    }

    private function showMainMenu() {
        $this->clearScreen();
        echo "===========================================\n";
        echo "           MAIN MENU\n";
        echo "===========================================\n";
        echo "1. Vehicle Management\n";
        echo "2. Customer Management\n";
        echo "3. Booking Management\n";
        echo "4. Invoice Management\n";
        echo "5. Exit\n";
        echo "===========================================\n";
    }

    private function getInput($prompt) {
        echo $prompt;
        return trim(fgets(STDIN));
    }

    private function pause() {
        echo "\nPress Enter to continue...";
        fgets(STDIN);
    }

    private function clearScreen() {
        // Works on both Windows and Unix systems
        // Note: Sometimes doesn't work in some terminals, but it's just cosmetic
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            system('cls');
        } else {
            system('clear');
        }
    }
}

// Start the application
try {
    $app = new EcoRideSystem();
    $app->start();
} catch (Exception $e) {
    echo "\n[ERROR] System Error: " . $e->getMessage() . "\n";
    echo "Please ensure the database is set up correctly.\n";
    echo "Run: php database/setup.php\n";
}
?>
