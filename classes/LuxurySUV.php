<?php
require_once 'Vehicle.php';

class LuxurySUV extends Vehicle {
    
    protected function initializeCategoryDetails() {
        $this->category = 'Luxury SUV';
        $this->dailyRentalPrice = 15000;
        $this->freeKmPerDay = 250;
        $this->extraKmCharge = 75;
        $this->taxRate = 15;
    }
}
?>
