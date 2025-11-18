<?php
require_once 'Vehicle.php';

class HybridCar extends Vehicle {
    
    protected function initializeCategoryDetails() {
        $this->category = 'Hybrid Car';
        $this->dailyRentalPrice = 7500;
        $this->freeKmPerDay = 150;
        $this->extraKmCharge = 60;
        $this->taxRate = 12;
    }
}
?>
