<?php
declare(strict_types=1);

// Name: Adjei Damien Ntiamoah
// Student ID: 22465189
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException("Discount must be between 0 and 100.");
        }

        $this->price -= $this->price * ($percent / 100);
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);
        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException("Expiry date must use Y-m-d format.");
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGB . "GB";
    }
}

echo "=== CAMPUS SHOP PRODUCTS ===\n";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2025-12-01");
$milk = new FoodItem("Milk 1L", 18.50, "FD-002", "2027-06-30");
$speaker = new ElectronicItem("Bluetooth Speaker", 250.00, "EL-001", 12);
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "EL-002", 24, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $speaker->getSummary() . "\n";
echo $phone->getSummary() . "\n";

$today = "2026-12-29";
echo "\nFood expiry checks (today: $today):\n";
echo "Jasmine Rice expired: " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired: " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

echo "\nApplying 10% discount to phone:\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";

echo "\nInheritance checks:\n";
echo "SmartPhone is a Product: " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

// Attempting to override getSku() in a subclass would cause a fatal error
// because Product::getSku() is declared final. The invalid override is
// documented in README.md rather than executed here.
