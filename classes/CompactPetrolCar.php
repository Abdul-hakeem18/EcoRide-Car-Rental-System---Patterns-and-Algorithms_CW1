<?php
require_once 'Vehicle.php';

class CompactPetrolCar extends Vehicle {
    
    protected function initializeCategoryDetails() {
        $this->category = 'Compact Petrol Car';
        $this->dailyRentalPrice = 5000;
        $this->freeKmPerDay = 100;
        $this->extraKmCharge = 50;
        $this->taxRate = 10;
    }
}
?>
