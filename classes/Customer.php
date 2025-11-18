<?php
class Customer {
    private $customerId;
    private $nicOrPassport;
    private $name;
    private $contactNumber;
    private $email;
    private $registrationDate;

    public function __construct($customerId, $nicOrPassport, $name, $contactNumber, $email) {
        $this->customerId = $customerId;
        $this->nicOrPassport = $nicOrPassport;
        $this->name = $name;
        $this->contactNumber = $contactNumber;
        $this->email = $email;
        $this->registrationDate = date('Y-m-d H:i:s');
    }

    public function getCustomerId() { return $this->customerId; }
    public function getNicOrPassport() { return $this->nicOrPassport; }
    public function getName() { return $this->name; }
    public function getContactNumber() { return $this->contactNumber; }
    public function getEmail() { return $this->email; }
    public function getRegistrationDate() { return $this->registrationDate; }

    public function setName($name) {
        $this->name = $name;
    }

    public function setContactNumber($contactNumber) {
        $this->contactNumber = $contactNumber;
    }

    public function setEmail($email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
            return true;
        }
        return false;
    }

    // returns true if valid, array of errors if not
    public function validate() {
        $errors = [];

        if (empty($this->nicOrPassport)) {
            $errors[] = "NIC/Passport is required";
        }

        if (empty($this->name)) {
            $errors[] = "Name is required";
        }

        if (empty($this->contactNumber)) {
            $errors[] = "Contact number is required";
        }

        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email format";
        }

        // Return true if no errors found
        return empty($errors) ? true : $errors;
    }

    public function toArray() {
        return [
            'customerId' => $this->customerId,
            'nicOrPassport' => $this->nicOrPassport,
            'name' => $this->name,
            'contactNumber' => $this->contactNumber,
            'email' => $this->email,
            'registrationDate' => $this->registrationDate
        ];
    }

    public function displayInfo() {
        return sprintf(
            "Customer ID: %s\nNIC/Passport: %s\nName: %s\nContact: %s\nEmail: %s\nRegistered: %s",
            $this->customerId,
            $this->nicOrPassport,
            $this->name,
            $this->contactNumber,
            $this->email,
            $this->registrationDate
        );
    }
}
?>
