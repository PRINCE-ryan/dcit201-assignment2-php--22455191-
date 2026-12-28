
<?php
declare(strict_types=1);

// Name: Acheampong Prince Ryan  22455191 Q2

require_once 'Product.php';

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

    protected function getAdditionalDetails(): string
    {
        return "Warranty: " . $this->warrantyMonths . " months";
    }
}
