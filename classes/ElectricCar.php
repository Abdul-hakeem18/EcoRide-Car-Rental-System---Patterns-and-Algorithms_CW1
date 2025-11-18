<?php
require_once 'Vehicle.php';

// lower tax because eco-friendly
class ElectricCar extends Vehicle {
    
    protected function initializeCategoryDetails() {
        $this->category = 'Electric Car';
        $this->dailyRentalPrice = 10000;
        $this->freeKmPerDay = 200;
        $this->extraKmCharge = 40;
        $this->taxRate = 8;
    }
}
?>
