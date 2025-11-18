<?php
class Invoice {
    private $invoiceId;
    private $booking;
    private $vehicle;
    private $customer;
    private $basePrice;
    private $extraKmCharges;
    private $discount;
    private $subtotal;
    private $tax;
    private $totalAmount;
    private $depositDeducted;
    private $finalPayable;
    private $generatedAt;

    public function __construct($invoiceId, Booking $booking, Vehicle $vehicle, Customer $customer) {
        $this->invoiceId = $invoiceId;
        $this->booking = $booking;
        $this->vehicle = $vehicle;
        $this->customer = $customer;
        $this->generatedAt = date('Y-m-d H:i:s');
        $this->calculateCharges();
    }

    private function calculateCharges() {
        // 1. Base Price
        $this->basePrice = $this->vehicle->getDailyRentalPrice() * $this->booking->getNumberOfDays();

        // 2. Extra Km Charges
        $freeKm = $this->vehicle->getFreeKmPerDay() * $this->booking->getNumberOfDays();
        $totalKm = $this->booking->getTotalKilometers();
        $extraKm = max(0, $totalKm - $freeKm);
        $this->extraKmCharges = $extraKm * $this->vehicle->getExtraKmCharge();

        // 3. Discount (7+ days)
        $this->discount = 0;
        if ($this->booking->qualifiesForDiscount()) {
            // Important: discount only on base, not on extra km!
            $this->discount = ($this->basePrice * DISCOUNT_PERCENTAGE) / 100;
        }

        // 4. Calculate Subtotal
        $this->subtotal = $this->basePrice + $this->extraKmCharges - $this->discount;

        // 5. Add Tax
        $this->tax = ($this->subtotal * $this->vehicle->getTaxRate()) / 100;

        // 6. Calculate Total Amount
        $this->totalAmount = $this->subtotal + $this->tax;

        // 7. Deduct Deposit
        $this->depositDeducted = $this->booking->getDepositPaid();
        $this->finalPayable = $this->totalAmount - $this->depositDeducted;
    }

    public function getInvoiceId() {
        return $this->invoiceId;
    }

    public function getBasePrice() {
        return $this->basePrice;
    }

    public function getExtraKmCharges() {
        return $this->extraKmCharges;
    }

    public function getDiscount() {
        return $this->discount;
    }

    public function getSubtotal() {
        return $this->subtotal;
    }

    public function getTax() {
        return $this->tax;
    }

    public function getTotalAmount() {
        return $this->totalAmount;
    }

    public function getDepositDeducted() {
        return $this->depositDeducted;
    }

    public function getFinalPayable() {
        return $this->finalPayable;
    }

