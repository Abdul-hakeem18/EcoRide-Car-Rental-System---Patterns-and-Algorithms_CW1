<?php
// Vehicle base class
abstract class Vehicle {
    protected $carId;
    protected $model;
    protected $category;
    protected $dailyRentalPrice;
    protected $availabilityStatus;
    protected $freeKmPerDay;
    protected $extraKmCharge;
    protected $taxRate;

    public function __construct($carId, $model, $availabilityStatus = 'Available') {
        $this->carId = $carId;
        $this->model = $model;
        $this->availabilityStatus = $availabilityStatus;
        $this->initializeCategoryDetails();
    }

    // must be implemented by child classes
    abstract protected function initializeCategoryDetails();

    public function getCarId() {
        return $this->carId;
    }

    public function getModel() {
        return $this->model;
    }

    public function getCategory() {
        return $this->category;
    }

    public function getDailyRentalPrice() {
        return $this->dailyRentalPrice;
    }

    public function getAvailabilityStatus() {
        return $this->availabilityStatus;
    }

    public function getFreeKmPerDay() {
        return $this->freeKmPerDay;
    }

    public function getExtraKmCharge() {
        return $this->extraKmCharge;
    }

    public function getTaxRate() {
        return $this->taxRate;
    }

    public function setModel($model) {
        $this->model = $model;
    }

    public function setAvailabilityStatus($status) {
        $validStatuses = ['Available', 'Reserved', 'Under Maintenance'];
        if (in_array($status, $validStatuses)) {
            $this->availabilityStatus = $status;
            return true;
        }
        return false;
    }

    // TODO: add time-based availability?
    public function isAvailable() {
        return $this->availabilityStatus === 'Available';
    }

    public function toArray() {
        return [
            'carId' => $this->carId,
            'model' => $this->model,
            'category' => $this->category,
            'dailyRentalPrice' => $this->dailyRentalPrice,
            'availabilityStatus' => $this->availabilityStatus,
            'freeKmPerDay' => $this->freeKmPerDay,
            'extraKmCharge' => $this->extraKmCharge,
            'taxRate' => $this->taxRate
        ];
    }

    public function displayInfo() {
        return sprintf(
            "Car ID: %s\nModel: %s\nCategory: %s\nDaily Rate: LKR %s\nStatus: %s\nFree Km/Day: %d km\nExtra Km Charge: LKR %s/km\nTax Rate: %s%%",
            $this->carId,
            $this->model,
            $this->category,
            number_format($this->dailyRentalPrice, 2),
            $this->availabilityStatus,
            $this->freeKmPerDay,
            number_format($this->extraKmCharge, 2),
            $this->taxRate
        );
    }
}
?>