    public function generateInvoice() {
        $freeKm = $this->vehicle->getFreeKmPerDay() * $this->booking->getNumberOfDays();
        $totalKm = $this->booking->getTotalKilometers();
        $extraKm = max(0, $totalKm - $freeKm);

        $invoice = "\n";
        $invoice .= "==========================================================\n";
        $invoice .= "                  ECORIDE CAR RENTAL SYSTEM               \n";
        $invoice .= "                        INVOICE                           \n";
        $invoice .= "==========================================================\n\n";
        
        $invoice .= "Invoice ID: " . $this->invoiceId . "\n";
        $invoice .= "Generated: " . $this->generatedAt . "\n\n";
        
        $invoice .= "--- CUSTOMER DETAILS ---\n";
        $invoice .= "Customer ID: " . $this->customer->getCustomerId() . "\n";
        $invoice .= "Name: " . $this->customer->getName() . "\n";
        $invoice .= "NIC/Passport: " . $this->customer->getNicOrPassport() . "\n";
        $invoice .= "Contact: " . $this->customer->getContactNumber() . "\n";
        $invoice .= "Email: " . $this->customer->getEmail() . "\n\n";
        
        $invoice .= "--- VEHICLE DETAILS ---\n";
        $invoice .= "Car ID: " . $this->vehicle->getCarId() . "\n";
        $invoice .= "Model: " . $this->vehicle->getModel() . "\n";
        $invoice .= "Category: " . $this->vehicle->getCategory() . "\n";
        $invoice .= "Daily Rate: LKR " . number_format($this->vehicle->getDailyRentalPrice(), 2) . "\n\n";
        
        $invoice .= "--- BOOKING DETAILS ---\n";
        $invoice .= "Booking ID: " . $this->booking->getBookingId() . "\n";
        $invoice .= "Rental Period: " . $this->booking->getRentalStartDate() . " to " . $this->booking->getRentalEndDate() . "\n";
        $invoice .= "Number of Days: " . $this->booking->getNumberOfDays() . " days\n";
        $invoice .= "Total Mileage Used: " . $totalKm . " km\n";
        $invoice .= "Free Km Allocation: " . $freeKm . " km (" . $this->vehicle->getFreeKmPerDay() . " km/day)\n";
        $invoice .= "Extra Km: " . $extraKm . " km\n\n";
        
        $invoice .= "--- CHARGES BREAKDOWN ---\n";
        $invoice .= sprintf("Base Price (LKR %s × %d days):%s LKR %s\n", 
            number_format($this->vehicle->getDailyRentalPrice(), 2),
            $this->booking->getNumberOfDays(),
            str_repeat(' ', 20 - strlen(number_format($this->basePrice, 2))),
            number_format($this->basePrice, 2)
        );
        
        $invoice .= sprintf("Extra Km Charges (%d km × LKR %s):%s LKR %s\n",
            $extraKm,
            number_format($this->vehicle->getExtraKmCharge(), 2),
            str_repeat(' ', 15 - strlen(number_format($this->extraKmCharges, 2))),
            number_format($this->extraKmCharges, 2)
        );
        
        if ($this->discount > 0) {
            $invoice .= sprintf("Discount (%d%% for %d+ days):%s- LKR %s\n",
                DISCOUNT_PERCENTAGE,
                DISCOUNT_THRESHOLD_DAYS,
                str_repeat(' ', 18 - strlen(number_format($this->discount, 2))),
                number_format($this->discount, 2)
            );
        }
        
        $invoice .= sprintf("Subtotal:%s LKR %s\n",
            str_repeat(' ', 42 - strlen(number_format($this->subtotal, 2))),
            number_format($this->subtotal, 2)
        );
        
        $invoice .= sprintf("Tax (%d%%):%s LKR %s\n",
            $this->vehicle->getTaxRate(),
            str_repeat(' ', 43 - strlen(number_format($this->tax, 2))),
            number_format($this->tax, 2)
        );
        
        $invoice .= str_repeat('-', 58) . "\n";
        $invoice .= sprintf("Total Amount:%s LKR %s\n",
            str_repeat(' ', 38 - strlen(number_format($this->totalAmount, 2))),
            number_format($this->totalAmount, 2)
        );
        
        $invoice .= sprintf("Deposit Deducted:%s- LKR %s\n",
            str_repeat(' ', 34 - strlen(number_format($this->depositDeducted, 2))),
            number_format($this->depositDeducted, 2)
        );
        
        $invoice .= str_repeat('=', 58) . "\n";
        $invoice .= sprintf("FINAL PAYABLE AMOUNT:%s LKR %s\n",
            str_repeat(' ', 30 - strlen(number_format($this->finalPayable, 2))),
            number_format($this->finalPayable, 2)
        );
        $invoice .= str_repeat('=', 58) . "\n\n";
        
        $invoice .= "Thank you for choosing EcoRide Car Rental!\n";
        $invoice .= "==========================================================\n";
        
        return $invoice;
    }

    public function toArray() {
        return [
            'invoiceId' => $this->invoiceId,
            'bookingId' => $this->booking->getBookingId(),
            'customerId' => $this->customer->getCustomerId(),
            'carId' => $this->vehicle->getCarId(),
            'basePrice' => $this->basePrice,
            'extraKmCharges' => $this->extraKmCharges,
            'discount' => $this->discount,
            'subtotal' => $this->subtotal,
            'tax' => $this->tax,
            'totalAmount' => $this->totalAmount,
            'depositDeducted' => $this->depositDeducted,
            'finalPayable' => $this->finalPayable,
            'generatedAt' => $this->generatedAt
        ];
    }
}
?>
